<?php

use App\Http\Controllers\PemeliharaanAlat\AssetController;
use App\Http\Controllers\PemeliharaanAlat\BranchController;
use App\Http\Controllers\PemeliharaanAlat\DashboardController;
use App\Http\Controllers\PemeliharaanAlat\MaintenanceController;
use App\Http\Controllers\PemeliharaanAlat\NotificationController;
use App\Http\Controllers\PemeliharaanAlat\ReportController;
use App\Http\Middleware\EnsurePemeliharaanAlatAccess;
use Illuminate\Support\Facades\Route;

// Parameter ber-ID numerik
Route::pattern('asset', '[0-9]+');
Route::pattern('branch', '[0-9]+');
Route::pattern('report', '[0-9]+');

// Sajikan CSS langsung dari repo Laravel agar selalu sinkron setelah git pull
// meskipun folder public_html hosting terpisah dari folder public/ repo.
Route::get('/rgp.css', function () {
    $path = base_path('public/css/rgp.css');
    abort_unless(is_file($path), 404);

    return response((string) file_get_contents($path), 200, [
        'Content-Type' => 'text/css; charset=UTF-8',
    ]);
})->name('style');

/*
|--------------------------------------------------------------------------
| Modul Pelaporan & Pemeliharaan Alat
|--------------------------------------------------------------------------
| Otomatis memiliki prefix URL: /pemeliharaanalat
| Otomatis memiliki prefix Nama: pemeliharaanalat.*
| Akses dibatasi khusus Jabatan Admin & Manager (serta Irma Dyah Saniscara):
|  - Admin   : lihat data, buat/lihat laporan, & tambah alat saja (tanpa edit/hapus)
|  - Manajer : akses penuh (semua cabang, edit/hapus alat & cabang, tangani/hapus laporan, ekspor CSV)
*/

Route::middleware(EnsurePemeliharaanAlatAccess::class.':any')->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/dashboard', fn () => redirect()->route('pemeliharaanalat.dashboard'));

    // Laporan Kendala (Admin & Manajer dapat membuat & melihat laporan)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/create', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
    Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');

    // Notifikasi Dalam Web (Lonceng)
    Route::get('/notifications/{notificationId}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::delete('/notifications/{notificationId}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::delete('/notifications', [NotificationController::class, 'destroyAll'])->name('notifications.destroy-all');

    // Lihat Data Cabang, Lihat & Tambah Alat, dan Lihat Riwayat Pemeliharaan (Admin & Manajer)
    Route::get('/branches', [BranchController::class, 'index'])->name('branches.index');
    Route::get('/branches/{branch}', [BranchController::class, 'show'])->name('branches.show');

    Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');
    Route::get('/assets/next-code', [AssetController::class, 'nextCode'])->name('assets.next-code');
    Route::get('/assets/create', [AssetController::class, 'create'])->name('assets.create');
    Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');
    Route::get('/assets/{asset}', [AssetController::class, 'show'])->name('assets.show');

    Route::get('/maintenance', [MaintenanceController::class, 'index'])->name('maintenance.index');

    // Akses Penuh Khusus Manajer Pemeliharaan (Hairil Anwar & Irma Dyah Saniscara)
    Route::middleware(EnsurePemeliharaanAlatAccess::class.':manager')->group(function (): void {
        Route::put('/reports/{report}', [ReportController::class, 'update'])->name('reports.update');
        Route::get('/reports/{report}/print', [ReportController::class, 'print'])->name('reports.print');
        Route::delete('/reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');

        Route::get('/maintenance/export', [MaintenanceController::class, 'export'])->name('maintenance.export');

        Route::get('/branches/create', [BranchController::class, 'create'])->name('branches.create');
        Route::post('/branches', [BranchController::class, 'store'])->name('branches.store');
        Route::get('/branches/{branch}/edit', [BranchController::class, 'edit'])->name('branches.edit');
        Route::put('/branches/{branch}', [BranchController::class, 'update'])->name('branches.update');
        Route::patch('/branches/{branch}', [BranchController::class, 'update']);
        Route::delete('/branches/{branch}', [BranchController::class, 'destroy'])->name('branches.destroy');

        Route::get('/assets/{asset}/edit', [AssetController::class, 'edit'])->name('assets.edit');
        Route::put('/assets/{asset}', [AssetController::class, 'update'])->name('assets.update');
        Route::patch('/assets/{asset}', [AssetController::class, 'update']);
        Route::delete('/assets/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy');
    });
});
