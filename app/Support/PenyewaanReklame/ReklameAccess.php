<?php

namespace App\Support\PenyewaanReklame;

use Illuminate\Http\Request;

class ReklameAccess
{
    /**
     * Mode akses akun Admin & Karyawan.
     * - Admin & Manajer: 'readonly' -> Dashboard + Titik Reklame (lihat saja, foto Lightbox, Google Maps, detail).
     * - Owner: Dashboard + Laporan (lihat saja, export PDF/Excel/CSV/Cetak).
     * - Supervisor & Super Admin: Kelola penuh semua menu.
     * - Karyawan (demo lokal): sementara 'manage' (ubah ke 'readonly' bila ingin disamakan dengan Admin).
     *
     * Nilai yang didukung: 'manage' | 'readonly' | 'deny'
     */
    public const ADMIN_MODE = 'readonly';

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

        // Jika portal utama menyimpan role spesifik (supervisor / owner / admin) di tabel users,
        // prioritaskan role spesifik tersebut meski session portal memetakan ke 'manajer'/'karyawan'.
        if (in_array($normalizedDb, ['supervisor', 'owner', 'admin'], true)) {
            return $normalizedDb;
        }

        return $normalizedDb ?? $normalizedSession;
    }

    /**
     * Apakah user boleh membuka Dashboard modul Penyewaan Reklame?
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
     * Apakah user boleh membuka halaman Daftar & Detail Titik Reklame (termasuk Lightbox foto & Google Maps)?
     */
    public static function canViewTitik(?Request $request = null): bool
    {
        $role = self::resolveRole($request);
        if ($role === null) {
            return false;
        }

        return match ($role) {
            'supervisor', 'super_admin', 'manajer' => true,
            'owner' => false,
            'admin' => self::ADMIN_MODE !== 'deny',
            'karyawan' => self::KARYAWAN_MODE !== 'deny',
            default => false,
        };
    }

    /**
     * Apakah user boleh membuka Laporan (termasuk Cetak/PDF/Excel/CSV)?
     */
    public static function canViewLaporan(?Request $request = null): bool
    {
        $role = self::resolveRole($request);
        if ($role === null) {
            return false;
        }

        return match ($role) {
            'supervisor', 'super_admin', 'owner' => true,
            'manajer' => false,
            'admin' => self::ADMIN_MODE === 'manage',
            'karyawan' => self::KARYAWAN_MODE !== 'deny',
            default => false,
        };
    }

    /**
     * Apakah user boleh mengelola data (Tambah/Edit/Arsip/Restore/Backup/Klien Minat/Klien/Kontrak/Revisual/Pembayaran)?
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
     * Apakah user berada pada mode lihat saja?
     */
    public static function isReadOnly(?Request $request = null): bool
    {
        return self::canView($request) && ! self::canManage($request);
    }

    /**
     * Ringkasan mode akses untuk ditampilkan di Dashboard bagi akun lihat saja.
     */
    public static function readOnlySummary(?Request $request = null): string
    {
        $canTitik = self::canViewTitik($request);
        $canLaporan = self::canViewLaporan($request);

        if ($canTitik && ! $canLaporan) {
            return 'Mode Lihat Saja — Dashboard & Titik Reklame';
        }

        if ($canLaporan && ! $canTitik) {
            return 'Mode Lihat Saja — Dashboard & Laporan';
        }

        return 'Mode Lihat Saja';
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
