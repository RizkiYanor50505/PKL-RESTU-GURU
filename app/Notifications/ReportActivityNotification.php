<?php

namespace App\Notifications;

use App\Enums\ReportStatus;
use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class ReportActivityNotification extends Notification
{
    use Queueable;

    /**
     * @param  list<string>  $channels
     */
    public function __construct(
        public readonly Report $report,
        public readonly string $event,
        public readonly array $channels = ['database', 'mail'],
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        $activeChannels = [];

        if (in_array('database', $this->channels, true)) {
            $activeChannels[] = 'database';
        }

        if (
            in_array('mail', $this->channels, true)
            && isset($notifiable->email)
            && filter_var($notifiable->email, FILTER_VALIDATE_EMAIL)
        ) {
            $activeChannels[] = 'mail';
        }

        return $activeChannels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $report = $this->report->loadMissing(['asset.branch', 'branch', 'technician']);
        $branchName = $report->branch?->name ?? $report->asset?->branch?->name ?? '—';
        $assetName = $report->asset?->name ?? 'Mesin / Alat';
        $assetCode = $report->asset?->code ? " ({$report->asset->code})" : '';
        $url = route('pemeliharaanalat.reports.show', $report);

        $mail = (new MailMessage)
            ->subject($this->mailSubject($report))
            ->greeting('Halo '.($notifiable->name ?? 'Rekan').',')
            ->line($this->mailIntro($report))
            ->line("• No. Laporan: {$report->report_number}")
            ->line("• Cabang: {$branchName}")
            ->line("• Mesin / Alat: {$assetName}{$assetCode}")
            ->line("• Status Saat Ini: {$report->status->label()}");

        if ($this->event === 'created') {
            $mail->line("• Pelapor: {$report->reporter_name}")
                ->line('• Kendala: '.Str::limit($report->issue_description, 220));
        } else {
            if ($report->technician) {
                $mail->line("• Super Admin Penanggung Jawab: {$report->technician->name}");
            }
            if ($report->repair_notes) {
                $mail->line('• Catatan Penanganan: '.Str::limit($report->repair_notes, 220));
            }
            if ($report->replaced_parts) {
                $mail->line("• Suku Cadang Diganti: {$report->replaced_parts}");
            }
            if ($report->status === ReportStatus::Selesai && $report->repair_cost !== null) {
                $mail->line('• Biaya Servis: '.rupiah((float) $report->repair_cost));
            }
        }

        return $mail
            ->action('Lihat Detail Laporan', $url)
            ->line('Email ini dikirim otomatis oleh Sistem Pemeliharaan Alat Restu Guru Promosindo.');
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $report = $this->report->loadMissing(['asset.branch', 'branch', 'technician']);
        $branchName = $report->branch?->name ?? $report->asset?->branch?->name ?? '—';
        $assetName = $report->asset?->name ?? 'Mesin / Alat';

        [$title, $message, $icon, $tone] = match ($this->event) {
            'created' => [
                "Laporan Baru {$report->report_number}",
                "{$report->reporter_name} melaporkan kendala pada {$assetName} ({$branchName}).",
                'bi-megaphone-fill',
                'warning',
            ],
            'assigned' => [
                "Penugasan {$report->report_number}",
                "Laporan {$assetName} ({$branchName}) ditangani oleh ".($report->technician?->name ?? 'Super Admin').'.',
                'bi-person-check-fill',
                'info',
            ],
            'diproses' => [
                "Sedang Diproses · {$report->report_number}",
                "{$assetName} sedang ditangani".($report->technician ? " oleh {$report->technician->name}." : '.'),
                'bi-gear-wide-connected',
                'info',
            ],
            'selesai' => [
                "Perbaikan Selesai · {$report->report_number}",
                "{$assetName} ({$branchName}) selesai diperbaiki".($report->repair_cost !== null ? ' · '.rupiah((float) $report->repair_cost) : '.'),
                'bi-check-circle-fill',
                'success',
            ],
            'dibatalkan' => [
                "Laporan Dibatalkan · {$report->report_number}",
                "Laporan kendala {$assetName} ({$branchName}) dibatalkan.",
                'bi-x-circle-fill',
                'secondary',
            ],
            default => [
                "Pembaruan {$report->report_number}",
                "Status laporan {$assetName} diperbarui menjadi {$report->status->label()}.",
                'bi-bell-fill',
                'info',
            ],
        };

        return [
            'event' => $this->event,
            'report_id' => $report->id,
            'report_number' => $report->report_number,
            'asset_name' => $assetName,
            'branch_name' => $branchName,
            'title' => $title,
            'message' => $message,
            'icon' => $icon,
            'tone' => $tone,
            'url' => route('pemeliharaanalat.reports.show', $report),
        ];
    }

    private function mailSubject(Report $report): string
    {
        return match ($this->event) {
            'created' => "[Pemeliharaan Alat] Laporan Kendala Baru — {$report->report_number}",
            'assigned' => "[Pemeliharaan Alat] Penugasan Super Admin — {$report->report_number}",
            'diproses' => "[Pemeliharaan Alat] Laporan Sedang Diproses — {$report->report_number}",
            'selesai' => "[Pemeliharaan Alat] Perbaikan Selesai — {$report->report_number}",
            'dibatalkan' => "[Pemeliharaan Alat] Laporan Dibatalkan — {$report->report_number}",
            default => "[Pemeliharaan Alat] Pembaruan Laporan — {$report->report_number}",
        };
    }

    private function mailIntro(Report $report): string
    {
        return match ($this->event) {
            'created' => 'Ada laporan kendala mesin/alat baru yang perlu segera ditindaklanjuti:',
            'assigned' => 'Laporan kendala berikut telah ditugaskan untuk penanganan Super Admin:',
            'diproses' => 'Laporan kendala mesin/alat Anda saat ini sedang dalam proses penanganan:',
            'selesai' => 'Perbaikan mesin/alat pada laporan berikut telah selesai dikerjakan:',
            'dibatalkan' => 'Laporan kendala berikut telah dibatalkan:',
            default => 'Ada pembaruan status pada laporan kendala berikut:',
        };
    }
}
