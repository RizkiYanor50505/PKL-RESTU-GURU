<?php

namespace Tests\Feature;

use App\Models\ChatbotSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatbotWaApiTest extends TestCase
{
    use RefreshDatabase;

    protected function actingAsChatbotUser(): self
    {
        return $this->withSession([
            'auth_role' => 'karyawan',
            'auth_user' => [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad.fauzi@perusahaan.co.id',
                'nik' => 'PKL-2026-081',
                'division' => 'Divisi IT Development',
                'role_label' => 'Karyawan',
            ],
        ]);
    }

    public function test_api_status_endpoint_requires_api_key(): void
    {
        $response = $this->getJson('/chatbotwa/api/v1/status');
        $response->assertStatus(401)
            ->assertJson(['success' => false]);
    }

    public function test_api_status_endpoint_rejects_invalid_api_key(): void
    {
        $response = $this->withHeaders([
            'X-API-KEY' => 'invalid-random-key',
        ])->getJson('/chatbotwa/api/v1/status');

        $response->assertStatus(401)
            ->assertJson(['success' => false]);
    }

    public function test_api_status_endpoint_succeeds_with_valid_key(): void
    {
        $apiKey = 'test-secret-key-12345';
        ChatbotSetting::set('api_gateway_key', $apiKey);
        ChatbotSetting::set('api_gateway_enabled', '1');

        $response = $this->withHeaders([
            'X-API-KEY' => $apiKey,
        ])->getJson('/chatbotwa/api/v1/status');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'online',
                    'connected',
                ],
            ]);
    }

    public function test_api_status_endpoint_blocked_when_api_disabled(): void
    {
        $apiKey = 'test-secret-key-12345';
        ChatbotSetting::set('api_gateway_key', $apiKey);
        ChatbotSetting::set('api_gateway_enabled', '0');

        $response = $this->withHeaders([
            'X-API-KEY' => $apiKey,
        ])->getJson('/chatbotwa/api/v1/status');

        $response->assertStatus(403)
            ->assertJson([
                'success' => false,
                'message' => 'Layanan akses API Chatbot WA sedang dinonaktifkan oleh Administrator.',
            ]);
    }

    public function test_api_send_message_validates_input(): void
    {
        $apiKey = 'test-secret-key-12345';
        ChatbotSetting::set('api_gateway_key', $apiKey);
        ChatbotSetting::set('api_gateway_enabled', '1');

        $response = $this->withHeaders([
            'X-API-KEY' => $apiKey,
        ])->postJson('/chatbotwa/api/v1/send-message', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['phone', 'message']);
    }

    public function test_api_key_regeneration_route(): void
    {
        ChatbotSetting::set('api_gateway_key', 'old-key');

        $response = $this->actingAsChatbotUser()->post(route('chatbotwa.settings.api_key.regenerate'));
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertNotEquals('old-key', ChatbotSetting::get('api_gateway_key'));
    }

    public function test_api_toggle_status_route(): void
    {
        ChatbotSetting::set('api_gateway_enabled', '1');

        $response = $this->actingAsChatbotUser()->post(route('chatbotwa.settings.api_key.toggle'));
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertEquals('0', ChatbotSetting::get('api_gateway_enabled'));
    }

    public function test_api_send_message_succeeds_with_emergency_rate_limit_headers(): void
    {
        config(['services.gowa.url' => 'http://localhost:3000']);

        Http::fake([
            'http://localhost:3000/*' => Http::response(['code' => 'SUCCESS'], 200),
        ]);

        $apiKey = 'test-secret-key-12345';
        ChatbotSetting::set('api_gateway_key', $apiKey);
        ChatbotSetting::set('api_gateway_enabled', '1');

        $response = $this->withHeaders([
            'X-API-KEY' => $apiKey,
        ])->postJson('/chatbotwa/api/v1/send-message', [
            'phone' => '081234567890',
            'message' => 'Tes notifikasi aman',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status' => 'sent',
            ])
            ->assertHeader('X-RateLimit-Limit', '60');
    }
}
