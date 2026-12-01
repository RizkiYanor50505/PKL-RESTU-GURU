<?php

namespace Tests\Feature;

use App\Models\AutoReply;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsAppWebhookTest extends TestCase
{
    use RefreshDatabase;

    public function test_webhook_receives_and_stores_inbound_message(): void
    {
        AutoReply::create([
            'keyword' => 'menu',
            'match_type' => 'exact',
            'reply_text' => 'Ini menu layanan bot.',
            'is_active' => true,
        ]);

        $payload = [
            'event' => 'message',
            'payload' => [
                'id' => 'TEST_MSG_123',
                'chat_id' => '628123456789@s.whatsapp.net',
                'from' => '628123456789@s.whatsapp.net',
                'from_name' => 'Andi Wijaya',
                'is_from_me' => false,
                'body' => 'menu',
            ],
        ];

        $response = $this->postJson('/chatbotwa/webhook/whatsapp', $payload);

        $response->assertStatus(200);
        $response->assertJson(['status' => 'success']);

        $this->assertDatabaseHas('whats_app_messages', [
            'sender_phone' => '628123456789',
            'sender_name' => 'Andi Wijaya',
            'direction' => 'inbound',
            'body' => 'menu',
        ]);

        $this->assertDatabaseHas('contacts', [
            'phone' => '628123456789',
            'name' => 'Andi Wijaya',
        ]);
    }

    public function test_webhook_ignores_self_message(): void
    {
        $payload = [
            'event' => 'message',
            'payload' => [
                'id' => 'SELF_MSG_456',
                'chat_id' => '628123456789@s.whatsapp.net',
                'from' => '628123456789@s.whatsapp.net',
                'is_from_me' => true,
                'body' => 'Hello myself',
            ],
        ];

        $response = $this->postJson('/chatbotwa/webhook/whatsapp', $payload);

        $response->assertStatus(200);
        $response->assertJson(['status' => 'ignored_self_message']);

        $this->assertDatabaseMissing('whats_app_messages', [
            'body' => 'Hello myself',
        ]);
    }

    public function test_webhook_replies_with_location_when_location_rule_matches(): void
    {
        AutoReply::create([
            'keyword' => 'kantor',
            'match_type' => 'contains',
            'reply_type' => 'location',
            'reply_text' => 'Lokasi kantor kami',
            'extra_data' => [
                'latitude' => -6.175392,
                'longitude' => 106.827153,
            ],
            'is_active' => true,
        ]);

        Http::fake([
            'http://localhost:3000/send/message' => Http::response(['status' => 'OK'], 200),
            'http://localhost:3000/send/location' => Http::response(['status' => 'OK'], 200),
        ]);

        $payload = [
            'event' => 'message',
            'payload' => [
                'id' => 'MSG_LOCATION_1',
                'chat_id' => '628111111111@s.whatsapp.net',
                'from' => '628111111111@s.whatsapp.net',
                'from_name' => 'Rizky',
                'is_from_me' => false,
                'body' => 'alamat kantor di mana ya?',
            ],
        ];

        $response = $this->postJson('/chatbotwa/webhook/whatsapp', $payload);

        $response->assertStatus(200);
        $response->assertJson(['status' => 'success']);

        $this->assertDatabaseHas('whats_app_messages', [
            'sender_phone' => '628111111111',
            'direction' => 'outbound',
        ]);
    }
}
