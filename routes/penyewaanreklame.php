<?php

use App\Http\Controllers\PenyewaanReklame\DashboardController;
use App\Http\Controllers\PenyewaanReklame\KlienController;
use App\Http\Controllers\PenyewaanReklame\KontrakSewaController;
use App\Http\Controllers\PenyewaanReklame\LaporanController;
use App\Http\Controllers\PenyewaanReklame\PembayaranController;
use App\Http\Controllers\PenyewaanReklame\ReklameAuthController;
use App\Http\Controllers\PenyewaanReklame\RevisualController;
use App\Http\Controllers\PenyewaanReklame\TitikReklameController;
use App\Http\Middleware\EnsureReklamePermission;
use App\Http\Middleware\EnsureUserRole;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Modul Penyewaan Reklame
|--------------------------------------------------------------------------
| Prefix URL /penyewaanreklame, nama route penyewaanreklame.*, middleware role:karyawan,manajer.
| Semua rute modul ini ditulis di file ini saja.
*/

// Login khusus modul Penyewaan Reklame (mendukung verifikasi DB & role Supervisor/Admin/Manajer/Owner)
Route::get('/login', [ReklameAuthController::class, 'showLogin'])
    ->name('login')
    ->withoutMiddleware([EnsureUserRole::class]);

Route::post('/login', [ReklameAuthController::class, 'login'])
    ->name('login.submit')
    ->withoutMiddleware([EnsureUserRole::class]);

Route::post('/logout', [ReklameAuthController::class, 'logout'])
    ->name('logout')
    ->withoutMiddleware([EnsureUserRole::class]);

// Rute Public View (Tanpa Login - dibagikan ke calon klien)
Route::get('/katalog', [TitikReklameController::class, 'katalog'])
    ->name('katalog')
    ->withoutMiddleware([EnsureUserRole::class]);

Route::get('/katalog/{titikReklame}', [TitikReklameController::class, 'katalogShow'])
    ->name('katalog.show')
    ->withoutMiddleware([EnsureUserRole::class]);

// Dashboard (semua role modul: Supervisor, Super Admin, Admin, Manajer, Owner)
Route::middleware([EnsureReklamePermission::class.':view'])->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
});

// Laporan & Ekspor (Supervisor, Super Admin, Owner)
Route::middleware([EnsureReklamePermission::class.':view_laporan'])->group(function (): void {
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export-csv', [LaporanController::class, 'exportCsv'])->name('laporan.export-csv');
    Route::get('/laporan/export-excel', [LaporanController::class, 'exportExcel'])->name('laporan.export-excel');
    Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export-pdf');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
});

// Rute Kelola Penuh (Supervisor, Super Admin — dan Karyawan sesuai KARYAWAN_MODE)
// Catatan: route 'titik-reklame/create' didaftarkan sebelum 'titik-reklame/{titikReklame}'.
Route::middleware([EnsureReklamePermission::class.':manage'])->group(function (): void {
    Route::get('/titik-reklame-import', [TitikReklameController::class, 'importForm'])->name('titik-reklame.import');
    Route::post('/titik-reklame-import', [TitikReklameController::class, 'importStore'])->name('titik-reklame.import.store');
    Route::get('/titik-reklame-template', [TitikReklameController::class, 'downloadTemplate'])->name('titik-reklame.template');
    Route::get('/titik-reklame-backup', [TitikReklameController::class, 'backupCsv'])->name('titik-reklame.backup');
    Route::patch('/titik-reklame/{id}/restore', [TitikReklameController::class, 'restore'])->whereNumber('id')->name('titik-reklame.restore');
    Route::delete('/titik-reklame/{id}/force-delete', [TitikReklameController::class, 'forceDelete'])->whereNumber('id')->name('titik-reklame.force-delete');
    Route::post('/titik-reklame/{titikReklame}/klien-minat', [TitikReklameController::class, 'simpanMinat'])->whereNumber('titikReklame')->name('titik-reklame.klien-minat');
    Route::resource('titik-reklame', TitikReklameController::class)->except(['index', 'show']);

    Route::resource('klien', KlienController::class);

    Route::resource('kontrak', KontrakSewaController::class)->except(['edit', 'update']);
    Route::patch('kontrak/{kontrak}/dokumen', [KontrakSewaController::class, 'updateDokumen'])->name('kontrak.dokumen');
    Route::patch('kontrak/{kontrak}/acc', [KontrakSewaController::class, 'tandaiAcc'])->name('kontrak.acc');
    Route::patch('kontrak/{kontrak}/pasang', [KontrakSewaController::class, 'aktivasiPemasangan'])->name('kontrak.pasang');
    Route::patch('kontrak/{kontrak}/perpanjangan', [KontrakSewaController::class, 'updatePerpanjangan'])->name('kontrak.perpanjangan');
    Route::patch('kontrak/{kontrak}/perlu-dicopot', [KontrakSewaController::class, 'tandaiPerluDicopot'])->name('kontrak.perlu-dicopot');
    Route::patch('kontrak/{kontrak}/turunkan-materi', [KontrakSewaController::class, 'konfirmasiTurunMateri'])->name('kontrak.turunkan-materi');
    Route::patch('kontrak/{kontrak}/batal', [KontrakSewaController::class, 'batalkan'])->name('kontrak.batal');

    Route::post('kontrak/{kontrak}/revisual', [RevisualController::class, 'store'])->name('revisual.store');
    Route::delete('revisual/{revisual}', [RevisualController::class, 'destroy'])->name('revisual.destroy');

    Route::post('kontrak/{kontrak}/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::delete('pembayaran/{pembayaran}', [PembayaranController::class, 'destroy'])->name('pembayaran.destroy');
});

// Daftar & Detail Titik Reklame (Supervisor, Super Admin, Admin, Manajer — Admin & Manajer lihat saja)
Route::middleware([EnsureReklamePermission::class.':view_titik'])->group(function (): void {
    Route::get('/titik-reklame', [TitikReklameController::class, 'index'])->name('titik-reklame.index');
    Route::get('/titik-reklame/{titikReklame}', [TitikReklameController::class, 'show'])
        ->whereNumber('titikReklame')
        ->name('titik-reklame.show');
});
