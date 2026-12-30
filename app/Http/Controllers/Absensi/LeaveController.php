<?php

namespace App\Http\Controllers\Absensi;

use App\Http\Controllers\Controller;
use App\Models\PengajuanIzin;
use App\Models\Presensi;
use App\Models\User;
use Carbon\CarbonPeriod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LeaveController extends Controller
{
    private const PROOF_DISK = 'local';

    private const PROOF_DIRECTORY = 'bukti-izin';

    /**
     * Show the leave form together with the signed-in employee's stored requests.
     */
    public function index(Request $request): View
    {
        $requests = PengajuanIzin::query()
            ->with('approver')
            ->where('user_id', $this->employee($request)->id)
            ->latest()
            ->get();

        $usedAnnualDays = $requests
            ->where('jenis', 'Cuti Tahunan')
            ->where('status_izin', PengajuanIzin::STATUS_APPROVED)
            ->filter(fn (PengajuanIzin $item) => $item->tgl_mulai->year === now()->year)
            ->sum(fn (PengajuanIzin $item) => $item->durationDays());

        return view('absensi.karyawan.izin', [
            'requests' => $requests,
            'pendingCount' => $requests->where('status_izin', PengajuanIzin::STATUS_PENDING)->count(),
            'approvedCount' => $requests->where('status_izin', PengajuanIzin::STATUS_APPROVED)->count(),
            'rejectedCount' => $requests->where('status_izin', PengajuanIzin::STATUS_REJECTED)->count(),
            'remainingAnnualLeave' => max(0, PengajuanIzin::ANNUAL_LEAVE_QUOTA - $usedAnnualDays),
            'annualQuota' => PengajuanIzin::ANNUAL_LEAVE_QUOTA,
        ]);
    }

    /**
     * Persist a new leave request from the signed-in employee.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'jenis' => ['required', Rule::in(['Sakit', 'Izin Khusus', 'Izin Terlambat'])],
            'tgl_mulai' => ['required', 'date'],
            'tgl_selesai' => ['required', 'date', 'after_or_equal:tgl_mulai'],
            'alasan' => ['required', 'string', 'max:1000'],
            'jam_tiba' => ['nullable', 'date_format:H:i'],
            'foto_bukti' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $reason = $validated['alasan'];
        if ($validated['jenis'] === 'Izin Terlambat' && ! empty($validated['jam_tiba'])) {
            $reason .= ' (Estimasi tiba '.$validated['jam_tiba'].' WITA)';
        }

        $path = $request->hasFile('foto_bukti')
            ? $request->file('foto_bukti')->store(self::PROOF_DIRECTORY, self::PROOF_DISK)
            : null;

        $leave = PengajuanIzin::create([
            'user_id' => $this->employee($request)->id,
            'jenis' => $validated['jenis'],
            'tgl_mulai' => $validated['tgl_mulai'],
            'tgl_selesai' => $validated['tgl_selesai'],
            'alasan' => $reason,
            'foto_bukti' => $path,
            'status_izin' => PengajuanIzin::STATUS_PENDING,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan izin Anda telah masuk ke antrean verifikasi Manajemen.',
            'id' => $leave->id,
        ], 201);
    }

    /**
     * Direct leave (cuti) input by Manajemen that immediately marks attendance status as cuti.
     */
    public function storeByManagement(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'tgl_mulai' => ['required', 'date'],
            'tgl_selesai' => ['required', 'date', 'after_or_equal:tgl_mulai'],
            'alasan' => ['required', 'string', 'max:1000'],
            'foto_bukti' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $manager = $this->currentManager($request);
        $employee = User::query()->whereKey($validated['user_id'])->whereIn('role', ['karyawan', 'supervisor', 'manajement'])->firstOrFail();

        if ($manager !== null && ! $manager->isSuperAdmin() && $employee->lokasi_id !== $manager->lokasi_id) {
            abort(403, 'Anda hanya dapat menginput cuti untuk karyawan cabang Anda sendiri.');
        }

        $path = $request->hasFile('foto_bukti')
            ? $request->file('foto_bukti')->store(self::PROOF_DIRECTORY, self::PROOF_DISK)
            : null;

        $leave = DB::transaction(function () use ($validated, $employee, $manager, $path): PengajuanIzin {
            $leave = PengajuanIzin::create([
                'user_id' => $employee->id,
                'jenis' => 'Cuti Tahunan',
                'tgl_mulai' => $validated['tgl_mulai'],
                'tgl_selesai' => $validated['tgl_selesai'],
                'alasan' => trim($validated['alasan']),
                'foto_bukti' => $path,
                'status_izin' => PengajuanIzin::STATUS_APPROVED,
                'approved_by' => $manager?->id,
                'catatan_admin' => 'Diinput langsung oleh Manajemen.',
            ]);

            $this->syncPresensiForApprovedLeave($leave, $employee, true);

            return $leave;
        });

        $daysCount = $leave->durationDays();

        return response()->json([
            'success' => true,
            'id' => $leave->id,
            'days_count' => $daysCount,
            'message' => 'Cuti '.$employee->name.' ('.$daysCount.' hari) disimpan dan status presensi otomatis ditandai Cuti.',
        ], 201);
    }

    /**
     * Approve or reject a pending request as the signed-in manager.
     */
    public function decide(Request $request, PengajuanIzin $izin): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([PengajuanIzin::STATUS_APPROVED, PengajuanIzin::STATUS_REJECTED])],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        $izin->loadMissing('user');
        $manager = $this->currentManager($request);

        if ($manager !== null && ! $manager->isSuperAdmin() && $izin->user?->lokasi_id !== $manager->lokasi_id) {
            abort(403, 'Anda tidak memiliki otoritas memutuskan izin karyawan cabang lain.');
        }

        if (! $izin->isPending()) {
            return response()->json([
                'success' => false,
                'message' => 'Pengajuan ini sudah diputuskan sebelumnya.',
            ], 409);
        }

        $approved = $validated['status'] === PengajuanIzin::STATUS_APPROVED;

        DB::transaction(function () use ($izin, $validated, $manager, $approved): void {
            $izin->update([
                'status_izin' => $validated['status'],
                'approved_by' => $manager?->id,
                'catatan_admin' => $validated['catatan_admin'] ?? null,
            ]);

            if ($approved && $izin->user !== null) {
                $this->syncPresensiForApprovedLeave($izin, $izin->user, false);
            }
        });

        $pendingQuery = PengajuanIzin::query()->where('status_izin', PengajuanIzin::STATUS_PENDING);
        $branchId = ($manager !== null && ! $manager->isSuperAdmin())
            ? $manager->lokasi_id
            : $izin->user?->lokasi_id;
        if ($branchId !== null) {
            $pendingQuery->whereHas('user', fn ($query) => $query->where('lokasi_id', $branchId));
        }

        return response()->json([
            'success' => true,
            'status' => $izin->status_izin,
            'message' => 'Izin '.$izin->user->name.($approved ? ' telah disetujui.' : ' telah ditolak.'),
            'pending_count' => $pendingQuery->count(),
        ]);
    }

    /**
     * Stream the stored proof attachment to authorized personnel.
     */
    public function proof(Request $request, PengajuanIzin $izin): BinaryFileResponse
    {
        abort_unless($izin->foto_bukti !== null, 404);
        $izin->loadMissing('user');

        $role = $request->session()->get('auth_role');
        if ($role === 'karyawan') {
            $user = User::query()->where('nik', $request->session()->get('auth_user.nik'))->first();
            abort_unless($user !== null && $izin->user_id === $user->id, 403, 'Anda tidak berhak melihat berkas ini.');
        } else {
            $manager = $this->currentManager($request);
            if ($manager !== null && ! $manager->isSuperAdmin() && $izin->user?->lokasi_id !== $manager->lokasi_id) {
                abort(403, 'Anda tidak berhak melihat lampiran karyawan cabang lain.');
            }
        }

        return response()->file(Storage::disk(self::PROOF_DISK)->path($izin->foto_bukti));
    }

    /**
     * Sync full-day approved leaves (Cuti, Sakit, Izin Khusus) into presensis so dates stay non-empty.
     */
    private function syncPresensiForApprovedLeave(PengajuanIzin $leave, User $employee, bool $overwriteExisting): void
    {
        // Izin Terlambat keeps the scan late_minutes intact so recap highlights Kuning automatically
        if ($leave->jenis === 'Izin Terlambat' || ! is_string($employee->nik) || $employee->nik === '') {
            return;
        }

        $status = match ($leave->jenis) {
            'Sakit' => Presensi::STATUS_SICK,
            'Izin Khusus' => Presensi::STATUS_EXCUSED,
            default => Presensi::STATUS_LEAVE,
        };

        $note = $leave->jenis.' - '.Str::limit($leave->alasan, 180);

        foreach (CarbonPeriod::create($leave->tgl_mulai, $leave->tgl_selesai) as $date) {
            $dateStr = $date->toDateString();
            $existing = Presensi::query()
                ->where('nik', $employee->nik)
                ->whereDate('attendance_date', $dateStr)
                ->first();

            if ($existing !== null && $existing->masuk_at !== null && ! $overwriteExisting) {
                continue;
            }

            Presensi::updateOrCreate(
                [
                    'nik' => $employee->nik,
                    'attendance_date' => $dateStr,
                ],
                [
                    'user_id' => $employee->id,
                    'lokasi_id' => $employee->lokasi_id,
                    'pengajuan_izin_id' => $leave->id,
                    'status' => $status,
                    'late_minutes' => 0,
                    'keterangan' => $note,
                ]
            );
        }
    }

    private function currentManager(Request $request): ?User
    {
        $nik = $request->session()->get('auth_user.nik');
        if (! is_string($nik) || $nik === '') {
            return null;
        }

        return User::query()->where('nik', $nik)->first();
    }

    /**
     * Resolve the stored employee behind the current session NIK.
     */
    private function employee(Request $request): User
    {
        $nik = $request->session()->get('auth_user.nik');
        abort_unless(is_string($nik) && $nik !== '', 403, 'Sesi karyawan tidak valid.');

        return User::query()->firstOrCreate(
            ['nik' => $nik],
            [
                'name' => (string) ($request->session()->get('auth_user.name') ?? 'Karyawan'),
                'email' => (string) ($request->session()->get('auth_user.email') ?? strtolower($nik).'@perusahaan.co.id'),
                'password' => bcrypt('password'),
                'role' => 'karyawan',
                'division' => (string) ($request->session()->get('auth_user.division') ?? 'Divisi Umum'),
                'is_active' => true,
            ]
        );
    }
}
