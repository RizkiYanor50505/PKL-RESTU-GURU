<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Handle an incoming request and enforce strict role separation.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $currentRole = $this->normalizeRole($request->session()->get('auth_role'));
        $nik = $request->session()->get('auth_user.nik');

        if ($currentRole === null || ! is_string($nik) || $nik === '') {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesi login telah berakhir. Silakan masuk kembali.',
                ], 401);
            }

            return redirect()->route('login');
        }

        $allowedRoles = array_filter(array_map(
            fn (string $role) => $this->normalizeRole($role),
            $roles
        ));

        if (! in_array($currentRole, $allowedRoles, true)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Peran Anda tidak memiliki izin untuk aksi ini.',
                ], 403);
            }

            $targetRoute = in_array($currentRole, ['super_admin', 'manajer'], true)
                ? 'admin.dashboard'
                : 'karyawan.dashboard';

            return redirect()->route($targetRoute)->with('access_error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
        }

        $sessionUserId = $request->session()->get('auth_user.id');
        $email = $request->session()->get('auth_user.email');
        $needsSync = ! auth()->check()
            || ($email && strtolower((string) auth()->user()?->email) !== strtolower((string) $email));

        if ($needsSync) {
            $user = null;

            if (is_numeric($sessionUserId)) {
                $user = User::find((int) $sessionUserId);
            }

            if (! $user && is_string($email) && $email !== '') {
                $user = User::whereRaw('LOWER(email) = ?', [strtolower($email)])->first();
            }

            if (! $user && $currentRole) {
                $roleFallbacks = match ($currentRole) {
                    'super_admin' => ['super_admin', 'manajer', 'admin'],
                    'manajer' => ['manajer', 'super_admin', 'admin'],
                    'teknisi' => ['teknisi'],
                    default => [$currentRole],
                };
                $user = User::whereIn('role', $roleFallbacks)->first() ?? User::first();
            }

            if ($user) {
                auth()->setUser($user);
                $request->setUserResolver(fn () => $user);
            }
        }

        return $next($request);
    }

    private function normalizeRole(mixed $role): ?string
    {
        if (! is_string($role) || $role === '') {
            return null;
        }

        return match ($role) {
            'manajemen' => 'manajer',
            'superadmin' => 'super_admin',
            default => $role,
        };
    }
}
