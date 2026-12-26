<?php

use App\Http\Controllers\PemeliharaanAlat\AssetController;
use App\Http\Controllers\PemeliharaanAlat\BranchController;
use App\Http\Controllers\PemeliharaanAlat\DashboardController;
use App\Http\Controllers\PemeliharaanAlat\MaintenanceController;
use App\Http\Controllers\PemeliharaanAlat\NotificationController;
use App\Http\Controllers\PemeliharaanAlat\ReportController;
use App\Http\Controllers\PemeliharaanAlat\UserController;
use Illuminate\Support\Facades\Route;

// Parameter ber-ID numerik
Route::pattern('asset', '[0-9]+');
Route::pattern('branch', '[0-9]+');
Route::pattern('report', '[0-9]+');
Route::pattern('user', '[0-9]+');

/*
|--------------------------------------------------------------------------
| Modul Pelaporan & Pemeliharaan Alat
|--------------------------------------------------------------------------
| Otomatis memiliki prefix URL: /pemeliharaanalat
| Otomatis memiliki prefix Nama: pemeliharaanalat.*
| Otomatis memiliki Middleware: role:karyawan,manajer
*/

Route::get('/', DashboardController::class)->name('dashboard');
Route::get('/dashboard', fn () => redirect()->route('pemeliharaanalat.dashboard'));

// Laporan Kendala (akses semua peran yang login)
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/reports/create', [ReportController::class, 'create'])->name('reports.create');
Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');

// Notifikasi Dalam Web (Lonceng)
Route::get('/notifications/{notificationId}/read', [NotificationController::class, 'read'])->name('notifications.read');
Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
Route::delete('/notifications/{notificationId}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
Route::delete('/notifications', [NotificationController::class, 'destroyAll'])->name('notifications.destroy-all');

// Penanganan Laporan, Lihat Data Cabang/Aset, dan Riwayat Pemeliharaan (Teknisi, Manajer, Super Admin)
Route::middleware('role:manajer,super_admin,teknisi')->group(function (): void {
    Route::put('/reports/{report}', [ReportController::class, 'update'])->name('reports.update');
    Route::get('/reports/{report}/print', [ReportController::class, 'print'])->name('reports.print');

    Route::get('/branches', [BranchController::class, 'index'])->name('branches.index');
    Route::get('/branches/{branch}', [BranchController::class, 'show'])->name('branches.show');

    Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');
    Route::get('/assets/{asset}', [AssetController::class, 'show'])->name('assets.show');

    Route::get('/maintenance', [MaintenanceController::class, 'index'])->name('maintenance.index');
    Route::get('/maintenance/export', [MaintenanceController::class, 'export'])->name('maintenance.export');
});

// Pengelolaan Master Cabang, Aset, Hapus Laporan, dan Pengguna (Khusus Manajer & Super Admin)
Route::middleware('role:manajer,super_admin')->group(function (): void {
    Route::delete('/reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');

    Route::get('/branches/create', [BranchController::class, 'create'])->name('branches.create');
    Route::post('/branches', [BranchController::class, 'store'])->name('branches.store');
    Route::get('/branches/{branch}/edit', [BranchController::class, 'edit'])->name('branches.edit');
    Route::put('/branches/{branch}', [BranchController::class, 'update'])->name('branches.update');
    Route::patch('/branches/{branch}', [BranchController::class, 'update']);
    Route::delete('/branches/{branch}', [BranchController::class, 'destroy'])->name('branches.destroy');

    Route::get('/assets/create', [AssetController::class, 'create'])->name('assets.create');
    Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');
    Route::get('/assets/{asset}/edit', [AssetController::class, 'edit'])->name('assets.edit');
    Route::put('/assets/{asset}', [AssetController::class, 'update'])->name('assets.update');
    Route::patch('/assets/{asset}', [AssetController::class, 'update']);
    Route::delete('/assets/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy');

    Route::resource('users', UserController::class)->except(['show']);
    Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
    Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
});
