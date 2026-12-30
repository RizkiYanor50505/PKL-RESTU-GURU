<?php

namespace App\Providers;

use App\Models\PengajuanIzin;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (file_exists(app_path('Support/helpers.php'))) {
            require_once app_path('Support/helpers.php');
        }
        if (file_exists(app_path('helpers.php'))) {
            require_once app_path('helpers.php');
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['absensi.layouts.app', 'absensi.layouts.bottom-nav'], function ($view): void {
            $request = request();

            if ($request->attributes->has('_pending_leave_count')) {
                $view->with('pendingLeaveCount', (int) $request->attributes->get('_pending_leave_count'));

                return;
            }

            $role = session('auth_role');
            $pendingCount = 0;

            if (in_array($role, ['manajement', 'supervisor'], true)) {
                $query = PengajuanIzin::query()->where('status_izin', PengajuanIzin::STATUS_PENDING);
                $lokasiId = session('auth_user.lokasi_id');

                if ($role === 'supervisor' && is_numeric($lokasiId)) {
                    $query->whereHas('user', fn ($q) => $q->where('lokasi_id', (int) $lokasiId));
                }

                $pendingCount = $query->count();
            }

            $request->attributes->set('_pending_leave_count', $pendingCount);
            $view->with('pendingLeaveCount', $pendingCount);
        });
    }
}
