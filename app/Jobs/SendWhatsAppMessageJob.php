<?php

namespace App\Jobs;

use App\Models\WhatsAppMessage;
use App\Services\WhatsAppService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class SendWhatsAppMessageJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public int $messageId,
        public string $phone,
        public string $message,
    ) {}

    public function handle(WhatsAppService $wa): void
    {
        $this->paceOutgoingMessage();

        $sent = $wa->sendMessage($this->phone, $this->message);

        WhatsAppMessage::where('id', $this->messageId)->update([
            'status' => $sent ? 'sent' : 'failed',
        ]);
    }

    /**
     * Jeda minimal 1,2 detik antar pengiriman beruntun agar aman dari deteksi spam WhatsApp.
     */
    private function paceOutgoingMessage(): void
    {
        if (app()->environment('testing')) {
            return;
        }

        $minIntervalMs = 1200;
        $nowMs = (int) round(microtime(true) * 1000);
        $lastSentMs = (int) Cache::get('chatbotwa_api_last_sent_ms', 0);

        $elapsedMs = $nowMs - $lastSentMs;
        if ($lastSentMs > 0 && $elapsedMs < $minIntervalMs) {
            usleep(($minIntervalMs - $elapsedMs) * 1000);
        }

        Cache::put('chatbotwa_api_last_sent_ms', (int) round(microtime(true) * 1000), 60);
    }
}
