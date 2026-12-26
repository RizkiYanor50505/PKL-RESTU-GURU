<?php

namespace App\Http\Controllers\ChatbotWa\Api;

use App\Http\Controllers\Controller;
use App\Jobs\SendWhatsAppMessageJob;
use App\Models\WhatsAppMessage;
use App\Services\WhatsAppService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WhatsAppApiController extends Controller
{
    /**
     * Endpoint API: Kirim Pesan Teks WhatsApp
     * POST /api/v1/chatbotwa/send-message
     */
    public function sendMessage(Request $request, WhatsAppService $wa): JsonResponse
    {
        $validated = $request->validate([
            'phone' => 'required|string',
            'message' => 'required|string',
            'sender' => 'nullable|string|max:50',
        ]);

        $phone = $wa->formatPhone($validated['phone']);
        $message = trim($validated['message']);
        $senderName = $validated['sender'] ?? 'API Gateway';

        $msgRecord = WhatsAppMessage::create([
            'chat_id' => $phone.'@s.whatsapp.net',
            'sender_phone' => $phone,
            'sender_name' => $senderName,
            'direction' => 'outbound',
            'body' => $message,
            'status' => 'queued',
        ]);

        if (config('queue.default') === 'sync') {
            SendWhatsAppMessageJob::dispatchSync($msgRecord->id, $phone, $message);
            $msgRecord->refresh();
            $sent = $msgRecord->status === 'sent';

            return response()->json([
                'success' => $sent,
                'status' => $sent ? 'sent' : 'failed',
                'message' => $sent ? 'Pesan WhatsApp berhasil dikirim.' : 'Pesan belum terkirim. WhatsApp belum terhubung, silakan scan QR di dashboard.',
                'data' => [
                    'id' => $msgRecord->id,
                    'phone' => $phone,
                    'sender' => $senderName,
                    'timestamp' => $msgRecord->created_at->toIso8601String(),
                ],
            ], $sent ? 200 : 502);
        }

        SendWhatsAppMessageJob::dispatch($msgRecord->id, $phone, $message);

        return response()->json([
            'success' => true,
            'status' => 'queued',
            'message' => 'Pesan WhatsApp masuk ke antrean pengiriman.',
            'data' => [
                'id' => $msgRecord->id,
                'phone' => $phone,
                'sender' => $senderName,
                'timestamp' => $msgRecord->created_at->toIso8601String(),
            ],
        ], 202);
    }

    /**
     * Endpoint API: Status Gateway WhatsApp
     * GET /api/v1/chatbotwa/status
     */
    public function status(WhatsAppService $wa): JsonResponse
    {
        $status = $wa->getStatus();

        return response()->json([
            'success' => true,
            'data' => [
                'online' => $status['online'] ?? false,
                'connected' => $status['connected'] ?? false,
                'active_device' => $status['device'] ?? null,
                'connected_count' => $status['connected_count'] ?? 0,
            ],
        ]);
    }

    /**
     * Memberi jeda aman antar pengiriman beruntun (~1.2 detik) agar tidak memicu spam WhatsApp,
     * tanpa memperlambat pengiriman tunggal yang jarang.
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
