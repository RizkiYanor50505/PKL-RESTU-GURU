<?php

namespace Database\Seeders;

use App\Models\Lokasi;
use App\Models\PengajuanIzin;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class IzinSeeder extends Seeder
{
    /**
     * Seed sample pending leave requests across branches for management review.
     */
    public function run(): void
    {
        $bjm = Lokasi::query()->where('kode_cabang', 'BJM')->first();
        $mtp = Lokasi::query()->where('kode_cabang', 'MTP')->first();

        $siti = User::firstOrCreate(
            ['email' => 'siti.nurhaliza@perusahaan.co.id'],
            [
                'name' => 'Siti Nurhaliza',
                'nik' => 'PKL-2026-052',
                'password' => Hash::make('password'),
                'role' => 'karyawan',
                'is_active' => true,
                'division' => 'Keuangan',
                'shift_id' => Shift::query()->value('id'),
                'lokasi_id' => $bjm?->id,
            ]
        );

        PengajuanIzin::firstOrCreate(
            ['user_id' => $siti->id, 'jenis' => 'Sakit', 'tgl_mulai' => now()->toDateString()],
            [
                'tgl_selesai' => now()->addDay()->toDateString(),
                'alasan' => 'Izin sakit asam lambung akut, surat keterangan istirahat dari dokter klinik terlampir.',
                'status_izin' => PengajuanIzin::STATUS_PENDING,
            ]
        );

        $dimas = User::query()->where('email', 'dimas.aditya@perusahaan.co.id')->first();
        if ($dimas !== null) {
            PengajuanIzin::firstOrCreate(
                ['user_id' => $dimas->id, 'jenis' => 'Izin Terlambat', 'tgl_mulai' => now()->toDateString()],
                [
                    'tgl_selesai' => now()->toDateString(),
                    'alasan' => 'Terjebak antrean perbaikan jalan arah '.($mtp?->nama_lokasi ?? 'Martapura').' (Estimasi tiba 08:40 WIB).',
                    'status_izin' => PengajuanIzin::STATUS_PENDING,
                ]
            );
        }
    }
}
