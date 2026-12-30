<?php

namespace App\Http\Controllers\PenyewaanReklame;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ReklameAuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if (Auth::check() && is_string($request->session()->get('auth_role'))) {
            return redirect()->route('penyewaanreklame.dashboard');
        }

        $demoAccounts = [];
        if (app()->environment('local')) {
            $demoAccounts = User::query()
                ->where('email', 'like', '%.reklame@restuguru.co.id')
                ->orderByRaw("CASE role WHEN 'supervisor' THEN 1 WHEN 'admin' THEN 2 WHEN 'manajer' THEN 3 WHEN 'owner' THEN 4 ELSE 5 END")
                ->orderBy('email')
                ->get(['name', 'email', 'role'])
                ->all();
        }

        return view('penyewaanreklame.login', compact('demoAccounts'));
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::query()->whereRaw('LOWER(email) = ?', [$email])->first();

        if (! $user || ! Hash::check($validated['password'], (string) $user->password)) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])
                ->withInput($request->only('email'));
        }

        if (! $user->is_active) {
            return back()
                ->withErrors(['email' => 'Akun ini sedang dinonaktifkan.'])
                ->withInput($request->only('email'));
        }

        $role = strtolower((string) $user->role);
        $portalRole = in_array($role, ['manajer', 'owner', 'super_admin'], true) ? 'manajer' : 'karyawan';

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('auth_role', $portalRole);
        $request->session()->put('reklame_login', true);
        $request->session()->put('auth_user', [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'nik' => $user->nik ?: 'USR-'.$user->id,
            'division' => $user->division ?? 'Divisi Advertising',
            'role_label' => ucfirst(str_replace('_', ' ', $role)),
        ]);

        return redirect()->route('penyewaanreklame.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->forget(['auth_role', 'auth_user', 'reklame_login']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('penyewaanreklame.login');
    }
}
