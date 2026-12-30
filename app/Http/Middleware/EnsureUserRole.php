<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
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
        $sessionEmail = $request->session()->get('auth_user.email');
        $hasIdentity = (is_string($nik) && $nik !== '') || (is_string($sessionEmail) && $sessionEmail !== '');

        if ($currentRole === null || ! $hasIdentity) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesi login telah berakhir. Silakan masuk kembali.',
                ], 401);
            }

            $request->session()->forget(['auth_role', 'auth_user']);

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

            $targetRoute = ! Schema::hasTable('lokasis')
                ? 'pemeliharaanalat.dashboard'
                : match ($currentRole) {
                    'manajement', 'supervisor' => 'admin.dashboard',
                    'teknisi' => 'pemeliharaanalat.dashboard',
                    default => 'karyawan.dashboard',
                };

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
                    'manajement' => ['manajement', 'supervisor', 'admin'],
                    'supervisor' => ['supervisor', 'manajement', 'admin'],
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

        $isOtherModule = $request->is(
            'chatbotwa',
            'chatbotwa/*',
            'penyewaanreklame',
            'penyewaanreklame/*',
            'pemeliharaanalat',
            'pemeliharaanalat/*'
        );

        if ($isOtherModule) {
            $activeUser = $request->user();
            $isRestricted = $activeUser instanceof User
                ? $activeUser->isAbsensiOnly()
                : in_array(strtolower(trim((string) $request->session()->get('auth_user.division'))), ['operator', 'desainer', 'driver'], true);

            if ($isRestricted) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Akses ditolak. Jabatan Anda hanya dapat mengakses layanan Absensi.',
                    ], 403);
                }

                return redirect()
                    ->route('karyawan.dashboard')
                    ->with('access_error', 'Jabatan Anda hanya dapat mengakses layanan Absensi.');
            }
        }

        $response = $next($request);

        if (! $response->headers->has('Content-Disposition')) {
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', 'Sat, 01 Jan 1990 00:00:00 GMT');
        }

        return $response;
    }

    private function normalizeRole(mixed $role): ?string
    {
        if (! is_string($role) || $role === '') {
            return null;
        }

        return match ($role) {
            'manajemen', 'manajer' => 'supervisor',
            'superadmin', 'super_admin' => 'manajement',
            default => $role,
        };
    }
}
