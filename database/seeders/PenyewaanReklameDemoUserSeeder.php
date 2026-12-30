<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PenyewaanReklameDemoUserSeeder extends Seeder
{
    /**
     * Buat 6 akun demo lokal untuk pengujian RBAC modul Penyewaan Reklame.
     * Jangan dijalankan di server production tanpa mengganti password!
     */
    public function run(): void
    {
        $passwordHash = Hash::make('password');

        $accounts = [
            [
                'email' => 'supervisor.reklame@restuguru.co.id',
                'nik' => 'RKL-SPV-01',
                'name' => 'Supervisor Reklame',
                'role' => 'supervisor',
                'division' => 'Divisi Advertising',
            ],
            [
                'email' => 'admin1.reklame@restuguru.co.id',
                'nik' => 'RKL-ADM-01',
                'name' => 'Admin Reklame 1',
                'role' => 'admin',
                'division' => 'Divisi Advertising',
            ],
            [
                'email' => 'admin2.reklame@restuguru.co.id',
                'nik' => 'RKL-ADM-02',
                'name' => 'Admin Reklame 2',
                'role' => 'admin',
                'division' => 'Divisi Advertising',
            ],
            [
                'email' => 'admin3.reklame@restuguru.co.id',
                'nik' => 'RKL-ADM-03',
                'name' => 'Admin Reklame 3',
                'role' => 'admin',
                'division' => 'Divisi Advertising',
            ],
            [
                'email' => 'manajer.reklame@restuguru.co.id',
                'nik' => 'RKL-MGR-01',
                'name' => 'Manajer Reklame',
                'role' => 'manajer',
                'division' => 'Manajemen',
            ],
            [
                'email' => 'owner.reklame@restuguru.co.id',
                'nik' => 'RKL-OWN-01',
                'name' => 'Owner Restu Guru',
                'role' => 'owner',
                'division' => 'Owner / Pimpinan',
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'nik' => $account['nik'],
                    'name' => $account['name'],
                    'password' => $passwordHash,
                    'role' => $account['role'],
                    'device_id' => 'demo-'.strtolower($account['nik']),
                    'is_active' => true,
                    'division' => $account['division'],
                ]
            );
        }
    }
}
