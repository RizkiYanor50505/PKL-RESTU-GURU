<?php

namespace Tests\Feature;

use App\Models\AutoReply;
use App\Models\Contact;
use App\Models\WhatsAppMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsAppMenuTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.gowa.url' => 'http://localhost:3000']);

        // Fake GOWA WhatsApp Gateway server
        Http::fake([
            'http://localhost:3000/*' => Http::response(['status' => 'OK'], 200),
        ]);
    }

    /**
     * Helper membuat payload webhook WhatsApp
     */
    private function makePayload(string $body, string $from = '628123456789', string $name = 'Budi Santoso'): array
    {
        return [
            'event' => 'message',
            'payload' => [
                'id' => 'MSG_'.uniqid(),
                'chat_id' => $from.'@s.whatsapp.net',
                'from' => $from.'@s.whatsapp.net',
                'from_name' => $name,
                'is_from_me' => false,
                'body' => $body,
            ],
        ];
    }

    /**
     * 1. Tes saat user mengetik 'menu', bot mengembalikan daftar menu dan mencatat sesi di cache
     */
    public function test_user_triggers_menu_and_starts_session(): void
    {
        AutoReply::create([
            'keyword' => 'syarat',
            'match_type' => 'contains',
            'reply_type' => 'text',
            'reply_text' => 'Ini rincian berkas syarat pendaftaran.',
            'is_active' => true,
        ]);

        AutoReply::create([
            'keyword' => 'lokasi',
            'match_type' => 'contains',
            'reply_type' => 'text',
            'reply_text' => 'Kantor kami berlokasi di Jakarta Pusat.',
            'is_active' => true,
        ]);

        $response = $this->postJson('/chatbotwa/webhook/whatsapp', $this->makePayload('menu'));

        $response->assertStatus(200);

        // Verifikasi sesi cache aktif
        $this->assertTrue(Cache::has('wa_session_628123456789'));

        // Verifikasi bot membalas dengan daftar menu nomor [1] dan [2]
        $this->assertDatabaseHas('whats_app_messages', [
            'sender_phone' => '628123456789',
            'direction' => 'outbound',
        ]);

        $lastOutbound = WhatsAppMessage::where('sender_phone', '628123456789')
            ->where('direction', 'outbound')
            ->latest()
            ->first();

        $this->assertStringContainsString('• *[1]*', $lastOutbound->body);
        $this->assertStringContainsString('Syarat', $lastOutbound->body);
        $this->assertStringContainsString('• *[2]*', $lastOutbound->body);
        $this->assertStringContainsString('Lokasi', $lastOutbound->body);
    }

    /**
     * 2. Tes saat user membalas angka '1', bot membalas aturan keyword '1'
     */
    public function test_user_replies_with_number_1_picks_first_menu_item(): void
    {
        AutoReply::create([
            'keyword' => '1',
            'match_type' => 'exact',
            'reply_type' => 'text',
            'reply_text' => 'Halo {nama}, ini rincian berkas syarat pendaftaran.',
            'is_active' => true,
        ]);

        AutoReply::create([
            'keyword' => '2',
            'match_type' => 'exact',
            'reply_type' => 'text',
            'reply_text' => 'Kantor kami berlokasi di Jakarta Pusat.',
            'is_active' => true,
        ]);

        // User membalas '1'
        $response = $this->postJson('/chatbotwa/webhook/whatsapp', $this->makePayload('1', '628123456789', 'Siti'));

        $response->assertStatus(200);

        // Bot harus membalas aturan syarat dengan personalisasi nama
        $this->assertDatabaseHas('whats_app_messages', [
            'sender_phone' => '628123456789',
            'direction' => 'outbound',
            'body' => 'Halo Siti, ini rincian berkas syarat pendaftaran.',
        ]);
    }

    /**
     * 3. Tes saat user membalas angka '2', bot membalas aturan keyword '2'
     */
    public function test_user_replies_with_number_2_picks_second_menu_item(): void
    {
        AutoReply::create([
            'keyword' => '1',
            'match_type' => 'exact',
            'reply_type' => 'text',
            'reply_text' => 'Ini syarat pendaftaran.',
            'is_active' => true,
        ]);

        AutoReply::create([
            'keyword' => '2',
            'match_type' => 'exact',
            'reply_type' => 'text',
            'reply_text' => 'Kantor kami berlokasi di Jakarta Pusat.',
            'is_active' => true,
        ]);

        // User membalas '2'
        $response = $this->postJson('/chatbotwa/webhook/whatsapp', $this->makePayload('2'));

        $response->assertStatus(200);

        $this->assertDatabaseHas('whats_app_messages', [
            'sender_phone' => '628123456789',
            'direction' => 'outbound',
            'body' => 'Kantor kami berlokasi di Jakarta Pusat.',
        ]);
    }

    /**
     * Tes saat user mengirim angka yang tidak terdaftar (contoh: '4'), bot tidak menebak sembarangan
     */
    public function test_user_replies_with_unregistered_number_triggers_fallback_and_not_guessing(): void
    {
        AutoReply::create([
            'keyword' => '1',
            'match_type' => 'exact',
            'reply_type' => 'text',
            'reply_text' => 'Pilihan 1',
            'is_active' => true,
        ]);

        // User mengirim '4' yang tidak pernah didaftarkan
        $response = $this->postJson('/chatbotwa/webhook/whatsapp', $this->makePayload('4', '628123456789', 'Joko'));

        $response->assertStatus(200);

        // Bot tidak boleh membalas 'Pilihan 1'
        $this->assertDatabaseMissing('whats_app_messages', [
            'sender_phone' => '628123456789',
            'direction' => 'outbound',
            'body' => 'Pilihan 1',
        ]);
    }

    /**
     * 4. Tes broadcast dengan variabel {nama} menggantikan nama kontak yang tersimpan
     */
    public function test_broadcast_replaces_name_variable(): void
    {
        Contact::create([
            'name' => 'Budi Hartono',
            'phone' => '628999888777',
            'category' => 'Mitra',
        ]);

        $response = $this->withSession([
            'auth_role' => 'karyawan',
            'auth_user' => [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad.fauzi@perusahaan.co.id',
                'nik' => 'PKL-2026-081',
                'role_label' => 'Karyawan',
            ],
        ])->post(route('chatbotwa.send.broadcast'), [
            'target_type' => 'all_contacts',
            'message' => 'Halo {nama}, jangan lupa hadir rapat besok!',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHas('success');

        // Pastikan pesan yang terkirim menggunakan nama 'Budi Hartono'
        $this->assertDatabaseHas('whats_app_messages', [
            'sender_phone' => '628999888777',
            'direction' => 'outbound',
            'body' => 'Halo Budi Hartono, jangan lupa hadir rapat besok!',
        ]);
    }

    /**
     * 5. Tes webhook mengabaikan pesan dari grup WhatsApp (@g.us)
     */
    public function test_webhook_ignores_group_messages(): void
    {
        $payload = [
            'event' => 'message',
            'payload' => [
                'id' => 'GRP_MSG_001',
                'chat_id' => '120363028391823@g.us',
                'from' => '120363028391823@g.us',
                'from_name' => 'Grup PKL',
                'is_from_me' => false,
                'body' => 'menu',
            ],
        ];

        $response = $this->postJson('/chatbotwa/webhook/whatsapp', $payload);

        $response->assertStatus(200);
        $response->assertJson(['status' => 'ignored_group_message']);

        // Pastikan tidak ada pesan keluar yang dikirim ke grup
        $this->assertDatabaseMissing('whats_app_messages', [
            'chat_id' => '120363028391823@g.us',
        ]);
    }
}
