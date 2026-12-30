<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login dengan pilihan modul tujuan.
     */
    public function showLogin(Request $request, ?string $module = null): View|RedirectResponse
    {
        $role = $request->session()->get('auth_role');
        $targetModule = $module ?? $request->query('module');

        $hasAbsensiTables = Schema::hasTable('lokasis');

        if ($role) {
            if ($targetModule === 'chatbotwa') {
                return redirect()->route('chatbotwa.dashboard');
            }
            if ($targetModule === 'pemeliharaanalat' || ! $hasAbsensiTables) {
                return redirect()->route('pemeliharaanalat.dashboard');
            }
            if ($targetModule === 'penyewaanreklame') {
                return redirect()->route('penyewaanreklame.dashboard');
            }

            if ($role === 'teknisi') {
                return redirect()->route('pemeliharaanalat.dashboard');
            }

            return in_array($role, ['manajement', 'supervisor', 'manajemen'], true)
                ? redirect()->route('admin.dashboard')
                : redirect()->route('karyawan.dashboard');
        }

        if (! $targetModule) {
            return view('portal');
        }

        $defaultModule = $hasAbsensiTables ? 'absensi' : 'pemeliharaanalat';
        $validModule = in_array($targetModule, ['absensi', 'chatbotwa', 'pemeliharaanalat', 'penyewaanreklame'], true)
            ? $targetModule
            : $defaultModule;

        return view('login', [
            'selectedModule' => $validModule,
        ]);
    }

    /**
     * Autentikasi user dan alihkan langsung ke modul yang dipilih.
     */
    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
            'role' => ['nullable', 'string', 'in:karyawan,supervisor,manajemen,manajement,admin,teknisi,pegawai'],
            'module' => ['nullable', 'string', 'in:absensi,chatbotwa,pemeliharaanalat,penyewaanreklame'],
        ]);

        $email = strtolower(trim($validated['email']));
        $explicitRole = $validated['role'] ?? null;
        $targetModule = $validated['module'] ?? 'absensi';

        if ($targetModule === 'chatbotwa') {
            $botEmail = strtolower(trim((string) config('services.chatbotwa.email', '')));
            $botPassword = (string) config('services.chatbotwa.password', '');

            if ($botEmail !== '' && $botPassword !== '' && hash_equals($botEmail, $email) && hash_equals($botPassword, $validated['password'])) {
                $request->session()->put('auth_role', 'supervisor');
                $request->session()->put('auth_user', [
                    'id' => 0,
                    'name' => (string) config('services.chatbotwa.name', 'Admin Chatbot WA'),
                    'email' => $botEmail,
                    'nik' => 'BOT-WA',
                    'division' => 'Chatbot WA',
                    'lokasi_id' => null,
                    'branch_name' => 'Pusat',
                    'role_label' => 'Admin Chatbot WA',
                    'profile_photo' => null,
                ]);
                $request->session()->regenerate();

                return redirect()->route('chatbotwa.dashboard');
            }
        }

        $hasAbsensiTables = Schema::hasTable('lokasis');

        $dbUserQuery = User::query()->whereRaw('LOWER(email) = ?', [$email]);
        if ($hasAbsensiTables) {
            $dbUserQuery->with('lokasi');
        }
        $dbUser = $dbUserQuery->first();

        if ($dbUser === null || ! Hash::check($validated['password'], (string) $dbUser->password)) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi salah.'])
                ->withInput($request->except('password'));
        }

        if (! $dbUser->is_active) {
            return back()->withErrors(['email' => 'Akun ini sedang dinonaktifkan oleh Management.'])->withInput($request->except('password'));
        }

        if ($targetModule !== 'absensi' && $dbUser->isAbsensiOnly()) {
            return back()
                ->withErrors(['email' => 'Akun dengan jabatan '.($dbUser->jabatan ?: $dbUser->division).' hanya dapat mengakses layanan Absensi.'])
                ->withInput($request->except('password'));
        }

        $isTechnician = $explicitRole === 'teknisi' || $dbUser->role === 'teknisi';
        $isSuperAdmin = ! $isTechnician && $dbUser->isSuperAdmin();
        $isAdminArea = ! $isTechnician && ($dbUser->isManager() || $explicitRole === 'admin');

        if ($isTechnician) {
            $sessionRole = 'teknisi';
            $roleLabel = 'Teknisi';
            $division = $dbUser->division ?? 'Tim Teknisi';
        } elseif ($isSuperAdmin) {
            $sessionRole = 'manajement';
            $roleLabel = $explicitRole === 'admin' ? 'Admin' : 'Management';
            $division = $dbUser->division ?? 'Management';
        } elseif ($isAdminArea) {
            $sessionRole = 'supervisor';
            $roleLabel = $explicitRole === 'admin' ? 'Admin' : 'Supervisor';
            $division = $dbUser->division ?? 'Supervisor Cabang';
        } else {
            $sessionRole = 'karyawan';
            $roleLabel = $explicitRole === 'pegawai' ? 'Pegawai / Operator' : 'Karyawan';
            $division = $dbUser->division ?? 'Operasional';
        }

        $request->session()->put('auth_role', $sessionRole);
        $request->session()->put('auth_user', [
            'id' => $dbUser->id,
            'name' => $dbUser->name,
            'email' => $dbUser->email,
            'nik' => $dbUser->nik ?: 'USR-'.$dbUser->id,
            'division' => $division,
            'lokasi_id' => $dbUser->lokasi_id,
            'branch_name' => $isSuperAdmin ? 'Semua Cabang (Pusat)' : (($hasAbsensiTables ? $dbUser->lokasi?->nama_lokasi : $dbUser->branch?->name) ?? 'Cabang Belum Ditentukan'),
            'role_label' => $roleLabel,
            'profile_photo' => $dbUser->profile_photo,
        ]);
        $request->session()->regenerate();

        if ($targetModule === 'chatbotwa') {
            return redirect()->route('chatbotwa.dashboard');
        }

        if ($targetModule === 'pemeliharaanalat' || ! $hasAbsensiTables) {
            return redirect()->route('pemeliharaanalat.dashboard');
        }

        if ($targetModule === 'penyewaanreklame') {
            return redirect()->route('penyewaanreklame.dashboard');
        }

        if ($isTechnician) {
            return redirect()->route('pemeliharaanalat.dashboard');
        }

        return $isAdminArea
            ? redirect()->route('admin.dashboard')
            : redirect()->route('karyawan.dashboard');
    }

    /**
     * Akhiri sesi dan kembali ke halaman login.
     */
    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['auth_role', 'auth_user']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
