<?php

namespace Tests\Feature;

use App\Models\AutoReply;
use App\Models\ChatbotSetting;
use App\Models\Contact;
use App\Models\MessageTemplate;
use App\Models\WhatsAppMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ChatbotWaDashboardTest extends TestCase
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

    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $response = $this->get(route('chatbotwa.dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_dashboard_renders_successfully(): void
    {
        $response = $this->actingAsChatbotUser()->get(route('chatbotwa.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Chatbot WA');
        $response->assertSee('Ringkasan');
    }

    public function test_chat_tab_renders_successfully(): void
    {
        $response = $this->actingAsChatbotUser()->get(route('chatbotwa.dashboard', ['tab' => 'chat']));
        $response->assertStatus(200);
        $response->assertSee('Daftar Percakapan');
    }

    public function test_rules_tab_renders_successfully(): void
    {
        $response = $this->actingAsChatbotUser()->get(route('chatbotwa.dashboard', ['tab' => 'rules']));
        $response->assertStatus(200);
        $response->assertSee('Aturan Balasan Otomatis');
    }

    public function test_checker_tab_renders_successfully(): void
    {
        $response = $this->actingAsChatbotUser()->get(route('chatbotwa.dashboard', ['tab' => 'checker']));
        $response->assertStatus(200);
        $response->assertSee('Cek Nomor WA');
    }

    public function test_groups_tab_renders_successfully(): void
    {
        $response = $this->actingAsChatbotUser()->get(route('chatbotwa.dashboard', ['tab' => 'groups']));
        $response->assertStatus(200);
        $response->assertSee('Daftar Grup WhatsApp');
    }

    public function test_logs_export_downloads_csv(): void
    {
        $response = $this->actingAsChatbotUser()->get(route('chatbotwa.logs.export'));
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_store_rich_auto_reply_with_file(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('formulir.pdf', 100, 'application/pdf');

        $response = $this->actingAsChatbotUser()->post(route('chatbotwa.auto-replies.store'), [
            'keyword' => 'formulir',
            'match_type' => 'contains',
            'reply_type' => 'file',
            'reply_text' => 'Ini formulir pendaftaran PKL',
            'doc_file' => $file,
        ]);

        $response->assertStatus(302);
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('auto_replies', [
            'keyword' => 'formulir',
            'reply_type' => 'file',
        ]);
    }

    public function test_store_rich_auto_reply_with_image(): void
    {
        Storage::fake('public');

        $image = UploadedFile::fake()->image('brosur.png', 400, 400);

        $response = $this->actingAsChatbotUser()->post(route('chatbotwa.auto-replies.store'), [
            'keyword' => 'brosur',
            'match_type' => 'contains',
            'reply_type' => 'image',
            'reply_text' => 'Ini brosur layanan kami',
            'image_file' => $image,
        ]);

        $response->assertStatus(302);
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('auto_replies', [
            'keyword' => 'brosur',
            'reply_type' => 'image',
            'media_name' => 'brosur.png',
        ]);
    }

    public function test_update_auto_reply_without_deleting(): void
    {
        $rule = AutoReply::create([
            'keyword' => 'lama',
            'match_type' => 'exact',
            'reply_type' => 'text',
            'reply_text' => 'Teks jawaban lama',
            'is_active' => true,
        ]);

        $response = $this->actingAsChatbotUser()->put(route('chatbotwa.auto-replies.update', $rule), [
            'keyword' => 'baru',
            'match_type' => 'contains',
            'reply_type' => 'text',
            'reply_text' => 'Teks jawaban baru yang sudah diperbaiki',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('auto_replies', [
            'id' => $rule->id,
            'keyword' => 'baru',
            'match_type' => 'contains',
            'reply_text' => 'Teks jawaban baru yang sudah diperbaiki',
        ]);
    }

    public function test_update_fallback_settings(): void
    {
        $response = $this->actingAsChatbotUser()->post(route('chatbotwa.settings.fallback'), [
            'fallback_enabled' => '1',
            'fallback_text' => 'Pesan fallback kustom dari admin untuk {nama}',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHas('success');
        $this->assertEquals('1', ChatbotSetting::get('fallback_enabled'));
        $this->assertEquals('Pesan fallback kustom dari admin untuk {nama}', ChatbotSetting::get('fallback_text'));

        // Test nonaktifkan
        $responseOff = $this->actingAsChatbotUser()->post(route('chatbotwa.settings.fallback'), [
            'fallback_text' => 'Pesan fallback kustom dari admin untuk {nama}',
        ]);
        $responseOff->assertStatus(302);
        $this->assertEquals('0', ChatbotSetting::get('fallback_enabled'));
    }

    public function test_update_menu_settings(): void
    {
        $response = $this->actingAsChatbotUser()->post(route('chatbotwa.settings.menu'), [
            'menu_header' => "Salam kustom untuk {nama}!\nPilih nomor di bawah:",
            'menu_footer' => 'Hubungi kantor di 0812345678.',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHas('success');
        $this->assertEquals("Salam kustom untuk {nama}!\nPilih nomor di bawah:", ChatbotSetting::get('menu_header'));
        $this->assertEquals('Hubungi kantor di 0812345678.', ChatbotSetting::get('menu_footer'));
    }

    public function test_store_and_destroy_message_template(): void
    {
        $response = $this->actingAsChatbotUser()->post(route('chatbotwa.templates.store'), [
            'title' => 'Pengumuman Libur',
            'content' => 'Halo {nama}, besok layanan libur.',
            'category' => 'Pengumuman',
        ]);

        $response->assertRedirect(route('chatbotwa.dashboard', ['tab' => 'broadcast']));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('message_templates', [
            'title' => 'Pengumuman Libur',
            'category' => 'Pengumuman',
        ]);

        $template = MessageTemplate::first();

        $delResponse = $this->actingAsChatbotUser()->delete(route('chatbotwa.templates.destroy', $template));
        $delResponse->assertRedirect(route('chatbotwa.dashboard', ['tab' => 'broadcast']));
        $this->assertDatabaseMissing('message_templates', ['id' => $template->id]);
    }

    public function test_store_update_and_destroy_contact(): void
    {
        // 1. Simpan Kontak Baru
        $storeResponse = $this->actingAsChatbotUser()->post(route('chatbotwa.contacts.store'), [
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'category' => 'Pelanggan',
        ]);

        $storeResponse->assertRedirect(route('chatbotwa.dashboard', ['tab' => 'contacts']));
        $storeResponse->assertSessionHas('success');
        $this->assertDatabaseHas('contacts', [
            'name' => 'Budi Santoso',
            'phone' => '6281234567890',
            'category' => 'Pelanggan',
        ]);

        $contact = Contact::where('phone', '6281234567890')->first();
        $this->assertNotNull($contact);

        // 2. Update Kontak (Nama & Kategori/Tag)
        $updateResponse = $this->actingAsChatbotUser()->put(route('chatbotwa.contacts.update', $contact), [
            'name' => 'Budi Santoso (VIP)',
            'phone' => '081234567890',
            'category' => 'VIP',
        ]);

        $updateResponse->assertRedirect(route('chatbotwa.dashboard', ['tab' => 'contacts']));
        $updateResponse->assertSessionHas('success');
        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
            'name' => 'Budi Santoso (VIP)',
            'category' => 'VIP',
        ]);

        // 3. Hapus Kontak
        $deleteResponse = $this->actingAsChatbotUser()->delete(route('chatbotwa.contacts.destroy', $contact));
        $deleteResponse->assertRedirect(route('chatbotwa.dashboard', ['tab' => 'contacts']));
        $this->assertDatabaseMissing('contacts', ['id' => $contact->id]);
    }

    public function test_message_logs_sorting_order(): void
    {
        $responseDesc = $this->actingAsChatbotUser()->get(route('chatbotwa.dashboard', ['tab' => 'logs', 'order' => 'desc']));
        $responseDesc->assertStatus(200);

        $responseAsc = $this->actingAsChatbotUser()->get(route('chatbotwa.dashboard', ['tab' => 'logs', 'order' => 'asc']));
        $responseAsc->assertStatus(200);
    }

    public function test_retry_failed_message_and_prune_old_logs(): void
    {
        $failedMsg = WhatsAppMessage::create([
            'chat_id' => '628123456789@s.whatsapp.net',
            'sender_phone' => '628123456789',
            'sender_name' => 'Admin',
            'direction' => 'outbound',
            'body' => 'Pesan gagal uji',
            'status' => 'failed',
        ]);

        $oldMsg = WhatsAppMessage::create([
            'chat_id' => '628987654321@s.whatsapp.net',
            'sender_phone' => '628987654321',
            'sender_name' => 'Admin',
            'direction' => 'outbound',
            'body' => 'Pesan sangat lama',
            'status' => 'sent',
        ]);
        $oldMsg->forceFill(['created_at' => now()->subDays(100)])->save();

        // Retry single message
        $retryRes = $this->actingAsChatbotUser()->post(route('chatbotwa.logs.retry', $failedMsg));
        $retryRes->assertRedirect(route('chatbotwa.dashboard', ['tab' => 'logs']));

        // Prune logs older than 90 days
        $pruneRes = $this->actingAsChatbotUser()->delete(route('chatbotwa.logs.prune'), ['days' => 90]);
        $pruneRes->assertRedirect(route('chatbotwa.dashboard', ['tab' => 'logs']));
        $pruneRes->assertSessionHas('success');

        $this->assertDatabaseMissing('whats_app_messages', ['id' => $oldMsg->id]);
        $this->assertDatabaseHas('whats_app_messages', ['id' => $failedMsg->id]);
    }
}
