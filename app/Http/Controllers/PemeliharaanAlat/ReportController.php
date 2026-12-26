<?php

namespace App\Http\Controllers\PemeliharaanAlat;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReportRequest;
use App\Http\Requests\UpdateReportRequest;
use App\Models\Asset;
use App\Models\Branch;
use App\Models\Report;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(private readonly ReportService $reports) {}

    public function index(Request $request): View
    {
        // Pembersihan otomatis foto dokumentasi > 90 hari (3 bulan) secara berkala di background tanpa tombol manual
        Cache::remember('reports_photo_pruned_daily', 86400, function () {
            return $this->reports->pruneOldPhotos(90);
        });

        $user = $request->user();
        $scopedBranchId = $user?->scopedBranchId();
        $status = $request->query('status');
        $status = in_array($status, ReportStatus::values(), true) ? $status : null;
        $mine = $request->boolean('mine');
        $branchId = $scopedBranchId ?? ($request->filled('branch_id') ? (int) $request->query('branch_id') : null);

        $baseQuery = Report::query()
            ->when($mine, fn ($q) => $q->where('user_id', $user->id))
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = $request->query('q');

                $q->where(function ($q) use ($term) {
                    $q->where('report_number', 'like', "%{$term}%")
                        ->orWhere('reporter_name', 'like', "%{$term}%")
                        ->orWhere('issue_description', 'like', "%{$term}%")
                        ->orWhereHas('asset', fn ($a) => $a->where('name', 'like', "%{$term}%")->orWhere('code', 'like', "%{$term}%"));
                });
            });

        // Jumlah per status untuk tab filter (mengikuti pencarian & filter cabang, bukan filter status).
        $counts = (clone $baseQuery)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $reports = $baseQuery
            ->with(['branch', 'asset.branch', 'technician'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest('reported_at')
            ->paginate(10)
            ->withQueryString();

        return view('pemeliharaanalat.reports.index', [
            'reports' => $reports,
            'counts' => $counts,
            'currentStatus' => $status,
            'mine' => $mine,
            'branches' => Branch::query()
                ->when($scopedBranchId, fn ($q) => $q->where('id', $scopedBranchId))
                ->orderBy('name')
                ->get(['id', 'name', 'code', 'city']),
            'selectedBranchId' => $branchId,
            'isBranchLocked' => $scopedBranchId !== null,
        ]);
    }

    public function create(Request $request): View
    {
        $scopedBranchId = $request->user()?->scopedBranchId();

        return view('pemeliharaanalat.reports.create', [
            'assets' => Asset::with('branch')
                ->when($scopedBranchId, fn ($q) => $q->where('branch_id', $scopedBranchId))
                ->orderBy('location')
                ->orderBy('name')
                ->get(),
            'branches' => Branch::with(['assets' => fn ($q) => $q->orderBy('name')])
                ->when($scopedBranchId, fn ($q) => $q->where('id', $scopedBranchId))
                ->orderBy('name')
                ->get(),
            'selectedAsset' => $request->integer('asset_id') ?: null,
        ]);
    }

    public function store(StoreReportRequest $request): RedirectResponse
    {
        $scopedBranchId = $request->user()?->scopedBranchId();
        $validated = $request->validated();

        if ($scopedBranchId !== null) {
            $asset = Asset::findOrFail($validated['asset_id']);
            abort_if($asset->branch_id !== $scopedBranchId, 403, 'Anda hanya dapat melaporkan alat di cabang Anda.');
        }

        $report = $this->reports->create($validated, $request->user());

        return redirect()->route('pemeliharaanalat.reports.show', $report)
            ->with('success', "Laporan {$report->report_number} berhasil dikirim. Super Admin akan segera menindaklanjuti.");
    }

    public function show(Request $request, Report $report): View
    {
        $scopedBranchId = $request->user()?->scopedBranchId();
        abort_if($scopedBranchId !== null && $report->branch_id !== $scopedBranchId, 403, 'Anda hanya dapat mengakses laporan cabang Anda.');

        $report->load(['branch', 'asset.branch', 'reporter', 'technician']);

        return view('pemeliharaanalat.reports.show', [
            'report' => $report,
            'technicians' => User::query()
                ->where('is_active', true)
                ->where(function ($q) use ($report): void {
                    $q->where('role', User::ROLE_SUPER_ADMIN)
                        ->orWhere(function ($q2) use ($report): void {
                            $q2->whereIn('role', [User::ROLE_MANAGER, 'manajemen', 'admin', 'teknisi'])
                                ->where(function ($q3) use ($report): void {
                                    $q3->whereNull('branch_id')->orWhere('branch_id', $report->branch_id);
                                });
                        });
                })
                ->orderByRaw("CASE WHEN role = 'teknisi' THEN 0 WHEN role = 'super_admin' THEN 1 ELSE 2 END")
                ->orderBy('name')
                ->get(),
            'statuses' => ReportStatus::cases(),
        ]);
    }

    public function update(UpdateReportRequest $request, Report $report): RedirectResponse
    {
        $scopedBranchId = $request->user()?->scopedBranchId();
        abort_if($scopedBranchId !== null && $report->branch_id !== $scopedBranchId, 403, 'Anda hanya dapat memperbarui laporan cabang Anda.');

        $this->reports->updateHandling($report, $request->validated(), $request->user());

        return redirect()->route('pemeliharaanalat.reports.show', $report)
            ->with('success', "Penanganan laporan {$report->report_number} berhasil diperbarui.");
    }

    public function destroy(Report $report): RedirectResponse
    {
        $number = $report->report_number;

        $this->reports->delete($report);

        return redirect()->route('pemeliharaanalat.reports.index')
            ->with('success', "Laporan {$number} berhasil dihapus.");
    }

    /** Lembar SPK / Laporan Servis format A4 siap cetak. */
    public function print(Request $request, Report $report): View
    {
        $scopedBranchId = $request->user()?->scopedBranchId();
        abort_if($scopedBranchId !== null && $report->branch_id !== $scopedBranchId, 403, 'Anda hanya dapat mencetak laporan cabang Anda.');
        $report->load(['branch', 'asset.branch', 'reporter', 'technician']);

        return view('pemeliharaanalat.reports.print', compact('report'));
    }
}
