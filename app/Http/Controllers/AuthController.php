<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        if ($role) {
            if ($targetModule === 'chatbotwa') {
                return redirect()->route('chatbotwa.dashboard');
            }
            if ($targetModule === 'pemeliharaanalat') {
                return redirect()->route('pemeliharaanalat.dashboard');
            }
            if ($targetModule === 'penyewaanreklame') {
                return redirect()->route('penyewaanreklame.dashboard');
            }

            return in_array($role, ['super_admin', 'manajer', 'manajemen'], true)
                ? redirect()->route('admin.dashboard')
                : redirect()->route('karyawan.dashboard');
        }

        $validModule = in_array($targetModule, ['absensi', 'chatbotwa', 'pemeliharaanalat', 'penyewaanreklame'], true)
            ? $targetModule
            : 'absensi';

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
            'role' => ['nullable', 'string', 'in:karyawan,manajer,manajemen,super_admin'],
            'module' => ['nullable', 'string', 'in:absensi,chatbotwa,pemeliharaanalat,penyewaanreklame'],
        ]);

        $email = strtolower(trim($validated['email']));
        $explicitRole = $validated['role'] ?? null;
        $targetModule = $validated['module'] ?? 'absensi';

        $dbUser = User::query()
            ->with('lokasi')
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();

        if ($dbUser !== null) {
            if (! $dbUser->is_active) {
                return back()->withErrors(['email' => 'Akun ini sedang dinonaktifkan oleh Super Admin.'])->withInput();
            }

            $isSuperAdmin = $dbUser->isSuperAdmin();
            $isAdminArea = $dbUser->isManager();
            $sessionRole = $isSuperAdmin ? 'super_admin' : ($isAdminArea ? 'manajer' : 'karyawan');
            $roleLabel = $isSuperAdmin ? 'Super Admin' : ($isAdminArea ? 'Manajemen Cabang' : 'Karyawan');

            $request->session()->put('auth_role', $sessionRole);
            $request->session()->put('auth_user', [
                'id' => $dbUser->id,
                'name' => $dbUser->name,
                'email' => $dbUser->email,
                'nik' => $dbUser->nik,
                'division' => $dbUser->division ?? ($isSuperAdmin ? 'Super Admin Pusat' : ($isAdminArea ? 'Manajemen Cabang' : 'Operasional')),
                'lokasi_id' => $dbUser->lokasi_id,
                'branch_name' => $isSuperAdmin ? 'Semua Cabang (Pusat)' : ($dbUser->lokasi?->nama_lokasi ?? 'Cabang Belum Ditentukan'),
                'role_label' => $roleLabel,
            ]);
        } else {
            $isSuperAdmin = $explicitRole === 'super_admin' || str_contains($email, 'superadmin');
            $isAdminArea = $isSuperAdmin
                || in_array($explicitRole, ['manajer', 'manajemen'], true)
                || str_contains($email, 'manajer')
                || str_contains($email, 'manajemen')
                || str_contains($email, 'manager')
                || str_contains($email, 'admin')
                || str_contains($email, 'hrd');

            $fallbackQuery = User::query()->with('lokasi')->orderBy('id');
            if ($isSuperAdmin) {
                $fallbackQuery->where('role', 'super_admin');
            } else {
                $fallbackQuery->where('role', $isAdminArea ? 'manajer' : 'karyawan');
            }
            $fallbackUser = $fallbackQuery->first();

            $sessionRole = $isSuperAdmin ? 'super_admin' : ($isAdminArea ? 'manajer' : 'karyawan');
            $request->session()->put('auth_role', $sessionRole);
            $request->session()->put('auth_user', [
                'id' => $fallbackUser?->id,
                'name' => $fallbackUser?->name ?? ($isSuperAdmin ? 'Budi Santoso' : ($isAdminArea ? 'Hendra Wijaya' : 'Ahmad Fauzi')),
                'email' => $fallbackUser?->email ?? ($isSuperAdmin ? 'superadmin@perusahaan.co.id' : ($isAdminArea ? 'manajemen.banjarmasin@perusahaan.co.id' : 'ahmad.fauzi@perusahaan.co.id')),
                'nik' => $fallbackUser?->nik ?? ($isSuperAdmin ? 'SA-2026-001' : ($isAdminArea ? 'MGR-BJM-001' : 'PKL-2026-081')),
                'division' => $fallbackUser?->division ?? ($isSuperAdmin ? 'Super Admin Pusat' : ($isAdminArea ? 'Manajemen Cabang' : 'Divisi IT Development')),
                'lokasi_id' => $fallbackUser?->lokasi_id,
                'branch_name' => $isSuperAdmin ? 'Semua Cabang (Pusat)' : ($fallbackUser?->lokasi?->nama_lokasi ?? 'Cabang Banjarmasin'),
                'role_label' => $isSuperAdmin ? 'Super Admin' : ($isAdminArea ? 'Manajemen Cabang' : 'Karyawan'),
            ]);
        }

        if ($targetModule === 'chatbotwa') {
            return redirect()->route('chatbotwa.dashboard');
        }

        if ($targetModule === 'pemeliharaanalat') {
            return redirect()->route('pemeliharaanalat.dashboard');
        }

        if ($targetModule === 'penyewaanreklame') {
            return redirect()->route('penyewaanreklame.dashboard');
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
