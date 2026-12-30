<?php

namespace App\Console\Commands;

use App\Models\KontrakSewa;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

#[Signature('reklame:sync-status {--dry-run : Simulasi daftar kontrak yang akan ditandai tanpa mengubah database}')]
#[Description('Otomatis menandai kontrak aktif yang telah melewati tanggal berakhir menjadi status_materi = perlu_dicopot.')]
class SyncReklameStatus extends Command
{
    public function handle(): int
    {
        if (! Schema::hasTable('adv_kontrak_sewa')) {
            $this->warn('Tabel adv_kontrak_sewa belum tersedia.');

            return self::SUCCESS;
        }

        $dryRun = (bool) $this->option('dry-run');
        $today = now()->toDateString();
        $prefix = $dryRun ? '[DRY-RUN] ' : '';

        $expiredContracts = KontrakSewa::query()
            ->with(['titikReklame', 'klien'])
            ->where('status_kontrak', 'aktif')
            ->whereNotNull('tgl_berakhir')
            ->whereDate('tgl_berakhir', '<', $today)
            ->whereNotIn('status_materi', ['perlu_dicopot', 'sudah_dicopot'])
            ->orderBy('tgl_berakhir')
            ->get();

        $this->info("{$prefix}Memeriksa kontrak aktif yang melewati tanggal berakhir ({$today})...");

        if ($expiredContracts->isEmpty()) {
            $this->info("{$prefix}Tidak ada kontrak baru yang perlu ditandai 'perlu_dicopot'.");

            return self::SUCCESS;
        }

        foreach ($expiredContracts as $kontrak) {
            $kode = $kontrak->titikReklame->kode_titik ?? '-';
            $klien = $kontrak->klien->nama_klien ?? '-';
            $tglAkhir = optional($kontrak->tgl_berakhir)->format('d/m/Y') ?? '-';

            if (! $dryRun) {
                $kontrak->update(['status_materi' => 'perlu_dicopot']);
            }

            $this->line("{$prefix}{$kode} ({$klien}) berakhir {$tglAkhir} -> ditandai perlu_dicopot");
        }

        $this->newLine();
        $this->info("{$prefix}Selesai! {$expiredContracts->count()} kontrak ditandai 'perlu_dicopot'. Status titik tetap 'Tersewa' sampai materi dikonfirmasi turun.");

        return self::SUCCESS;
    }
}
