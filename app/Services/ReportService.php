<?php

namespace App\Services;

use App\Enums\ReportStatus;
use App\Models\Asset;
use App\Models\Report;
use App\Models\User;
use App\Notifications\ReportActivityNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Logika bisnis laporan kendala: pembuatan, penanganan, penghapusan,
 * serta sinkronisasi status aset terkait.
 */
class ReportService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, ?User $reporter = null): Report
    {
        $report = DB::transaction(function () use ($data, $reporter) {
            $asset = Asset::findOrFail($data['asset_id']);

            $photoPath = null;
            if (isset($data['photo']) && $data['photo'] instanceof UploadedFile) {
                $photoPath = $data['photo']->store('reports/photos', 'public');
            }

            $report = Report::create([
                'report_number' => Report::nextNumber(),
                'branch_id' => $asset->branch_id,
                'asset_id' => $asset->id,
                'user_id' => $reporter?->id,
                'reporter_name' => $data['reporter_name'],
                'issue_description' => $data['issue_description'],
                'photo_path' => $photoPath,
                'status' => ReportStatus::Menunggu,
                'reported_at' => now(),
            ]);

            $asset->syncStatus();

            return $report;
        });

        $this->notifyOnCreated($report, $reporter);

        return $report;
    }

    /**
     * Perbarui penanganan oleh teknisi/admin dan jaga konsistensi linimasa.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateHandling(Report $report, array $data, ?User $actor = null): Report
    {
        $previousStatus = $report->status;
        $previousTechnicianId = $report->technician_id;

        $report = DB::transaction(function () use ($report, $data) {
            $status = ReportStatus::from($data['status']);

            $report->fill([
                'status' => $status,
                'technician_id' => $data['technician_id'] ?? null,
                'repair_notes' => $data['repair_notes'] ?? null,
                'replaced_parts' => $data['replaced_parts'] ?? null,
                'repair_cost' => $data['repair_cost'] ?? null,
            ]);

            $this->syncTimeline($report, $status);

            $report->save();
            $report->asset->syncStatus();

            return $report;
        });

        $this->notifyOnUpdated($report, $previousStatus, $previousTechnicianId, $actor);

        return $report;
    }

    public function delete(Report $report): void
    {
        DB::transaction(function () use ($report) {
            $asset = $report->asset;

            if ($report->photo_path && Storage::disk('public')->exists($report->photo_path)) {
                Storage::disk('public')->delete($report->photo_path);
            }

            $report->delete();
            $asset->syncStatus();
        });
    }

    /**
     * Bersihkan file foto dokumentasi laporan yang telah berusia lebih dari $days hari (default 90 hari / 3 bulan).
     * Data laporan, histori kerusakan, dan rekap biaya tetap utuh, hanya file foto yang direset untuk hemat penyimpanan.
     *
     * @return array{deleted_count: int, freed_bytes: int}
     */
    public function pruneOldPhotos(int $days = 90): array
    {
        $cutoff = now()->subDays($days);
        $reports = Report::query()
            ->whereNotNull('photo_path')
            ->where('reported_at', '<=', $cutoff)
            ->get();

        $deletedCount = 0;
        $freedBytes = 0;
        $disk = Storage::disk('public');

        foreach ($reports as $report) {
            if ($report->photo_path && $disk->exists($report->photo_path)) {
                $freedBytes += $disk->size($report->photo_path);
                $disk->delete($report->photo_path);
            }

            $report->update([
                'photo_path' => null,
                'photo_cleaned_at' => now(),
            ]);

            $deletedCount++;
        }

        return [
            'deleted_count' => $deletedCount,
            'freed_bytes' => $freedBytes,
        ];
    }

    /**
     * Hapus otomatis notifikasi dalam web yang berusia lebih dari $days hari (default 90 hari).
     */
    public function pruneOldNotifications(int $days = 90): int
    {
        $cutoff = now()->subDays(max(1, $days));

        return DatabaseNotification::query()
            ->where('created_at', '<=', $cutoff)
            ->delete();
    }

    /**
     * Jalankan pembersihan notifikasi > $days hari secara berkala (maksimal sekali per 12 jam)
     * agar pembersihan otomatis tetap berjalan meskipun cron scheduler server belum aktif.
     */
    public function pruneOldNotificationsPeriodically(int $days = 90): void
    {
        try {
            Cache::remember(
                "pemeliharaanalat:notifications_pruned_{$days}d",
                now()->addHours(12),
                fn (): int => $this->pruneOldNotifications($days),
            );
        } catch (\Throwable $e) {
            Log::warning('Gagal menjalankan pembersihan otomatis notifikasi lama.', [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Atur processed_at / resolved_at sesuai status baru.
     */
    private function syncTimeline(Report $report, ReportStatus $status): void
    {
        match ($status) {
            ReportStatus::Menunggu => $report->fill([
                'processed_at' => null,
                'resolved_at' => null,
            ]),
            ReportStatus::Diproses => $report->fill([
                'processed_at' => $report->processed_at ?? now(),
                'resolved_at' => null,
            ]),
            ReportStatus::Selesai => $report->fill([
                'processed_at' => $report->processed_at ?? now(),
                'resolved_at' => $report->resolved_at ?? now(),
            ]),
            ReportStatus::Dibatalkan => $report->fill([
                'resolved_at' => null,
            ]),
        };
    }

    /**
     * Kirim notifikasi lonceng (database) dan email saat laporan baru dibuat.
     */
    private function notifyOnCreated(Report $report, ?User $reporter): void
    {
        $recipients = User::query()
            ->where('is_active', true)
            ->where(function ($query) use ($report): void {
                $query->where('role', User::ROLE_SUPER_ADMIN)
                    ->orWhere(function ($q2) use ($report): void {
                        $q2->where(function ($roleQuery): void {
                            $roleQuery->whereIn('role', [User::ROLE_MANAGER, 'manajemen', 'admin', 'teknisi'])
                                ->orWhere('division', 'like', '%teknisi%');
                        })->where(function ($branchQuery) use ($report): void {
                            $branchQuery->whereNull('branch_id')
                                ->orWhere('branch_id', $report->branch_id);
                        });
                    });
            })
            ->get()
            ->when($reporter, fn (Collection $users) => $users->reject(fn (User $u) => $u->is($reporter)))
            ->unique('id');

        $this->dispatchNotification($recipients, $report, 'created');
    }

    /**
     * Kirim notifikasi lonceng (database) dan email saat penanganan/status laporan berubah.
     */
    private function notifyOnUpdated(Report $report, ReportStatus $previousStatus, ?int $previousTechnicianId, ?User $actor): void
    {
        $statusChanged = $report->status !== $previousStatus;
        $technicianChanged = $report->technician_id !== null && $report->technician_id !== $previousTechnicianId;

        if (! $statusChanged && ! $technicianChanged) {
            return;
        }

        $report->loadMissing(['reporter', 'technician']);

        $event = $statusChanged ? $report->status->value : 'assigned';
        $recipients = collect();

        if ($report->reporter && $report->reporter->is_active) {
            $recipients->push($report->reporter);
        }

        if ($technicianChanged && $report->technician && $report->technician->is_active) {
            $recipients->push($report->technician);
        }

        if (in_array($report->status, [ReportStatus::Selesai, ReportStatus::Dibatalkan], true)) {
            $admins = User::query()
                ->where('is_active', true)
                ->where(function ($query) use ($report): void {
                    $query->where('role', User::ROLE_SUPER_ADMIN)
                        ->orWhere(function ($q2) use ($report): void {
                            $q2->whereIn('role', [User::ROLE_MANAGER, 'manajemen', 'admin'])
                                ->where(function ($branchQuery) use ($report): void {
                                    $branchQuery->whereNull('branch_id')
                                        ->orWhere('branch_id', $report->branch_id);
                                });
                        });
                })
                ->get();

            $recipients = $recipients->merge($admins);
        }

        $recipients = $recipients
            ->when($actor, fn (Collection $users) => $users->reject(fn (User $u) => $u->is($actor)))
            ->unique('id');

        $this->dispatchNotification($recipients, $report, $event);
    }

    /**
     * Simpan notifikasi database dulu (selalu berhasil untuk lonceng), lalu kirim email secara aman.
     *
     * @param  Collection<int, User>  $recipients
     */
    private function dispatchNotification(Collection $recipients, Report $report, string $event): void
    {
        foreach ($recipients as $recipient) {
            try {
                $recipient->notify(new ReportActivityNotification($report, $event, ['database']));
            } catch (\Throwable $e) {
                Log::warning('Gagal menyimpan notifikasi database laporan.', [
                    'report_id' => $report->id,
                    'user_id' => $recipient->id,
                    'error' => $e->getMessage(),
                ]);
            }

            try {
                $recipient->notify(new ReportActivityNotification($report, $event, ['mail']));
            } catch (\Throwable $e) {
                Log::warning('Gagal mengirim notifikasi email laporan (periksa konfigurasi SMTP di .env).', [
                    'report_id' => $report->id,
                    'user_id' => $recipient->id,
                    'email' => $recipient->email,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }
}
