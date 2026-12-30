<?php

namespace App\Http\Controllers\Absensi;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use App\Models\PengajuanIzin;
use App\Models\Presensi;
use App\Models\Shift;
use App\Models\User;
use App\Services\AttendanceRecapService;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    private const EARTH_RADIUS_METERS = 6371000;

    private const ATTENDANCE_ROLES = ['karyawan', 'supervisor', 'manajement'];

    private bool $userResolved = false;

    private ?User $cachedUser = null;

    /** @var Collection<int, Lokasi>|null */
    private ?Collection $cachedBranches = null;

    public function __construct(private readonly AttendanceRecapService $recapService) {}

    /**
     * Show today's attendance summary and monthly indicators for the signed-in employee.
     */
    public function dashboard(Request $request): View
    {
        $nik = $this->employeeNik($request);
        $user = $this->currentUser($request);
        $lokasi = $user?->lokasi ?? $this->fallbackLokasi();
        $now = now(config('attendance.timezone'));

        $monthRecords = Presensi::query()
            ->where('nik', $nik)
            ->whereDate('attendance_date', '>=', $now->copy()->startOfMonth()->toDateString())
            ->whereDate('attendance_date', '<=', $now->copy()->endOfMonth()->toDateString())
            ->orderByDesc('attendance_date')
            ->get();

        $usedAnnualDays = $user !== null
            ? (int) PengajuanIzin::query()
                ->where('user_id', $user->id)
                ->where('jenis', 'Cuti Tahunan')
                ->where('status_izin', PengajuanIzin::STATUS_APPROVED)
                ->whereYear('tgl_mulai', $now->year)
                ->get()
                ->sum(fn (PengajuanIzin $item) => $item->durationDays())
            : 0;
        $remainingAnnualLeave = max(0, PengajuanIzin::ANNUAL_LEAVE_QUOTA - $usedAnnualDays);

        $clientIp = $request->ip();

        return view('absensi.karyawan.dashboard', [
            'user' => $user,
            'lokasi' => $lokasi,
            'clientIp' => $clientIp,
            'ipAllowed' => $this->isAllowedBranchIp($clientIp, $lokasi->allowed_ips ?? []),
            'today' => $monthRecords->first(fn (Presensi $record) => $record->attendance_date->toDateString() === $now->toDateString()),
            'monthName' => $now->copy()->locale('id')->translatedFormat('F Y'),
            'monthShort' => $now->copy()->locale('id')->translatedFormat('M'),
            'presentDays' => $monthRecords->filter(fn (Presensi $record) => $record->isPresentStatus())->count(),
            'leaveDaysThisMonth' => $monthRecords->filter(fn (Presensi $record) => $record->isLeaveStatus())->count(),
            'workingDays' => $this->countWorkingDays($now),
            'lateRecords' => $monthRecords->filter(fn (Presensi $record) => $record->isLate()),
            'latestRecord' => $monthRecords->first(fn (Presensi $record) => $record->masuk_at !== null)
                ?? Presensi::query()->where('nik', $nik)->whereNotNull('masuk_at')->latest('masuk_at')->first(),
            'usedAnnualDays' => $usedAnnualDays,
            'remainingAnnualLeave' => $remainingAnnualLeave,
            'maxAccuracy' => $this->effectiveMaxAccuracyMeters($lokasi),
        ]);
    }

    /**
     * Show the QR scanner page with live branch Wi-Fi and geofence parameters.
     */
    public function scan(Request $request): View
    {
        $nik = $this->employeeNik($request);
        $user = $this->currentUser($request);
        $lokasi = $user?->lokasi ?? $this->fallbackLokasi();
        $now = now(config('attendance.timezone'));
        $today = Presensi::query()
            ->where('nik', $nik)
            ->whereDate('attendance_date', $now->toDateString())
            ->first();
        $clientIp = $request->ip();

        $isAdminArea = $request->routeIs('admin.*');

        return view('absensi.karyawan.scan', [
            'user' => $user,
            'lokasi' => $lokasi,
            'today' => $today,
            'clientIp' => $clientIp,
            'ipAllowed' => $this->isAllowedBranchIp($clientIp, $lokasi->allowed_ips ?? []),
            'maxAccuracy' => $this->effectiveMaxAccuracyMeters($lokasi),
            'dashboardUrl' => route($isAdminArea ? 'admin.dashboard' : 'karyawan.dashboard'),
            'verifyUrl' => route($isAdminArea ? 'admin.scan.verify' : 'karyawan.scan.verify', [], false),
        ]);
    }

    /**
     * List every stored attendance record for the signed-in employee.
     */
    public function history(Request $request): View
    {
        $nik = $this->employeeNik($request);
        $user = $this->currentUser($request);
        $lokasi = $user?->lokasi ?? $this->fallbackLokasi();

        $records = Presensi::query()
            ->with('shift')
            ->where('nik', $nik)
            ->orderByDesc('attendance_date')
            ->get();

        $leaveRecords = $user !== null
            ? PengajuanIzin::query()
                ->where('user_id', $user->id)
                ->with('approver')
                ->orderByDesc('tgl_mulai')
                ->get()
            : collect();

        $approvedLeaves = $leaveRecords->where('status_izin', PengajuanIzin::STATUS_APPROVED);
        $totalLeaveDays = (int) $approvedLeaves->sum(fn (PengajuanIzin $item) => $item->durationDays());

        $completed = $records->filter(
            fn (Presensi $record) => $record->masuk_at !== null && $record->pulang_at !== null
        );
        $averageMinutes = $completed->isEmpty()
            ? 0
            : (int) round($completed->avg(fn (Presensi $record) => $record->masuk_at->diffInMinutes($record->pulang_at)));

        $isAdminArea = $request->routeIs('admin.*');

        return view('absensi.karyawan.riwayat', [
            'lokasi' => $lokasi,
            'records' => $records,
            'leaveRecords' => $leaveRecords,
            'approvedLeaves' => $approvedLeaves,
            'totalLeaveDays' => $totalLeaveDays,
            'lateRecords' => $records->filter(fn (Presensi $record) => $record->isLate()),
            'totalMinutes' => (int) $completed->sum(fn (Presensi $record) => $record->masuk_at->diffInMinutes($record->pulang_at)),
            'averageMinutes' => $averageMinutes,
            'isAdminArea' => $isAdminArea,
        ]);
    }

    /**
     * Show today's attendance summary and today's verification log for the selected branch.
     */
    public function adminDashboard(Request $request): View
    {
        $tz = config('attendance.timezone', 'Asia/Makassar');
        $now = now($tz);
        $today = $now->toDateString();

        $manager = $this->currentUser($request);
        $branches = $this->accessibleBranches($request);
        $lokasi = $this->resolveManagedBranch($request, $request->integer('lokasi_id') ?: null);

        $branchEmployees = User::query()
            ->whereIn('role', self::ATTENDANCE_ROLES)
            ->where('is_active', true)
            ->where('lokasi_id', $lokasi->id)
            ->orderBy('name')
            ->get();

        $todayLogs = Presensi::query()
            ->with(['user', 'shift'])
            ->where('lokasi_id', $lokasi->id)
            ->whereDate('attendance_date', $today)
            ->orderByDesc('updated_at')
            ->get();

        $onTimeTodayCount = $todayLogs->where('status', Presensi::STATUS_ON_TIME)->count();
        $lateTodayCount = $todayLogs->where('status', Presensi::STATUS_LATE)->count();
        $presentTodayCount = $onTimeTodayCount + $lateTodayCount;

        $onLeaveTodayCount = $todayLogs->filter(fn (Presensi $item) => $item->isLeaveStatus())->count();
        if ($onLeaveTodayCount === 0) {
            $onLeaveTodayCount = PengajuanIzin::query()
                ->whereHas('user', fn ($query) => $query->where('lokasi_id', $lokasi->id))
                ->where('status_izin', PengajuanIzin::STATUS_APPROVED)
                ->whereDate('tgl_mulai', '<=', $today)
                ->whereDate('tgl_selesai', '>=', $today)
                ->count();
        }

        $pendingLeaveCount = PengajuanIzin::query()
            ->whereHas('user', fn ($query) => $query->where('lokasi_id', $lokasi->id))
            ->where('status_izin', PengajuanIzin::STATUS_PENDING)
            ->count();

        if ($manager !== null && ! $manager->isSuperAdmin()) {
            $request->attributes->set('_pending_leave_count', $pendingLeaveCount);
        }

        $divisions = $branchEmployees
            ->pluck('division')
            ->filter(fn (?string $div) => is_string($div) && $div !== '')
            ->unique()
            ->sort()
            ->values();

        return view('absensi.admin.dashboard', [
            'lokasi' => $lokasi,
            'branches' => $branches,
            'isSuperAdmin' => $manager === null || $manager->isSuperAdmin(),
            'totalEmployees' => $branchEmployees->count(),
            'todayLogs' => $todayLogs,
            'onTimeTodayCount' => $onTimeTodayCount,
            'lateTodayCount' => $lateTodayCount,
            'presentTodayCount' => $presentTodayCount,
            'onLeaveTodayCount' => $onLeaveTodayCount,
            'pendingLeaveCount' => $pendingLeaveCount,
            'divisions' => $divisions,
        ]);
    }

    /**
     * Show monthly attendance and lateness recap for the selected branch.
     */
    public function adminRekap(Request $request): View
    {
        $tz = config('attendance.timezone', 'Asia/Makassar');
        $now = now($tz);

        $manager = $this->currentUser($request);
        $branches = $this->accessibleBranches($request);
        $lokasi = $this->resolveManagedBranch($request, $request->integer('lokasi_id') ?: null);
        $selectedMonth = (string) $request->query('month', $now->format('Y-m'));

        $branchEmployees = User::query()
            ->whereIn('role', self::ATTENDANCE_ROLES)
            ->where('is_active', true)
            ->where('lokasi_id', $lokasi->id)
            ->orderBy('name')
            ->get();

        $recap = $this->recapService->monthlyBranchRecap($lokasi, $selectedMonth, $branchEmployees);

        return view('absensi.admin.rekap', [
            'lokasi' => $lokasi,
            'branches' => $branches,
            'isSuperAdmin' => $manager === null || $manager->isSuperAdmin(),
            'recap' => $recap,
            'availableMonths' => $this->availableMonths($now),
        ]);
    }

    /**
     * Show leave approval queue and direct management leave input for the branch.
     */
    public function adminIzin(Request $request): View
    {
        $manager = $this->currentUser($request);
        $branches = $this->accessibleBranches($request);
        $lokasi = $this->resolveManagedBranch($request, $request->integer('lokasi_id') ?: null);

        $branchEmployees = User::query()
            ->whereIn('role', self::ATTENDANCE_ROLES)
            ->where('is_active', true)
            ->where('lokasi_id', $lokasi->id)
            ->orderBy('name')
            ->get();

        $pendingLeaves = PengajuanIzin::query()
            ->with('user')
            ->whereHas('user', fn ($query) => $query->where('lokasi_id', $lokasi->id))
            ->where('status_izin', PengajuanIzin::STATUS_PENDING)
            ->oldest()
            ->get();

        if ($manager !== null && ! $manager->isSuperAdmin()) {
            $request->attributes->set('_pending_leave_count', $pendingLeaves->count());
        }

        return view('absensi.admin.izin', [
            'lokasi' => $lokasi,
            'branches' => $branches,
            'isSuperAdmin' => $manager === null || $manager->isSuperAdmin(),
            'branchEmployees' => $branchEmployees,
            'pendingLeaves' => $pendingLeaves,
        ]);
    }

    /**
     * Show branch geofence, Wi-Fi IP, QR, and location history settings.
     */
    public function adminPengaturan(Request $request): View
    {
        $manager = $this->currentUser($request);
        $branches = $this->accessibleBranches($request);
        $lokasi = $this->resolveManagedBranch($request, $request->integer('lokasi_id') ?: null);

        return view('absensi.admin.pengaturan', [
            'lokasi' => $lokasi,
            'branches' => $branches,
            'isSuperAdmin' => $manager === null || $manager->isSuperAdmin(),
        ]);
    }

    /**
     * Show dedicated monthly attendance & leave detail page for a single employee.
     */
    public function adminEmployeeDetail(Request $request, User $user): View
    {
        $manager = $this->currentUser($request);
        if ($manager !== null && ! $manager->isSuperAdmin() && $user->lokasi_id !== $manager->lokasi_id) {
            abort(403, 'Anda tidak memiliki otoritas melihat detail karyawan cabang lain.');
        }

        $user->loadMissing(['lokasi', 'shift']);
        $tz = config('attendance.timezone', 'Asia/Makassar');
        $now = now($tz);
        $selectedMonth = (string) $request->query('month', $now->format('Y-m'));

        $parsedMonth = preg_match('/^\d{4}-\d{2}$/', $selectedMonth) === 1
            ? Carbon::createFromFormat('Y-m', $selectedMonth, $tz)->startOfMonth()
            : $now->copy()->startOfMonth();

        $monthStart = $parsedMonth->copy()->startOfMonth()->toDateString();
        $monthEnd = $parsedMonth->copy()->endOfMonth()->toDateString();
        $lokasi = $user->lokasi ?? $this->resolveManagedBranch($request, $request->integer('lokasi_id') ?: null);

        $presensis = Presensi::query()
            ->where('user_id', $user->id)
            ->whereDate('attendance_date', '>=', $monthStart)
            ->whereDate('attendance_date', '<=', $monthEnd)
            ->orderByDesc('attendance_date')
            ->get();

        $leaves = PengajuanIzin::query()
            ->with('approver')
            ->where('user_id', $user->id)
            ->where(function ($query) use ($monthStart, $monthEnd): void {
                $query->whereDate('tgl_mulai', '<=', $monthEnd)
                    ->whereDate('tgl_selesai', '>=', $monthStart);
            })
            ->orderByDesc('tgl_mulai')
            ->get();

        $recap = $this->recapService->monthlyBranchRecap($lokasi, $parsedMonth->format('Y-m'), collect([$user]));
        $employeeRecap = $recap['rows'][0] ?? null;

        return view('absensi.admin.karyawan-show', [
            'employee' => $user,
            'lokasi' => $lokasi,
            'recap' => $recap,
            'employeeRecap' => $employeeRecap,
            'presensis' => $presensis,
            'leaves' => $leaves,
            'availableMonths' => $this->availableMonths($now),
        ]);
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    private function availableMonths(CarbonInterface $now): array
    {
        return collect(range(0, 5))
            ->map(function (int $offset) use ($now): array {
                $dt = $now->copy()->startOfMonth()->subMonths($offset);

                return [
                    'value' => $dt->format('Y-m'),
                    'label' => $dt->copy()->locale('id')->translatedFormat('F Y'),
                ];
            })
            ->all();
    }

    /**
     * Persist updated coordinates, geofence radius, QR settings, and office Wi-Fi IPs for a branch.
     */
    public function updateLokasi(Request $request): JsonResponse
    {
        $lokasi = $this->resolveManagedBranch($request, $request->integer('lokasi_id') ?: null);

        $validated = $request->validate([
            'lokasi_id' => ['nullable', 'integer', 'exists:lokasis,id'],
            'nama_lokasi' => ['required', 'string', 'max:100'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_meters' => ['required', 'integer', 'min:10', 'max:5000'],
            'qr_token' => ['required', 'string', 'max:100', Rule::unique('lokasis', 'qr_token')->ignore($lokasi->id)],
            'allowed_ips' => ['nullable', 'string', 'max:500'],
            'qr_auto_rotate_minutes' => ['nullable', 'integer', Rule::in([0, 1, 5, 15, 30])],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        $ips = collect(explode(',', (string) ($validated['allowed_ips'] ?? '')))
            ->map(fn (string $ip) => trim($ip))
            ->filter(fn (string $ip) => $ip !== '')
            ->values()
            ->all();

        $newName = trim($validated['nama_lokasi']);
        $newLat = round((float) $validated['latitude'], 7);
        $newLng = round((float) $validated['longitude'], 7);
        $newRadius = (int) $validated['radius_meters'];
        $newToken = trim($validated['qr_token']);
        $tokenChanged = ! hash_equals((string) $lokasi->qr_token, $newToken);

        $history = is_array($lokasi->location_history) ? array_values($lokasi->location_history) : [];

        // Preserve the original seeded coordinates before the first location edit
        if ($history === [] && ($lokasi->latitude !== $newLat || $lokasi->longitude !== $newLng || $lokasi->radius_meters !== $newRadius)) {
            $history[] = [
                'nama_lokasi' => $lokasi->nama_lokasi,
                'latitude' => round((float) $lokasi->latitude, 7),
                'longitude' => round((float) $lokasi->longitude, 7),
                'radius_meters' => (int) $lokasi->radius_meters,
                'address' => 'Titik awal cabang',
                'updated_by' => 'Sistem',
                'saved_at' => ($lokasi->updated_at ?? now())->timezone(config('attendance.timezone'))->format('d M Y H:i').' WITA',
            ];
        }

        $address = isset($validated['address']) && trim((string) $validated['address']) !== ''
            ? trim((string) $validated['address'])
            : null;

        $entry = [
            'nama_lokasi' => $newName,
            'latitude' => $newLat,
            'longitude' => $newLng,
            'radius_meters' => $newRadius,
            'address' => $address,
            'updated_by' => (string) ($request->session()->get('auth_user.name') ?? 'Manajemen'),
            'saved_at' => now(config('attendance.timezone'))->format('d M Y H:i').' WITA',
        ];

        $latest = $history[0] ?? null;
        $isDuplicateLatest = is_array($latest)
            && round((float) ($latest['latitude'] ?? 0), 7) === $newLat
            && round((float) ($latest['longitude'] ?? 0), 7) === $newLng
            && (int) ($latest['radius_meters'] ?? 0) === $newRadius
            && (string) ($latest['nama_lokasi'] ?? '') === $newName;

        if (! $isDuplicateLatest) {
            array_unshift($history, $entry);
        } elseif ($address !== null && empty($latest['address'])) {
            $history[0]['address'] = $address;
        }

        $history = array_slice($history, 0, 15);

        $lokasi->update([
            'nama_lokasi' => $newName,
            'latitude' => $newLat,
            'longitude' => $newLng,
            'radius_meters' => $newRadius,
            'qr_token' => $newToken,
            'allowed_ips' => $ips,
            'qr_auto_rotate_minutes' => (int) ($validated['qr_auto_rotate_minutes'] ?? $lokasi->qr_auto_rotate_minutes ?? 0),
            'qr_rotated_at' => $tokenChanged ? now() : $lokasi->qr_rotated_at,
            'location_history' => $history,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Konfigurasi GPS, Wi-Fi, dan geofence '.$lokasi->nama_lokasi.' berhasil diperbarui.',
            'lokasi' => [
                'id' => $lokasi->id,
                'kode_cabang' => $lokasi->kode_cabang,
                'nama_lokasi' => $lokasi->nama_lokasi,
                'latitude' => $lokasi->latitude,
                'longitude' => $lokasi->longitude,
                'radius_meters' => $lokasi->radius_meters,
                'qr_token' => $lokasi->qr_token,
                'allowed_ips' => $lokasi->allowed_ips ?? [],
                'qr_auto_rotate_minutes' => $lokasi->qr_auto_rotate_minutes,
                'location_history' => $lokasi->location_history ?? [],
            ],
        ]);
    }

    /**
     * Delete one saved location history entry for the selected branch.
     */
    public function deleteLokasiHistory(Request $request, Lokasi $lokasi, int $index): JsonResponse
    {
        $branch = $this->resolveManagedBranch($request, $lokasi->id);
        $history = is_array($branch->location_history) ? array_values($branch->location_history) : [];

        if (! array_key_exists($index, $history)) {
            return response()->json([
                'success' => false,
                'message' => 'Riwayat lokasi tidak ditemukan atau sudah dihapus.',
            ], 404);
        }

        array_splice($history, $index, 1);
        $branch->update([
            'location_history' => array_values($history),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Riwayat lokasi berhasil dihapus.',
            'location_history' => $branch->location_history ?? [],
        ]);
    }

    /**
     * Rotate a branch's QR token immediately (used by dashboard modal and live monitor screen).
     */
    public function rotateQr(Request $request, Lokasi $lokasi): JsonResponse
    {
        $branch = $this->resolveManagedBranch($request, $lokasi->id);

        $validated = $request->validate([
            'qr_auto_rotate_minutes' => ['nullable', 'integer', Rule::in([0, 1, 5, 15, 30])],
        ]);

        $code = $branch->kode_cabang ?: 'CBG';
        $newToken = 'LOC-'.$code.'-'.strtoupper(bin2hex(random_bytes(3)));

        $branch->update([
            'qr_token' => $newToken,
            'qr_rotated_at' => now(),
            'qr_auto_rotate_minutes' => array_key_exists('qr_auto_rotate_minutes', $validated)
                ? (int) $validated['qr_auto_rotate_minutes']
                : (int) ($branch->qr_auto_rotate_minutes ?? 0),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Token QR '.$branch->nama_lokasi.' berhasil diperbarui.',
            'qr_token' => $branch->qr_token,
            'rotated_at' => $branch->qr_rotated_at?->timezone(config('attendance.timezone'))->format('H:i:s').' WITA',
            'branch_name' => $branch->nama_lokasi,
        ]);
    }

    /**
     * Full-screen dynamic QR monitor screen for front-desk displays.
     */
    public function qrDisplay(Request $request, ?Lokasi $lokasi = null): View
    {
        $branches = $this->accessibleBranches($request);
        $branch = $this->resolveManagedBranch(
            $request,
            $lokasi?->id ?? ($request->integer('lokasi_id') ?: null)
        );
        $manager = $this->currentUser($request);

        return view('absensi.admin.qr-display', [
            'lokasi' => $branch,
            'branches' => $branches,
            'isSuperAdmin' => $manager === null || $manager->isSuperAdmin(),
            'isCentralManager' => $manager === null || $manager->isSuperAdmin(),
        ]);
    }

    /**
     * Export monthly lateness & attendance recap as an Excel file strictly scoped to one branch.
     */
    public function exportRecap(Request $request): Response
    {
        $lokasi = $this->resolveManagedBranch($request, $request->integer('lokasi_id') ?: null);
        $month = is_string($request->query('month')) ? $request->query('month') : null;

        $recap = $this->recapService->monthlyBranchRecap($lokasi, $month);
        $xml = $this->recapService->buildBranchExcelXml($recap);
        $slug = Str::slug($lokasi->kode_cabang ?: $lokasi->nama_lokasi, '_');
        $filename = 'rekap_absensi_'.$slug.'_'.$recap['month'].'.xls';

        return response($xml, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    /**
     * Validate branch QR token, branch office Wi-Fi IP, GPS accuracy, and geofence distance.
     */
    public function verify(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'qr_token' => ['required', 'string', 'max:100'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'accuracy' => ['required', 'numeric', 'min:0'],
        ]);

        $now = now(config('attendance.timezone'));
        $nik = $this->employeeNik($request);
        $user = $this->currentUser($request);

        if ($user === null || $user->lokasi === null) {
            return $this->reject(
                ['ip' => $request->ip(), 'server_time' => $now->format('H:i:s')],
                1,
                'Cabang Belum Ditentukan',
                'Akun Anda belum terdaftar pada cabang kantor mana pun. Hubungi Manajemen.'
            );
        }

        $lokasi = $user->lokasi;
        $accuracy = (float) $validated['accuracy'];
        $maxAccuracy = $this->effectiveMaxAccuracyMeters($lokasi);
        $distance = $this->haversineDistanceMeters(
            (float) $validated['latitude'],
            (float) $validated['longitude'],
            $lokasi->latitude,
            $lokasi->longitude,
        );

        $result = [
            'branch_name' => $lokasi->nama_lokasi,
            'accuracy' => round($accuracy, 1),
            'distance' => round($distance, 1),
            'max_accuracy' => $maxAccuracy,
            'radius' => $lokasi->radius_meters,
            'ip' => $request->ip(),
            'server_time' => $now->format('H:i:s'),
        ];

        if (! hash_equals((string) $lokasi->qr_token, $validated['qr_token'])) {
            $otherBranch = Lokasi::query()->where('qr_token', $validated['qr_token'])->first();
            $message = $otherBranch !== null
                ? 'QR ini milik '.$otherBranch->nama_lokasi.', bukan cabang penugasan Anda ('.$lokasi->nama_lokasi.').'
                : 'QR yang dipindai bukan QR aktif '.$lokasi->nama_lokasi.' atau sudah kedaluwarsa.';

            return $this->reject($result, 1, 'Token QR Tidak Valid', $message);
        }

        if (! $this->isAllowedBranchIp($request->ip(), $lokasi->allowed_ips ?? [])) {
            return $this->reject(
                $result,
                4,
                'Jaringan Wi-Fi Tidak Sah',
                'IP Anda ('.($request->ip() ?? '-').') bukan Wi-Fi kantor '.$lokasi->nama_lokasi.'. Hubungkan perangkat ke Wi-Fi cabang.'
            );
        }

        if ($accuracy > $maxAccuracy) {
            return $this->reject($result, 5, 'Sinyal GPS Lemah', 'Akurasi GPS ±'.round($accuracy, 1).'m melebihi batas '.$maxAccuracy.'m. Pindah ke area terbuka lalu coba lagi.');
        }

        if ($distance > $lokasi->radius_meters) {
            return $this->reject($result, 6, 'Di Luar Radius Kantor', 'Lokasi Anda berada di luar radius '.$lokasi->radius_meters.'m '.$lokasi->nama_lokasi.'.');
        }

        $presensi = Presensi::query()
            ->with('shift')
            ->where('nik', $nik)
            ->whereDate('attendance_date', $now->toDateString())
            ->first();

        if ($presensi !== null && $presensi->isLeaveStatus()) {
            return $this->reject(
                $result,
                7,
                'Status Cuti / Izin Aktif',
                'Hari ini Anda tercatat berstatus '.$presensi->status.' resmi sehingga tidak perlu melakukan presensi.'
            );
        }

        $location = [
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'accuracy' => round($accuracy, 1),
            'distance' => round($distance, 1),
            'ip' => $request->ip(),
        ];

        if ($presensi === null) {
            $presensi = $this->recordCheckIn($user, $lokasi, $now, $location);
            $type = 'masuk';
        } elseif ($presensi->pulang_at !== null) {
            return $this->reject($result, 7, 'Presensi Hari Ini Lengkap', 'Presensi masuk dan pulang hari ini sudah tercatat.');
        } elseif ($now->lt($now->copy()->setTimeFromTimeString($checkoutOpensAt = $this->checkoutOpensAtFor($presensi)))) {
            return $this->reject($result, 7, 'Sesi Pulang Belum Dibuka', 'Presensi pulang '.$this->shiftDisplayLabel($presensi).' dibuka pukul '.$checkoutOpensAt.' WITA.');
        } else {
            $presensi->update([
                'pulang_at' => $now->copy()->utc(),
                'pulang_latitude' => $location['latitude'],
                'pulang_longitude' => $location['longitude'],
                'pulang_accuracy' => $location['accuracy'],
                'pulang_distance' => $location['distance'],
                'pulang_ip' => $location['ip'],
            ]);
            $type = 'pulang';
        }

        return response()->json($result + [
            'success' => true,
            'type' => $type,
            'type_label' => $type === 'masuk' ? 'Presensi Masuk Tercatat' : 'Presensi Pulang Tercatat',
            'shift_name' => $this->shiftDisplayLabel($presensi),
            'status' => $presensi->status,
            'late_minutes' => $presensi->late_minutes,
        ]);
    }

    /**
     * @param  array{latitude: mixed, longitude: mixed, accuracy: float, distance: float, ip: string|null}  $location
     */
    private function recordCheckIn(User $user, Lokasi $lokasi, CarbonInterface $now, array $location): Presensi
    {
        $shiftInfo = $this->resolveShiftForCheckIn($now);
        $isLate = $now->gt($now->copy()->setTimeFromTimeString($shiftInfo['late_tolerance']));
        $lateMinutes = $isLate
            ? (int) $now->copy()->setTimeFromTimeString($shiftInfo['start'])->diffInMinutes($now)
            : 0;

        $presensi = Presensi::create([
            'user_id' => $user->id,
            'lokasi_id' => $lokasi->id,
            'shift_id' => $shiftInfo['shift']->id,
            'nik' => (string) $user->nik,
            'attendance_date' => $now->toDateString(),
            'status' => $isLate ? Presensi::STATUS_LATE : Presensi::STATUS_ON_TIME,
            'late_minutes' => $lateMinutes,
            'masuk_at' => $now->copy()->utc(),
            'masuk_latitude' => $location['latitude'],
            'masuk_longitude' => $location['longitude'],
            'masuk_accuracy' => $location['accuracy'],
            'masuk_distance' => $location['distance'],
            'masuk_ip' => $location['ip'],
        ]);

        return $presensi->setRelation('shift', $shiftInfo['shift']);
    }

    /**
     * Auto-detect day vs night shift based on check-in time.
     *
     * @return array{shift: Shift, start: string, late_tolerance: string, checkout_opens_at: string}
     */
    private function resolveShiftForCheckIn(CarbonInterface $now): array
    {
        $nightDetectFrom = (string) config('attendance.night_shift_detect_from', '14:00');
        $isNightShift = $now->format('H:i') >= $nightDetectFrom;

        if ($isNightShift) {
            $start = (string) config('attendance.night_shift_start', '17:00');
            $tolerance = (string) config('attendance.night_shift_late_tolerance', '17:15');
            $checkout = (string) config('attendance.night_shift_checkout_opens_at', '21:00');

            $shift = Shift::firstOrCreate(
                ['nama_shift' => 'Shift Malam'],
                [
                    'jam_masuk' => $start.':00',
                    'jam_pulang' => $checkout.':00',
                    'toleransi_menit' => 15,
                ]
            );
        } else {
            $start = (string) config('attendance.shift_start', '09:00');
            $tolerance = (string) config('attendance.late_tolerance', '09:15');
            $checkout = (string) config('attendance.checkout_opens_at', '17:00');

            $shift = Shift::firstOrCreate(
                ['nama_shift' => 'Shift Pagi'],
                [
                    'jam_masuk' => $start.':00',
                    'jam_pulang' => $checkout.':00',
                    'toleransi_menit' => 15,
                ]
            );
        }

        return [
            'shift' => $shift,
            'start' => $start,
            'late_tolerance' => $tolerance,
            'checkout_opens_at' => $checkout,
        ];
    }

    private function isNightShiftPresensi(Presensi $presensi): bool
    {
        if ($presensi->shift !== null) {
            return $presensi->shift->nama_shift === 'Shift Malam';
        }

        $masukLocal = $presensi->masukLocal();

        return $masukLocal !== null
            && $masukLocal->format('H:i') >= (string) config('attendance.night_shift_detect_from', '14:00');
    }

    private function checkoutOpensAtFor(Presensi $presensi): string
    {
        return $this->isNightShiftPresensi($presensi)
            ? (string) config('attendance.night_shift_checkout_opens_at', '21:00')
            : (string) config('attendance.checkout_opens_at', '17:00');
    }

    private function shiftDisplayLabel(Presensi $presensi): string
    {
        return $this->isNightShiftPresensi($presensi) ? 'Shift Malam' : 'Shift Siang';
    }

    private function currentUser(Request $request): ?User
    {
        if ($this->userResolved) {
            return $this->cachedUser;
        }

        $this->userResolved = true;
        $nik = $request->session()->get('auth_user.nik');
        if (! is_string($nik) || $nik === '') {
            return null;
        }

        return $this->cachedUser = User::query()->with('lokasi')->where('nik', $nik)->first();
    }

    /**
     * @return Collection<int, Lokasi>
     */
    private function accessibleBranches(Request $request): Collection
    {
        if ($this->cachedBranches !== null) {
            return $this->cachedBranches;
        }

        $manager = $this->currentUser($request);

        if ($manager !== null && $manager->isSuperAdmin()) {
            $branches = Lokasi::query()->orderBy('id')->get();

            return $this->cachedBranches = $branches->isNotEmpty() ? $branches : collect([$this->fallbackLokasi()]);
        }

        if ($manager !== null && $manager->lokasi_id !== null) {
            return $this->cachedBranches = Lokasi::query()->whereKey($manager->lokasi_id)->get();
        }

        $branches = Lokasi::query()->orderBy('id')->get();

        return $this->cachedBranches = $branches->isNotEmpty() ? $branches : collect([$this->fallbackLokasi()]);
    }

    private function resolveManagedBranch(Request $request, ?int $requestedLokasiId = null): Lokasi
    {
        $branches = $this->accessibleBranches($request);

        if ($requestedLokasiId !== null) {
            $matched = $branches->firstWhere('id', $requestedLokasiId);
            abort_unless($matched !== null, 403, 'Anda tidak memiliki otoritas untuk mengakses cabang tersebut.');

            return $matched;
        }

        return $branches->first() ?? $this->fallbackLokasi();
    }

    /**
     * Check exact IP, wildcard prefix (192.168.1.*), or IPv4 CIDR (192.168.1.0/24).
     *
     * @param  array<int, string>  $allowedIps
     */
    private function isAllowedBranchIp(?string $clientIp, array $allowedIps): bool
    {
        if (! is_string($clientIp) || $clientIp === '' || $allowedIps === []) {
            return false;
        }

        foreach ($allowedIps as $rule) {
            $rule = trim((string) $rule);
            if ($rule === '') {
                continue;
            }

            if ($clientIp === $rule) {
                return true;
            }

            if (str_contains($rule, '*')) {
                $prefix = rtrim($rule, '*');
                if ($prefix !== '' && str_starts_with($clientIp, $prefix)) {
                    return true;
                }
            }

            if (str_contains($rule, '/')) {
                [$subnet, $bits] = array_pad(explode('/', $rule, 2), 2, null);
                $maskBits = is_numeric($bits) ? (int) $bits : -1;
                $ipLong = ip2long($clientIp);
                $subnetLong = is_string($subnet) ? ip2long($subnet) : false;

                if ($ipLong !== false && $subnetLong !== false && $maskBits >= 0 && $maskBits <= 32) {
                    $mask = $maskBits === 0 ? 0 : (-1 << (32 - $maskBits));
                    if (($ipLong & $mask) === ($subnetLong & $mask)) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    private function employeeNik(Request $request): string
    {
        $nik = $request->session()->get('auth_user.nik');

        abort_unless(is_string($nik) && $nik !== '', 403, 'Sesi karyawan tidak valid.');

        return $nik;
    }

    /**
     * Number of Monday-Friday days in the month of the given date.
     */
    private function countWorkingDays(CarbonInterface $date): int
    {
        $count = 0;

        for ($day = $date->copy()->startOfMonth(); $day->lte($date->copy()->endOfMonth()); $day->addDay()) {
            if ($day->isWeekday()) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Great-circle distance between two coordinates using the Haversine formula.
     */
    private function haversineDistanceMeters(float $latFrom, float $lngFrom, float $latTo, float $lngTo): float
    {
        $deltaLat = deg2rad($latTo - $latFrom);
        $deltaLng = deg2rad($lngTo - $lngFrom);

        $a = sin($deltaLat / 2) ** 2
            + cos(deg2rad($latFrom)) * cos(deg2rad($latTo)) * sin($deltaLng / 2) ** 2;

        return self::EARTH_RADIUS_METERS * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    private function effectiveMaxAccuracyMeters(Lokasi $lokasi): float
    {
        return max((float) config('attendance.max_accuracy_meters', 250), (float) $lokasi->radius_meters);
    }

    private function fallbackLokasi(): Lokasi
    {
        return Lokasi::query()->orderBy('id')->first() ?? new Lokasi([
            'kode_cabang' => 'BJM',
            'nama_lokasi' => 'Cabang Banjarmasin',
            'latitude' => (float) config('attendance.office_latitude'),
            'longitude' => (float) config('attendance.office_longitude'),
            'radius_meters' => (int) config('attendance.radius_meters'),
            'qr_token' => (string) config('attendance.qr_token'),
            'allowed_ips' => ['103.14.88.19', '127.0.0.1', '::1'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $result
     */
    private function reject(array $result, int $layer, string $title, string $message): JsonResponse
    {
        return response()->json($result + [
            'success' => false,
            'layer' => $layer,
            'title' => $title,
            'message' => $message,
        ], 422);
    }
}
