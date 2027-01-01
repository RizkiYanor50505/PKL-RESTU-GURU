<?php

namespace App\Http\Middleware;

use App\Support\PenyewaanReklame\ReklameAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureReklamePermission
{
    /**
     * Batasi akses modul Penyewaan Reklame berdasarkan mode:
     * 'view' | 'view_titik' | 'view_laporan' | 'manage'
     */
    public function handle(Request $request, Closure $next, string $ability = 'view'): Response
    {
        $allowed = match ($ability) {
            'manage' => ReklameAccess::canManage($request),
            'view_titik' => ReklameAccess::canViewTitik($request),
            'view_laporan' => ReklameAccess::canViewLaporan($request),
            default => ReklameAccess::canView($request),
        };

        if ($allowed) {
            return $next($request);
        }

        $message = match ($ability) {
            'manage' => 'Akses dibatasi. Hanya Supervisor yang dapat menambah, mengubah, atau mengarsipkan data.',
            'view_titik' => 'Akses dibatasi. Akun Manajer dan Owner hanya dapat melihat Dashboard dan Laporan.',
            'view_laporan' => 'Akses dibatasi. Akun Admin hanya dapat melihat Dashboard dan Titik Reklame.',
            default => 'Anda tidak memiliki hak akses ke modul Penyewaan Reklame.',
        };

        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], 403);
        }

        if ($ability !== 'view' && ReklameAccess::canView($request)) {
            return redirect()
                ->route('penyewaanreklame.dashboard')
                ->with('error', $message);
        }

        return redirect()->route('login');
    }
}
