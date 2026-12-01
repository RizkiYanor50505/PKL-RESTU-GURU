<?php

use App\Http\Controllers\ChatbotWa\WhatsAppWebhookController;
use App\Http\Middleware\EnsureUserRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/absensi.php',
        health: '/up',
        then: function (): void {
            // Webhook WhatsApp Gateway publik (tanpa middleware auth web/role)
            Route::post('/api/webhook/whatsapp', [WhatsAppWebhookController::class, 'handle'])
                ->name('api.webhook.whatsapp');

            // Webhook WhatsApp Gateway publik (tanpa middleware auth web/role)
            Route::post('/api/webhook/whatsapp', [WhatsAppWebhookController::class, 'handle'])
                ->name('api.webhook.whatsapp');

            foreach (['chatbotwa', 'pemeliharaanalat', 'penyewaanreklame'] as $module) {
                Route::middleware(['web', 'role:karyawan,manajer'])
                    ->prefix($module)
                    ->name($module.'.')
                    ->group(base_path("routes/{$module}.php"));
            }
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens(except: [
            'chatbotwa/webhook/whatsapp',
            'chatbotwa/api/webhook/whatsapp',
            'api/webhook/whatsapp',
            'chatbotwa/api/*',
        ]);

        $middleware->alias([
            'role' => EnsureUserRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
