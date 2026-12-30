<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class EnsurePemeliharaanAlatAccess
{
    /**
     * Membatasi akses modul Pemeliharaan Alat hanya untuk Jabatan Admin & Manager
     * (termasuk Irma Dyah Saniscara sebagai Manajer Pemeliharaan Alat).
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $level = 'any'): Response
    {
        $user = $request->user();

        if (! $user || ! $user->canAccessPemeliharaanAlat()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Modul Pemeliharaan Alat hanya dapat diakses oleh Admin dan Manajer.',
                ], 403);
            }

            if (Schema::hasTable('lokasis')) {
                $role = $request->session()->get('auth_role');
                $targetRoute = in_array($role, ['manajement', 'supervisor'], true)
                    ? 'admin.dashboard'
                    : 'karyawan.dashboard';

                return redirect()->route($targetRoute)
                    ->with('access_error', 'Modul Pemeliharaan Alat hanya dapat diakses oleh Admin dan Manajer.');
            }

            abort(403, 'Modul Pemeliharaan Alat hanya dapat diakses oleh Admin dan Manajer.');
        }

        if ($level === 'manager' && ! $user->isPemeliharaanManager()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Tindakan ini hanya dapat dilakukan oleh Manajer.',
                ], 403);
            }

            abort(403, 'Akses ditolak. Tindakan ini hanya dapat dilakukan oleh Manajer.');
        }

        return $next($request);
    }
}
