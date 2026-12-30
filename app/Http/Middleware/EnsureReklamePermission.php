<?php

namespace App\Http\Middleware;

use App\Support\PenyewaanReklame\ReklameAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureReklamePermission
{
    /**
     * Batasi akses modul Penyewaan Reklame berdasarkan mode ('view' atau 'manage').
     */
    public function handle(Request $request, Closure $next, string $ability = 'view'): Response
    {
        $allowed = match ($ability) {
            'manage' => ReklameAccess::canManage($request),
            default => ReklameAccess::canView($request),
        };

        if ($allowed) {
            return $next($request);
        }

        $message = $ability === 'manage'
            ? 'Akses dibatasi. Akun Manajer dan Owner hanya dapat melihat Dashboard dan Laporan.'
            : 'Anda tidak memiliki hak akses ke modul Penyewaan Reklame.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], 403);
        }

        if ($ability === 'manage' && ReklameAccess::canView($request)) {
            return redirect()
                ->route('penyewaanreklame.dashboard')
                ->with('error', $message);
        }

        return redirect()->route('login');
    }
}
