<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login dengan pilihan modul tujuan.
     */
    public function showLogin(Request $request): View|RedirectResponse
    {
        $role = $request->session()->get('auth_role');
        $targetModule = $request->query('module');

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

            return in_array($role, ['super_admin', 'manajer', 'manajemen'], true)
                ? redirect()->route('admin.dashboard')
                : redirect()->route('karyawan.dashboard');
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
            'role' => ['nullable', 'string', 'in:karyawan,manajer,manajemen,super_admin,admin,teknisi,pegawai'],
            'module' => ['nullable', 'string', 'in:absensi,chatbotwa,pemeliharaanalat,penyewaanreklame'],
        ]);

        $email = strtolower(trim($validated['email']));
        $explicitRole = $validated['role'] ?? null;
        $targetModule = $validated['module'] ?? 'absensi';

        $hasAbsensiTables = Schema::hasTable('lokasis');

        $dbUserQuery = User::query()->whereRaw('LOWER(email) = ?', [$email]);
        if ($hasAbsensiTables) {
            $dbUserQuery->with('lokasi');
        }
        $dbUser = $dbUserQuery->first();

        if ($dbUser !== null) {
            if (! $dbUser->is_active) {
                return back()->withErrors(['email' => 'Akun ini sedang dinonaktifkan oleh Super Admin.'])->withInput();
            }

            $isTechnician = $explicitRole === 'teknisi' || $dbUser->role === 'teknisi';
            $isSuperAdmin = ! $isTechnician && $dbUser->isSuperAdmin();
            $isAdminArea = ! $isTechnician && ($dbUser->isManager() || $explicitRole === 'admin');

            if ($isTechnician) {
                $sessionRole = 'teknisi';
                $roleLabel = 'Teknisi';
                $division = $dbUser->division ?? 'Tim Teknisi';
            } elseif ($isSuperAdmin) {
                $sessionRole = 'super_admin';
                $roleLabel = $explicitRole === 'admin' ? 'Admin' : 'Super Admin';
                $division = $dbUser->division ?? 'Super Admin Pusat';
            } elseif ($isAdminArea) {
                $sessionRole = 'manajer';
                $roleLabel = $explicitRole === 'admin' ? 'Admin' : 'Manajemen Cabang';
                $division = $dbUser->division ?? 'Manajemen Cabang';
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
        } else {
            $isTechnician = $explicitRole === 'teknisi' || str_contains($email, 'teknisi');
            $isSuperAdmin = ! $isTechnician && ($explicitRole === 'super_admin' || str_contains($email, 'superadmin'));
            $isAdminArea = ! $isTechnician && (
                $isSuperAdmin
                || in_array($explicitRole, ['manajer', 'manajemen', 'admin'], true)
                || str_contains($email, 'manajer')
                || str_contains($email, 'manajemen')
                || str_contains($email, 'manager')
                || str_contains($email, 'admin')
                || str_contains($email, 'hrd')
            );

            $fallbackQuery = User::query()->orderBy('id');
            if ($hasAbsensiTables) {
                $fallbackQuery->with('lokasi');
            }
            if ($isSuperAdmin) {
                $fallbackQuery->where('role', 'super_admin');
            } elseif ($isTechnician) {
                $fallbackQuery->where('role', 'teknisi');
            } else {
                $fallbackQuery->where('role', $isAdminArea ? 'manajer' : 'karyawan');
            }
            $fallbackUser = $fallbackQuery->first();

            if ($isTechnician) {
                $sessionRole = 'teknisi';
                $roleLabel = 'Teknisi';
                $defaultName = 'Teknisi Lapangan';
                $defaultEmail = 'teknisi.alat@perusahaan.co.id';
                $defaultNik = 'TEK-2026-001';
                $defaultDivision = 'Tim Teknisi';
            } elseif ($isSuperAdmin) {
                $sessionRole = 'super_admin';
                $roleLabel = $explicitRole === 'admin' ? 'Admin' : 'Super Admin';
                $defaultName = 'Budi Santoso';
                $defaultEmail = 'superadmin@perusahaan.co.id';
                $defaultNik = 'SA-2026-001';
                $defaultDivision = 'Super Admin Pusat';
            } elseif ($isAdminArea) {
                $sessionRole = 'manajer';
                $roleLabel = $explicitRole === 'admin' ? 'Admin' : 'Manajemen Cabang';
                $defaultName = 'Hendra Wijaya';
                $defaultEmail = 'manajemen.banjarmasin@perusahaan.co.id';
                $defaultNik = 'MGR-BJM-001';
                $defaultDivision = 'Manajemen Cabang';
            } else {
                $sessionRole = 'karyawan';
                $roleLabel = $explicitRole === 'pegawai' ? 'Pegawai / Operator' : 'Karyawan';
                $defaultName = 'Ahmad Fauzi';
                $defaultEmail = 'ahmad.fauzi@perusahaan.co.id';
                $defaultNik = 'PKL-2026-081';
                $defaultDivision = 'Divisi IT Development';
            }

            $request->session()->put('auth_role', $sessionRole);
            $request->session()->put('auth_user', [
                'id' => $fallbackUser?->id,
                'name' => $fallbackUser?->name ?? $defaultName,
                'email' => $fallbackUser?->email ?? $defaultEmail,
                'nik' => $fallbackUser?->nik ?? $defaultNik,
                'division' => $fallbackUser?->division ?? $defaultDivision,
                'lokasi_id' => $fallbackUser?->lokasi_id,
                'branch_name' => $isSuperAdmin ? 'Semua Cabang (Pusat)' : (($hasAbsensiTables ? $fallbackUser?->lokasi?->nama_lokasi : $fallbackUser?->branch?->name) ?? 'Cabang Banjarmasin'),
                'role_label' => $roleLabel,
                'profile_photo' => $fallbackUser?->profile_photo,
            ]);
        }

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
