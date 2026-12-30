<?php

use App\Http\Controllers\ChatbotWa\WhatsAppWebhookController;
use App\Http\Middleware\EnsureUserRole;
use Illuminate\Console\Scheduling\Schedule;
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

            foreach (['chatbotwa', 'pemeliharaanalat', 'penyewaanreklame'] as $module) {
                Route::middleware(['web', 'role:karyawan,supervisor,manajement,teknisi'])
                    ->prefix($module)
                    ->name($module.'.')
                    ->group(base_path("routes/{$module}.php"));
            }
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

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
    ->withSchedule(function (Schedule $schedule): void {
        $schedule->command('reports:prune-photos --days=90')->daily();
        $schedule->command('notifications:prune --days=90')->daily();
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
