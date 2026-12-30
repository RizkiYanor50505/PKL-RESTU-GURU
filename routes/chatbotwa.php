<?php

use App\Http\Controllers\ChatbotWa\Api\WhatsAppApiController;
use App\Http\Controllers\ChatbotWa\DashboardController;
use App\Http\Controllers\ChatbotWa\WhatsAppWebhookController;
use App\Http\Middleware\EnsureUserRole;
use App\Http\Middleware\VerifyChatbotApiKey;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Modul Chatbot WA
|--------------------------------------------------------------------------
| Prefix URL /chatbotwa, nama route chatbotwa.*, middleware role:karyawan,supervisor.
| Semua rute modul ini ditulis di file ini saja.
*/

// Web Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Live Chat Polling API
Route::get('/chat/messages', [DashboardController::class, 'apiChatMessages'])->name('chat.messages');

// Outbound Messaging
Route::post('/send/manual', [DashboardController::class, 'sendManual'])->name('send.manual');
Route::post('/send/media', [DashboardController::class, 'sendMedia'])->name('send.media');
Route::post('/send/poll', [DashboardController::class, 'sendPoll'])->name('send.poll');
Route::post('/send/broadcast', [DashboardController::class, 'sendBroadcast'])->name('send.broadcast');
Route::post('/send/act', [DashboardController::class, 'actOnMessage'])->name('send.act');
Route::post('/send/presence', [DashboardController::class, 'updatePresence'])->name('send.presence');

// Verification Tool
Route::post('/tools/check-user', [DashboardController::class, 'checkUser'])->name('tools.check_user');

// Auto Reply Rules & Bot Settings
Route::post('/auto-replies', [DashboardController::class, 'storeAutoReply'])->name('auto-replies.store');
Route::put('/auto-replies/{autoReply}', [DashboardController::class, 'updateAutoReply'])->name('auto-replies.update');
Route::post('/auto-replies/{autoReply}/toggle', [DashboardController::class, 'toggleAutoReply'])->name('auto-replies.toggle');
Route::delete('/auto-replies/{autoReply}', [DashboardController::class, 'destroyAutoReply'])->name('auto-replies.destroy');
Route::post('/settings/fallback', [DashboardController::class, 'updateFallbackSettings'])->name('settings.fallback');
Route::post('/settings/menu', [DashboardController::class, 'updateMenuSettings'])->name('settings.menu');
Route::post('/settings/api-key/regenerate', [DashboardController::class, 'regenerateApiKey'])->name('settings.api_key.regenerate');
Route::post('/settings/api-key/toggle', [DashboardController::class, 'toggleApiGateway'])->name('settings.api_key.toggle');

// Contacts
Route::post('/contacts', [DashboardController::class, 'storeContact'])->name('contacts.store');
Route::put('/contacts/{contact}', [DashboardController::class, 'updateContact'])->name('contacts.update');
Route::delete('/contacts/{contact}', [DashboardController::class, 'destroyContact'])->name('contacts.destroy');

// Message Templates
Route::post('/templates', [DashboardController::class, 'storeTemplate'])->name('templates.store');
Route::delete('/templates/{template}', [DashboardController::class, 'destroyTemplate'])->name('templates.destroy');

// Export Laporan CSV & Pemeliharaan Log
Route::get('/logs/export', [DashboardController::class, 'exportLogs'])->name('logs.export');
Route::post('/logs/{whatsAppMessage}/retry', [DashboardController::class, 'retryMessage'])->name('logs.retry');
Route::post('/logs/retry-all-failed', [DashboardController::class, 'retryAllFailed'])->name('logs.retry_all');
Route::delete('/logs/prune', [DashboardController::class, 'pruneLogs'])->name('logs.prune');

// Internal API Tester (Session-Authenticated)
Route::post('/settings/api-test', [DashboardController::class, 'testApiSendMessage'])->name('settings.api_test');

// WhatsApp Device Pairing & Management
Route::get('/device/status', [DashboardController::class, 'apiDeviceStatus'])->name('device.status');
Route::get('/device/qr', [DashboardController::class, 'apiDeviceLoginQr'])->name('device.qr');
Route::post('/device/pair-code', [DashboardController::class, 'apiDevicePairCode'])->name('device.pair_code');
Route::post('/device/add', [DashboardController::class, 'apiDeviceAdd'])->name('device.add');
Route::post('/device/select', [DashboardController::class, 'apiDeviceSelect'])->name('device.select');
Route::post('/device/remove', [DashboardController::class, 'apiDeviceRemove'])->name('device.remove');
Route::post('/device/reconnect', [DashboardController::class, 'apiDeviceReconnect'])->name('device.reconnect');
Route::post('/device/logout', [DashboardController::class, 'deviceLogout'])->name('device.logout');

// Webhook Masuk dari GOWA (bisa dipanggil via POST /chatbotwa/webhook/whatsapp)
Route::post('/webhook/whatsapp', [WhatsAppWebhookController::class, 'handle'])
    ->withoutMiddleware([EnsureUserRole::class, ValidateCsrfToken::class])
    ->name('webhook');

// Alias untuk kompatibilitas konfigurasi bawaan GOWA (/api/webhook/whatsapp)
Route::post('/api/webhook/whatsapp', [WhatsAppWebhookController::class, 'handle'])
    ->withoutMiddleware([EnsureUserRole::class, ValidateCsrfToken::class]);

// =========================================================================
// RESTful Developer API (Terbuka untuk integrasi modul lain / aplikasi luar)
// Dilindungi API Key Autentikasi
// =========================================================================
Route::prefix('api/v1')
    ->name('api.')
    ->withoutMiddleware([EnsureUserRole::class, ValidateCsrfToken::class])
    ->middleware([VerifyChatbotApiKey::class])
    ->group(function () {
        Route::post('/send-message', [WhatsAppApiController::class, 'sendMessage'])
            ->middleware('throttle:60,1')
            ->name('send_message');
        Route::get('/status', [WhatsAppApiController::class, 'status'])
            ->middleware('throttle:60,1')
            ->name('status');
    });
