<?php

namespace App\Console\Commands;

use App\Services\ReportService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('notifications:prune {--days=90 : Batas usia notifikasi dalam hari sebelum dihapus otomatis (default: 90 hari)}')]
#[Description('Hapus otomatis notifikasi dalam web yang telah berusia lebih dari 90 hari.')]
class PruneOldNotifications extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(ReportService $reportService): int
    {
        $days = max(1, (int) ($this->option('days') ?: 90));
        $this->info("Memulai pembersihan notifikasi yang berusia > {$days} hari...");

        $deletedCount = $reportService->pruneOldNotifications($days);

        $this->info("Selesai! {$deletedCount} notifikasi lama berhasil dihapus otomatis.");

        return self::SUCCESS;
    }
}
