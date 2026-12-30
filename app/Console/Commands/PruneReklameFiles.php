<?php

namespace App\Console\Commands;

use App\Models\KontrakSewa;
use App\Models\Pembayaran;
use App\Models\Revisual;
use App\Models\TitikReklame;
use Carbon\Carbon;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

#[Signature('reklame:prune-files {--days=90 : Batas usia (hari) setelah kontrak selesai/batal untuk foto revisual & bukti bayar} {--docs-days=0 : Batas usia (hari) untuk berkas kontrak/penawaran/BA (0 = jangan hapus otomatis)} {--orphan-days=7 : Batas usia minimum (hari) file yatim tidak tercatat di DB} {--dry-run : Simulasi daftar file tanpa menghapus file atau mengubah DB}')]
#[Description('Bersihkan otomatis foto revisual, bukti bayar, dan file yatim lama pada modul Penyewaan Reklame tanpa menghapus foto fisik titik aktif.')]
class PruneReklameFiles extends Command
{
    /**
     * @var list<string>
     */
    private const SUBFOLDERS = [
        'penyewaanreklame/titik',
        'penyewaanreklame/revisual',
        'penyewaanreklame/pembayaran',
        'penyewaanreklame/penawaran',
        'penyewaanreklame/kontrak',
        'penyewaanreklame/berita-acara',
    ];

    public function handle(): int
    {
        $days = max(1, (int) $this->option('days'));
        $docsDays = max(0, (int) $this->option('docs-days'));
        $orphanDays = max(1, (int) $this->option('orphan-days'));
        $dryRun = (bool) $this->option('dry-run');

        $cutoff = Carbon::now()->subDays($days)->startOfDay();
        $docsCutoff = $docsDays > 0 ? Carbon::now()->subDays($docsDays)->startOfDay() : null;
        $orphanCutoff = Carbon::now()->subDays($orphanDays)->getTimestamp();
        $disk = Storage::disk('public');

        $stats = [
            'revisual' => 0,
            'pembayaran' => 0,
            'dokumen' => 0,
            'orphan' => 0,
            'bytes' => 0,
        ];

        $prefix = $dryRun ? '[DRY-RUN] ' : '';
        $this->info("{$prefix}Memeriksa file modul Penyewaan Reklame (kontrak selesai/batal > {$days} hari, docs-days={$docsDays}, orphan > {$orphanDays} hari)...");

        // 1. Foto Revisual lama milik kontrak selesai/batal > $days hari
        if (Schema::hasTable('adv_revisual') && Schema::hasTable('adv_kontrak_sewa')) {
            $revisuals = Revisual::query()
                ->with('kontrakSewa')
                ->whereNotNull('foto_terpasang')
                ->where('foto_terpasang', '!=', '')
                ->whereHas('kontrakSewa', fn ($q) => $q->whereIn('status_kontrak', ['selesai', 'batal']))
                ->get();

            foreach ($revisuals as $rev) {
                $kontrak = $rev->kontrakSewa;
                $refDate = $rev->tgl_tayang_berakhir
                    ?? $kontrak?->tgl_berakhir
                    ?? $rev->updated_at;

                if (! $refDate || $refDate->greaterThan($cutoff)) {
                    continue;
                }

                $path = $rev->foto_terpasang;
                $bytes = $disk->exists($path) ? (int) $disk->size($path) : 0;

                if (! $dryRun) {
                    if ($disk->exists($path)) {
                        $disk->delete($path);
                    }
                    $rev->update(['foto_terpasang' => null]);
                }

                $stats['revisual']++;
                $stats['bytes'] += $bytes;
                $this->line("{$prefix}Revisual #{$rev->id}: {$path} (".round($bytes / 1024, 1).' KB)');
            }
        }

        // 2. Foto/file bukti pembayaran lama milik kontrak selesai/batal > $days hari
        if (Schema::hasTable('adv_pembayaran') && Schema::hasTable('adv_kontrak_sewa')) {
            $pembayarans = Pembayaran::query()
                ->with('kontrakSewa')
                ->whereNotNull('bukti_pembayaran')
                ->where('bukti_pembayaran', '!=', '')
                ->whereHas('kontrakSewa', fn ($q) => $q->whereIn('status_kontrak', ['selesai', 'batal']))
                ->get();

            foreach ($pembayarans as $bayar) {
                $kontrak = $bayar->kontrakSewa;
                $refDate = $kontrak?->tgl_berakhir
                    ?? $bayar->tgl_bayar
                    ?? $bayar->updated_at;

                if (! $refDate || $refDate->greaterThan($cutoff)) {
                    continue;
                }

                $path = $bayar->bukti_pembayaran;
                $bytes = $disk->exists($path) ? (int) $disk->size($path) : 0;

                if (! $dryRun) {
                    if ($disk->exists($path)) {
                        $disk->delete($path);
                    }
                    $bayar->update(['bukti_pembayaran' => null]);
                }

                $stats['pembayaran']++;
                $stats['bytes'] += $bytes;
                $this->line("{$prefix}Bukti Bayar #{$bayar->id}: {$path} (".round($bytes / 1024, 1).' KB)');
            }
        }

        // 3. Berkas legal kontrak (penawaran/kontrak/BA) — HANYA jika --docs-days > 0
        if ($docsCutoff && Schema::hasTable('adv_kontrak_sewa')) {
            $kontraks = KontrakSewa::query()
                ->whereIn('status_kontrak', ['selesai', 'batal'])
                ->get();

            foreach ($kontraks as $kontrak) {
                $refDate = $kontrak->tgl_berakhir ?? $kontrak->updated_at;
                if (! $refDate || $refDate->greaterThan($docsCutoff)) {
                    continue;
                }

                foreach (['file_penawaran', 'file_kontrak', 'file_berita_acara'] as $col) {
                    $path = $kontrak->{$col};
                    if (! $path) {
                        continue;
                    }

                    $bytes = $disk->exists($path) ? (int) $disk->size($path) : 0;
                    if (! $dryRun) {
                        if ($disk->exists($path)) {
                            $disk->delete($path);
                        }
                        $kontrak->update([$col => null]);
                    }

                    $stats['dokumen']++;
                    $stats['bytes'] += $bytes;
                    $this->line("{$prefix}Dokumen {$col} Kontrak #{$kontrak->id}: {$path} (".round($bytes / 1024, 1).' KB)');
                }
            }
        }

        // 4. File yatim (orphan) yang tidak tercatat di DB & berusia > $orphanDays hari
        $referenced = $this->collectReferencedPaths();

        foreach (self::SUBFOLDERS as $folder) {
            if (! $disk->exists($folder)) {
                continue;
            }

            foreach ($disk->files($folder) as $path) {
                if (isset($referenced[$path])) {
                    continue;
                }

                $lastModified = (int) $disk->lastModified($path);
                if ($lastModified > $orphanCutoff) {
                    continue;
                }

                $bytes = (int) $disk->size($path);
                if (! $dryRun) {
                    $disk->delete($path);
                }

                $stats['orphan']++;
                $stats['bytes'] += $bytes;
                $this->line("{$prefix}Orphan: {$path} (".round($bytes / 1024, 1).' KB)');
            }
        }

        $totalFiles = $stats['revisual'] + $stats['pembayaran'] + $stats['dokumen'] + $stats['orphan'];
        $freedMb = round($stats['bytes'] / 1024 / 1024, 2);

        $this->newLine();
        $this->info("{$prefix}Selesai! Total file diproses: {$totalFiles} ({$freedMb} MB).");
        $this->line("  - Revisual     : {$stats['revisual']}");
        $this->line("  - Bukti bayar  : {$stats['pembayaran']}");
        $this->line("  - Dokumen legal: {$stats['dokumen']}");
        $this->line("  - File yatim   : {$stats['orphan']}");
        $this->line('  - Foto fisik titik aktif & kontrak aktif tetap aman.');

        return self::SUCCESS;
    }

    /**
     * @return array<string, true>
     */
    private function collectReferencedPaths(): array
    {
        $paths = [];

        if (Schema::hasTable('adv_titik_reklame')) {
            foreach (TitikReklame::query()->whereNotNull('foto_papan')->pluck('foto_papan') as $p) {
                if ($p !== '') {
                    $paths[$p] = true;
                }
            }
        }

        if (Schema::hasTable('adv_revisual')) {
            foreach (Revisual::query()->whereNotNull('foto_terpasang')->pluck('foto_terpasang') as $p) {
                if ($p !== '') {
                    $paths[$p] = true;
                }
            }
        }

        if (Schema::hasTable('adv_pembayaran')) {
            foreach (Pembayaran::query()->whereNotNull('bukti_pembayaran')->pluck('bukti_pembayaran') as $p) {
                if ($p !== '') {
                    $paths[$p] = true;
                }
            }
        }

        if (Schema::hasTable('adv_kontrak_sewa')) {
            foreach (KontrakSewa::query()->get(['file_penawaran', 'file_kontrak', 'file_berita_acara']) as $k) {
                foreach (['file_penawaran', 'file_kontrak', 'file_berita_acara'] as $col) {
                    if (! empty($k->{$col})) {
                        $paths[$k->{$col}] = true;
                    }
                }
            }
        }

        return $paths;
    }
}
