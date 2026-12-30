<?php

namespace App\Support\PenyewaanReklame;

use Illuminate\Http\Request;

class ReklameAccess
{
    /**
     * TODO: Sesuaikan setelah konfirmasi final dari kantor terkait izin Admin & Operator/Karyawan.
     * Nilai yang didukung: 'manage' | 'readonly' | 'deny'
     */
    public const ADMIN_MODE = 'manage';

    public const KARYAWAN_MODE = 'manage';

    /**
     * Ambil role efektif user saat ini dari user login DB atau session portal.
     */
    public static function resolveRole(?Request $request = null): ?string
    {
        $session = $request ? $request->session() : session();
        $sessionRole = $session->get('auth_role');
        $dbRole = auth()->user()?->role;

        $normalizedSession = self::normalize($sessionRole);
        $normalizedDb = self::normalize($dbRole);

        // Jika portal utama menyimpan role spesifik (owner / supervisor / admin) di tabel users,
        // prioritaskan role spesifik tersebut meski session portal memetakan ke 'manajer'/'karyawan'.
        if (in_array($normalizedDb, ['supervisor', 'owner', 'admin'], true)) {
            return $normalizedDb;
        }

        return $normalizedDb ?? $normalizedSession;
    }

    /**
     * Apakah user boleh melihat Dashboard & Laporan (termasuk Cetak/PDF/Excel/CSV)?
     */
    public static function canView(?Request $request = null): bool
    {
        $role = self::resolveRole($request);
        if ($role === null) {
            return false;
        }

        return match ($role) {
            'supervisor', 'super_admin', 'manajer', 'owner' => true,
            'admin' => self::ADMIN_MODE !== 'deny',
            'karyawan' => self::KARYAWAN_MODE !== 'deny',
            default => false,
        };
    }

    /**
     * Apakah user boleh mengelola data (Titik, Klien, Kontrak, Revisual, Pembayaran, Import)?
     */
    public static function canManage(?Request $request = null): bool
    {
        $role = self::resolveRole($request);
        if ($role === null) {
            return false;
        }

        return match ($role) {
            'supervisor', 'super_admin' => true,
            'manajer', 'owner' => false,
            'admin' => self::ADMIN_MODE === 'manage',
            'karyawan' => self::KARYAWAN_MODE === 'manage',
            default => false,
        };
    }

    /**
     * Label mode akses ringkas untuk ditampilkan di UI bila perlu.
     */
    public static function isReadOnly(?Request $request = null): bool
    {
        return self::canView($request) && ! self::canManage($request);
    }

    private static function normalize(mixed $role): ?string
    {
        if (! is_string($role) || trim($role) === '') {
            return null;
        }

        $value = strtolower(trim($role));

        return match ($value) {
            'manajemen' => 'manajer',
            'superadmin' => 'super_admin',
            'spv' => 'supervisor',
            default => $value,
        };
    }
}
