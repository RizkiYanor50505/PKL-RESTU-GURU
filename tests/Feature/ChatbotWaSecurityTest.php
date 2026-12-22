<?php

namespace Tests\Feature;

use App\Models\AutoReply;
use App\Models\WhatsAppMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatbotWaSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_webhook_rejects_requests_without_valid_signature_when_secret_is_configured(): void
    {
        config(['services.gowa.webhook_secret' => 'rahasia-webhook-test']);

        $payload = [
            'event' => 'message',
            'payload' => [
                'from' => '6281234567890@s.whatsapp.net',
                'body' => 'halo',
                'is_from_me' => false,
            ],
        ];

        $this->postJson(route('api.webhook.whatsapp'), $payload)->assertStatus(401);

        $this->postJson(route('api.webhook.whatsapp'), $payload, [
            'X-Hub-Signature-256' => 'sha256=invalid',
        ])->assertStatus(401);
    }

    public function test_webhook_accepts_valid_hmac_signature_and_secret_header(): void
    {
        $secret = 'rahasia-webhook-test';
        config(['services.gowa.webhook_secret' => $secret]);

        $body = json_encode([
            'event' => 'status',
            'payload' => [],
        ]);
        $signature = 'sha256='.hash_hmac('sha256', $body, $secret);

        $this->call('POST', route('api.webhook.whatsapp'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_HUB_SIGNATURE_256' => $signature,
        ], $body)->assertStatus(200);

        $this->postJson(route('api.webhook.whatsapp'), [
            'event' => 'status',
            'payload' => [],
        ], [
            'X-Webhook-Secret' => $secret,
        ])->assertStatus(200);
    }

    public function test_export_logs_neutralizes_csv_formula_injection(): void
    {
        WhatsAppMessage::create([
            'chat_id' => '6281234567890@s.whatsapp.net',
            'sender_phone' => '6281234567890',
            'sender_name' => '+EvilName',
            'direction' => 'inbound',
            'body' => '=CMD|"/C calc"!A0',
            'status' => 'received',
        ]);

        $response = $this->withSession([
            'auth_role' => 'karyawan',
            'auth_user' => [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad.fauzi@perusahaan.co.id',
                'nik' => 'PKL-2026-081',
                'division' => 'Divisi IT Development',
                'role_label' => 'Karyawan',
            ],
        ])->get(route('chatbotwa.logs.export'));

        $response->assertStatus(200);
        $csv = $response->streamedContent();

        $this->assertStringContainsString("'+EvilName", $csv);
        $this->assertStringContainsString("'=CMD|", $csv);
    }

    public function test_numeric_menu_selection_in_session_maps_to_ordered_auto_reply(): void
    {
        config(['services.gowa.webhook_secret' => '']);
        config(['services.gowa.url' => 'http://localhost:3000']);
        Http::fake([
            'http://localhost:3000/*' => Http::response(['status' => 'OK'], 200),
        ]);

        AutoReply::create([
            'keyword' => 'jadwal',
            'match_type' => 'exact',
            'reply_type' => 'text',
            'reply_text' => 'Buka Senin sampai Jumat.',
            'is_active' => true,
        ]);

        $this->postJson('/api/webhook/whatsapp', [
            'event' => 'message',
            'payload' => [
                'id' => 'MENU_1',
                'chat_id' => '628123450001@s.whatsapp.net',
                'from' => '628123450001@s.whatsapp.net',
                'from_name' => 'Tester',
                'is_from_me' => false,
                'body' => 'menu',
            ],
        ])->assertStatus(200);

        $this->postJson('/api/webhook/whatsapp', [
            'event' => 'message',
            'payload' => [
                'id' => 'MENU_2',
                'chat_id' => '628123450001@s.whatsapp.net',
                'from' => '628123450001@s.whatsapp.net',
                'from_name' => 'Tester',
                'is_from_me' => false,
                'body' => '1',
            ],
        ])->assertStatus(200);

        $this->assertDatabaseHas('whats_app_messages', [
            'sender_phone' => '628123450001',
            'direction' => 'outbound',
            'body' => 'Buka Senin sampai Jumat.',
        ]);
    }
}
