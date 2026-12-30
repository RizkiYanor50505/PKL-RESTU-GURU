<?php

namespace Database\Seeders;

use App\Models\Lokasi;
use App\Models\PengajuanIzin;
use App\Models\Presensi;
use App\Models\Shift;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with 4 branches, accounts, and monthly logs.
     */
    public function run(): void
    {
        $shiftPagi = Shift::firstOrCreate(
            ['nama_shift' => 'Shift Pagi'],
            [
                'jam_masuk' => '09:00:00',
                'jam_pulang' => '17:00:00',
                'toleransi_menit' => 15,
            ]
        );

        Shift::firstOrCreate(
            ['nama_shift' => 'Shift Malam'],
            [
                'jam_masuk' => '17:00:00',
                'jam_pulang' => '21:00:00',
                'toleransi_menit' => 15,
            ]
        );

        $branches = $this->seedBranches();

        // Super Admin (full access across all 4 branches)
        $centralManager = User::updateOrCreate(
            ['email' => 'superadmin@perusahaan.co.id'],
            [
                'name' => 'Budi Santoso',
                'nik' => 'SA-2026-001',
                'password' => Hash::make('password'),
                'role' => 'manajement',
                'device_id' => 'dev-sa-001',
                'is_active' => true,
                'division' => 'Super Admin Pusat',
                'shift_id' => $shiftPagi->id,
                'lokasi_id' => null,
            ]
        );

        // Keep legacy HRD email promoted to Super Admin if already present
        $legacyCentral = User::query()->where('email', 'manajer.hrd@perusahaan.co.id')->first();
        if ($legacyCentral !== null) {
            $legacyCentral->update([
                'role' => 'manajement',
                'division' => 'Super Admin Pusat',
                'lokasi_id' => null,
            ]);
        }

        // Per-branch Manajemen accounts
        $branchManagers = [
            ['email' => 'manajemen.banjarmasin@perusahaan.co.id', 'name' => 'Hendra Wijaya', 'nik' => 'MGR-BJM-001', 'code' => 'BJM'],
            ['email' => 'manajemen.martapura@perusahaan.co.id', 'name' => 'Rina Maulida', 'nik' => 'MGR-MTP-002', 'code' => 'MTP'],
            ['email' => 'manajemen.banjarbaru@perusahaan.co.id', 'name' => 'Dedi Kurniawan', 'nik' => 'MGR-BJB-003', 'code' => 'BJB'],
            ['email' => 'manajemen.pelaihari@perusahaan.co.id', 'name' => 'Yuni Astuti', 'nik' => 'MGR-PLH-004', 'code' => 'PLH'],
        ];

        foreach ($branchManagers as $mgr) {
            User::updateOrCreate(
                ['email' => $mgr['email']],
                [
                    'name' => $mgr['name'],
                    'nik' => $mgr['nik'],
                    'password' => Hash::make('password'),
                    'role' => 'supervisor',
                    'device_id' => 'dev-'.strtolower($mgr['nik']),
                    'is_active' => true,
                    'division' => 'Manajemen '.$branches[$mgr['code']]->nama_lokasi,
                    'shift_id' => $shiftPagi->id,
                    'lokasi_id' => $branches[$mgr['code']]->id,
                ]
            );
        }

        // 12 Employees distributed across 4 branches (3 per branch)
        $employeesSpec = [
            // Cabang Banjarmasin
            ['email' => 'ahmad.fauzi@perusahaan.co.id', 'name' => 'Ahmad Fauzi', 'nik' => 'PKL-2026-081', 'division' => 'IT Development', 'device' => 'dev-a54-98a3', 'code' => 'BJM', 'profile' => 'hijau'],
            ['email' => 'siti.nurhaliza@perusahaan.co.id', 'name' => 'Siti Nurhaliza', 'nik' => 'PKL-2026-052', 'division' => 'Keuangan', 'device' => 'dev-sn-052', 'code' => 'BJM', 'profile' => 'kuning'],
            ['email' => 'rian.pratama@perusahaan.co.id', 'name' => 'Rian Pratama', 'nik' => 'PKL-2026-092', 'division' => 'Desain Produk', 'device' => 'dev-rp-092', 'code' => 'BJM', 'profile' => 'merah'],

            // Cabang Martapura
            ['email' => 'nadya.putri@perusahaan.co.id', 'name' => 'Nadya Putri', 'nik' => 'PKL-MTP-011', 'division' => 'Operasional', 'device' => 'dev-np-011', 'code' => 'MTP', 'profile' => 'hijau'],
            ['email' => 'dimas.aditya@perusahaan.co.id', 'name' => 'Dimas Aditya', 'nik' => 'PKL-MTP-012', 'division' => 'Marketing', 'device' => 'dev-da-012', 'code' => 'MTP', 'profile' => 'merah'],
            ['email' => 'aulia.rahman@perusahaan.co.id', 'name' => 'Aulia Rahman', 'nik' => 'PKL-MTP-013', 'division' => 'Keuangan', 'device' => 'dev-ar-013', 'code' => 'MTP', 'profile' => 'kuning'],

            // Cabang Banjarbaru
            ['email' => 'fajar.nugroho@perusahaan.co.id', 'name' => 'Fajar Nugroho', 'nik' => 'PKL-BJB-021', 'division' => 'Produksi', 'device' => 'dev-fn-021', 'code' => 'BJB', 'profile' => 'hijau'],
            ['email' => 'dewi.sartika@perusahaan.co.id', 'name' => 'Dewi Sartika', 'nik' => 'PKL-BJB-022', 'division' => 'Administrasi', 'device' => 'dev-ds-022', 'code' => 'BJB', 'profile' => 'kuning'],
            ['email' => 'bagas.saputra@perusahaan.co.id', 'name' => 'Bagas Saputra', 'nik' => 'PKL-BJB-023', 'division' => 'Desain Produk', 'device' => 'dev-bs-023', 'code' => 'BJB', 'profile' => 'merah'],

            // Cabang Pelaihari
            ['email' => 'nadia.lestari@perusahaan.co.id', 'name' => 'Nadia Lestari', 'nik' => 'PKL-PLH-031', 'division' => 'Layanan Pelanggan', 'device' => 'dev-nl-031', 'code' => 'PLH', 'profile' => 'hijau'],
            ['email' => 'reza.mahendra@perusahaan.co.id', 'name' => 'Reza Mahendra', 'nik' => 'PKL-PLH-032', 'division' => 'Operasional', 'device' => 'dev-rm-032', 'code' => 'PLH', 'profile' => 'merah'],
            ['email' => 'putri.amelia@perusahaan.co.id', 'name' => 'Putri Amelia', 'nik' => 'PKL-PLH-033', 'division' => 'Marketing', 'device' => 'dev-pa-033', 'code' => 'PLH', 'profile' => 'kuning'],
        ];

        $tz = config('attendance.timezone', 'Asia/Jakarta');
        $now = now($tz);

        foreach ($employeesSpec as $spec) {
            $branch = $branches[$spec['code']];
            $user = User::updateOrCreate(
                ['email' => $spec['email']],
                [
                    'name' => $spec['name'],
                    'nik' => $spec['nik'],
                    'password' => Hash::make('password'),
                    'role' => 'karyawan',
                    'device_id' => $spec['device'],
                    'is_active' => true,
                    'division' => $spec['division'],
                    'shift_id' => $shiftPagi->id,
                    'lokasi_id' => $branch->id,
                ]
            );

            $this->seedMonthlyLogsForEmployee($user, $branch, $centralManager, $spec['profile'], $now);
        }

        $this->call([
            IzinSeeder::class,
            PemeliharaanAlatSeeder::class,
        ]);
    }

    /**
     * @return array<string, Lokasi>
     */
    private function seedBranches(): array
    {
        $specs = [
            'BJM' => [
                'nama_lokasi' => 'Cabang Banjarmasin',
                'latitude' => -3.3194374,
                'longitude' => 114.5907500,
                'radius_meters' => 100,
                'qr_token' => 'LOC-BJM-81A2',
                'allowed_ips' => ['103.14.88.19', '127.0.0.1', '::1'],
            ],
            'MTP' => [
                'nama_lokasi' => 'Cabang Martapura',
                'latitude' => -3.4108621,
                'longitude' => 114.8492513,
                'radius_meters' => 100,
                'qr_token' => 'LOC-MTP-44C9',
                'allowed_ips' => ['103.14.88.20', '127.0.0.1', '::1'],
            ],
            'BJB' => [
                'nama_lokasi' => 'Cabang Banjarbaru',
                'latitude' => -3.4424391,
                'longitude' => 114.8328872,
                'radius_meters' => 100,
                'qr_token' => 'LOC-BJB-77F1',
                'allowed_ips' => ['103.14.88.21', '127.0.0.1', '::1'],
            ],
            'PLH' => [
                'nama_lokasi' => 'Cabang Pelaihari',
                'latitude' => -3.7991420,
                'longitude' => 114.7691250,
                'radius_meters' => 100,
                'qr_token' => 'LOC-PLH-29D4',
                'allowed_ips' => ['103.14.88.22', '127.0.0.1', '::1'],
            ],
        ];

        $result = [];

        foreach ($specs as $code => $data) {
            $lokasi = Lokasi::query()->where('kode_cabang', $code)->first();

            // Reuse any legacy single-branch row when seeding Banjarmasin for the first time
            if ($lokasi === null && $code === 'BJM') {
                $lokasi = Lokasi::query()->whereNull('kode_cabang')->orderBy('id')->first();
            }

            if ($lokasi === null) {
                $lokasi = Lokasi::create([
                    'kode_cabang' => $code,
                    'nama_lokasi' => $data['nama_lokasi'],
                    'latitude' => $data['latitude'],
                    'longitude' => $data['longitude'],
                    'radius_meters' => $data['radius_meters'],
                    'qr_token' => $data['qr_token'],
                    'allowed_ips' => $data['allowed_ips'],
                    'qr_rotated_at' => now(),
                ]);
            } else {
                $lokasi->update([
                    'kode_cabang' => $code,
                    'nama_lokasi' => $lokasi->nama_lokasi === 'Kantor Pusat Jakarta' ? $data['nama_lokasi'] : $lokasi->nama_lokasi,
                    'allowed_ips' => ! empty($lokasi->allowed_ips) ? $lokasi->allowed_ips : $data['allowed_ips'],
                ]);
            }

            $result[$code] = $lokasi;
        }

        return $result;
    }

    private function seedMonthlyLogsForEmployee(
        User $user,
        Lokasi $branch,
        User $approver,
        string $profile,
        CarbonInterface $now
    ): void {
        $startOfMonth = $now->copy()->startOfMonth();
        $daysAvailable = max(1, (int) $startOfMonth->diffInDays($now) + 1);

        $sampleDates = collect(range(0, min(5, $daysAvailable - 1)))
            ->map(fn (int $offset) => $startOfMonth->copy()->addDays($offset))
            ->values();

        $latePlan = match ($profile) {
            'merah' => [48, 45, 50, 42, 40, 0],
            'kuning' => [30, 25, 0, 0, 0, 0],
            default => [20, 0, 0, 0, 0, 0],
        };

        // Ensure even on the 1st day of a month, the intended indicator threshold holds
        if ($daysAvailable < 5 && $profile === 'merah') {
            $latePlan[0] = 225;
        }

        $branchIp = $branch->allowed_ips[0] ?? '127.0.0.1';

        foreach ($sampleDates as $index => $date) {
            $lateMinutes = $latePlan[$index] ?? 0;
            $checkInLocal = $date->copy()->setTime(8, 0)->addMinutes($lateMinutes);
            if ($lateMinutes === 0) {
                $checkInLocal = $date->copy()->setTime(7, 48 + ($index % 9));
            }
            $checkOutLocal = $date->copy()->setTime(17, 5 + ($index % 7));

            Presensi::firstOrCreate(
                [
                    'nik' => $user->nik,
                    'attendance_date' => $date->toDateString(),
                ],
                [
                    'user_id' => $user->id,
                    'lokasi_id' => $branch->id,
                    'status' => $lateMinutes > 0 ? Presensi::STATUS_LATE : Presensi::STATUS_ON_TIME,
                    'late_minutes' => $lateMinutes,
                    'masuk_at' => $checkInLocal->copy()->utc(),
                    'masuk_latitude' => $branch->latitude,
                    'masuk_longitude' => $branch->longitude,
                    'masuk_accuracy' => 11.5,
                    'masuk_distance' => 14.0 + $index,
                    'masuk_ip' => $branchIp,
                    'pulang_at' => $checkOutLocal->copy()->utc(),
                    'pulang_latitude' => $branch->latitude,
                    'pulang_longitude' => $branch->longitude,
                    'pulang_accuracy' => 12.0,
                    'pulang_distance' => 16.0,
                    'pulang_ip' => $branchIp,
                ]
            );
        }

        if ($profile === 'kuning') {
            $firstDate = $sampleDates->first();
            PengajuanIzin::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'jenis' => 'Izin Terlambat',
                    'tgl_mulai' => $firstDate->toDateString(),
                ],
                [
                    'tgl_selesai' => $firstDate->toDateString(),
                    'alasan' => 'Kendala teknis kendaraan di jalan utama menuju '.$branch->nama_lokasi.'.',
                    'status_izin' => PengajuanIzin::STATUS_APPROVED,
                    'approved_by' => $approver->id,
                    'catatan_admin' => 'Disetujui manajemen cabang.',
                ]
            );
        }
    }
}
