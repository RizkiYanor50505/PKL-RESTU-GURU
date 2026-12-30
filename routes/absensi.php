<?php

use App\Http\Controllers\Absensi\AttendanceController;
use App\Http\Controllers\Absensi\LeaveController;
use App\Http\Controllers\Absensi\ProfileController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Modul ABSENSI + Rute Bersama (Auth)
|--------------------------------------------------------------------------
| File ini juga memuat rute bersama untuk semua modul: /, login, dan logout.
| Modul lain (chatbotwa, pemeliharaanalat, penyewaanreklame) didaftarkan di bootstrap/app.php.
*/

Route::get('/', function (Request $request) {
    $role = $request->session()->get('auth_role');

    if ($role && ! Schema::hasTable('lokasis')) {
        return redirect()->route('pemeliharaanalat.dashboard');
    }

    if (in_array($role, ['manajement', 'supervisor', 'manajemen'], true)) {
        return redirect()->route('admin.dashboard');
    }

    if ($role === 'teknisi') {
        return redirect()->route('pemeliharaanalat.dashboard');
    }

    if ($role === 'karyawan') {
        return redirect()->route('karyawan.dashboard');
    }

    return redirect()->route('login');
});

Route::get('/login/{module?}', [AuthController::class, 'showLogin'])
    ->whereIn('module', ['absensi', 'chatbotwa', 'pemeliharaanalat', 'penyewaanreklame'])
    ->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('karyawan')->name('karyawan.')->middleware('role:karyawan')->group(function () {
    Route::get('/dashboard', [AttendanceController::class, 'dashboard'])->name('dashboard');
    Route::get('/scan', [AttendanceController::class, 'scan'])->name('scan');
    Route::post('/scan/verify', [AttendanceController::class, 'verify'])->name('scan.verify');

    Route::get('/izin', [LeaveController::class, 'index'])->name('izin');
    Route::post('/izin', [LeaveController::class, 'store'])->name('izin.store');
    Route::get('/izin/{izin}/bukti', [LeaveController::class, 'proof'])->name('izin.bukti');

    Route::get('/riwayat', [AttendanceController::class, 'history'])->name('riwayat');

    Route::get('/profil', [ProfileController::class, 'show'])->name('profil');
    Route::get('/profil/foto', [ProfileController::class, 'showPhoto'])->name('profil.photo.show');
    Route::post('/profil/foto', [ProfileController::class, 'updatePhoto'])->name('profil.photo');
    Route::delete('/profil/foto', [ProfileController::class, 'deletePhoto'])->name('profil.photo.delete');
    Route::post('/profil/password', [ProfileController::class, 'updatePassword'])->name('profil.password');
});

Route::prefix('admin')->name('admin.')->middleware('role:manajement,supervisor')->group(function () {
    Route::get('/dashboard', [AttendanceController::class, 'adminDashboard'])->name('dashboard');
    Route::get('/scan', [AttendanceController::class, 'scan'])->name('scan');
    Route::post('/scan/verify', [AttendanceController::class, 'verify'])->name('scan.verify');
    Route::get('/riwayat-saya', [AttendanceController::class, 'history'])->name('riwayat');
    Route::get('/rekap', [AttendanceController::class, 'adminRekap'])->name('rekap');
    Route::get('/izin', [AttendanceController::class, 'adminIzin'])->name('izin');
    Route::get('/pengaturan', [AttendanceController::class, 'adminPengaturan'])->name('pengaturan');
    Route::get('/karyawan/{user}', [AttendanceController::class, 'adminEmployeeDetail'])->name('karyawan.show');
    Route::post('/lokasi', [AttendanceController::class, 'updateLokasi'])->name('lokasi.update');
    Route::delete('/lokasi/{lokasi}/riwayat/{index}', [AttendanceController::class, 'deleteLokasiHistory'])->whereNumber('index')->name('lokasi.history.delete');
    Route::post('/lokasi/{lokasi}/rotate-qr', [AttendanceController::class, 'rotateQr'])->name('lokasi.rotate-qr');
    Route::get('/qr-display/{lokasi?}', [AttendanceController::class, 'qrDisplay'])->name('qr.display');
    Route::get('/rekap/export', [AttendanceController::class, 'exportRecap'])->name('rekap.export');
    Route::post('/cuti', [LeaveController::class, 'storeByManagement'])->name('cuti.store');
    Route::post('/izin/{izin}/keputusan', [LeaveController::class, 'decide'])->name('izin.decide');
    Route::get('/izin/{izin}/bukti', [LeaveController::class, 'proof'])->name('izin.bukti');

    Route::get('/profil', [ProfileController::class, 'show'])->name('profil');
    Route::get('/profil/foto', [ProfileController::class, 'showPhoto'])->name('profil.photo.show');
    Route::post('/profil/foto', [ProfileController::class, 'updatePhoto'])->name('profil.photo');
    Route::delete('/profil/foto', [ProfileController::class, 'deletePhoto'])->name('profil.photo.delete');
    Route::post('/profil/password', [ProfileController::class, 'updatePassword'])->name('profil.password');
});
