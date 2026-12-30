<?php

namespace App\Mail\PenyewaanReklame;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class DueContractAlertMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * @param Collection<int, \App\Models\KontrakSewa> $dueContracts
     * @param Collection<int, \App\Models\KontrakSewa> $perluDicopotContracts
     */
    public function __construct(
        public Collection $dueContracts,
        public Collection $perluDicopotContracts,
        public int $days,
        public string $reportDate,
    ) {
    }

    public function envelope(): Envelope
    {
        $totalAlert = $this->dueContracts->count() + $this->perluDicopotContracts->count();

        return new Envelope(
            subject: "[SIPR Reklame] Pengingat Jatuh Tempo ({$totalAlert} Item) - {$this->reportDate}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'penyewaanreklame.emails.due_alert',
        );
    }
}
