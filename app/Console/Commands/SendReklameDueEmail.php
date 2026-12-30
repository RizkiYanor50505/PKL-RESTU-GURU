<?php

namespace App\Console\Commands;

use App\Mail\PenyewaanReklame\DueContractAlertMail;
use App\Models\KontrakSewa;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

#[Signature('reklame:send-due-email {--days=14 : Batas hari menjelang jatuh tempo} {--to= : Override email penerima (pisahkan koma jika lebih dari satu)} {--dry-run : Simulasi tanpa benar-benar mengirim email}')]
#[Description('Mengirim ringkasan email pengingat jatuh tempo kontrak reklame & daftar materi perlu dicopot.')]
class SendReklameDueEmail extends Command
{
    public function handle(): int
    {
        if (! Schema::hasTable('adv_kontrak_sewa')) {
            $this->warn('Tabel adv_kontrak_sewa belum tersedia.');

            return self::SUCCESS;
        }

        $dryRun = (bool) $this->option('dry-run');
        $days = max(1, (int) $this->option('days'));
        $rawRecipients = trim((string) ($this->option('to') ?: config('penyewaanreklame.alert_email', '')));

        $recipients = array_values(array_unique(array_filter(
            array_map(fn (string $email): string => strtolower(trim($email)), explode(',', $rawRecipients)),
            fn (string $email): bool => $email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) !== false
        )));

        if ($recipients === []) {
            $this->warn('Alamat email penerima belum diatur. Tambahkan REKLAME_ALERT_EMAIL=... di file .env atau gunakan opsi --to=');

            return self::SUCCESS;
        }

        $limitDate = now()->addDays($days)->toDateString();

        $dueContracts = KontrakSewa::query()
            ->with(['titikReklame', 'klien'])
            ->where('status_kontrak', 'aktif')
            ->whereNotNull('tgl_berakhir')
            ->whereDate('tgl_berakhir', '<=', $limitDate)
            ->orderBy('tgl_berakhir')
            ->get();

        $perluDicopotContracts = KontrakSewa::query()
            ->with(['titikReklame', 'klien'])
            ->where('status_kontrak', 'aktif')
            ->where('status_materi', 'perlu_dicopot')
            ->orderBy('tgl_berakhir')
            ->get();

        if ($dueContracts->isEmpty() && $perluDicopotContracts->isEmpty()) {
            $this->info('Tidak ada kontrak jatuh tempo atau materi perlu dicopot. Email tidak dikirim.');

            return self::SUCCESS;
        }

        $reportDate = now()->translatedFormat('d F Y');
        $recipientText = implode(', ', $recipients);
        $prefix = $dryRun ? '[DRY-RUN] ' : '';

        $this->info("{$prefix}Menyiapkan email pengingat ke: {$recipientText}");
        $this->line("{$prefix}Kontrak jatuh tempo (<= {$days} hari): {$dueContracts->count()}");
        $this->line("{$prefix}Materi perlu dicopot: {$perluDicopotContracts->count()}");

        if ($dryRun) {
            foreach ($dueContracts as $kontrak) {
                $kode = $kontrak->titikReklame->kode_titik ?? '-';
                $klien = $kontrak->klien->nama_klien ?? '-';
                $tgl = optional($kontrak->tgl_berakhir)->format('d/m/Y') ?? '-';
                $this->line("[DRY-RUN] - {$kode} ({$klien}) berakhir {$tgl}");
            }

            $this->info('[DRY-RUN] Simulasi selesai. Tidak ada email yang dikirim.');

            return self::SUCCESS;
        }

        Mail::to($recipients)->send(new DueContractAlertMail(
            dueContracts: $dueContracts,
            perluDicopotContracts: $perluDicopotContracts,
            days: $days,
            reportDate: $reportDate,
        ));

        $this->info("Email pengingat jatuh tempo berhasil dikirim ke {$recipientText}.");

        return self::SUCCESS;
    }
}
