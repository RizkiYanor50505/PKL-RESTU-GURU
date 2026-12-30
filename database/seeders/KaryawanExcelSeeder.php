<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Lokasi;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class KaryawanExcelSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the 57 real employees imported from DATA ABSENSI KARYAWAN 2026 1.xlsx.
     *
     * Rules:
     * - RG - Management (4 users) => role manajement, assigned to Cabang Martapura (MTP).
     * - Branch SUPERVISOR (4 users) => role manajer, assigned to their respective branch.
     * - Remaining 49 users => role karyawan, assigned to their respective branch.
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

        $lokasis = $this->ensureBranches();
        $branchIds = $this->resolveBranchIds();

        $employees = [
            ['nik' => 'K0017RG19', 'name' => 'Yeni Dwi Wulansari', 'email' => 'yeni.dwi.wulansari@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Admin'],
            ['nik' => 'K0032RG11', 'name' => 'Eddy Syarwani', 'email' => 'eddy.syarwani@restuguru.co.id', 'role' => 'supervisor', 'code' => 'BJB', 'division' => 'Supervisor'],
            ['nik' => 'K0041RG17', 'name' => 'Abdul Aziz', 'email' => 'abdul.aziz@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Op Outdoor'],
            ['nik' => 'K0043RG19', 'name' => 'Muhammad Fathul Mubin', 'email' => 'muhammad.fathul.mubin@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Op Indoor'],
            ['nik' => 'K0052RG15', 'name' => 'Gusti Aditya Rakhman', 'email' => 'gusti.aditya.rakhman@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Multigrafika'],
            ['nik' => 'K0056RG20', 'name' => 'M Rahman', 'email' => 'm.rahman@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Multigrafika'],
            ['nik' => 'K0065RG15', 'name' => 'M Rifian Noor', 'email' => 'm.rifian.noor@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Driver'],
            ['nik' => 'K0066RG17', 'name' => 'M Tovan Fernadi', 'email' => 'm.tovan.fernadi@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Driver'],
            ['nik' => 'K0068RG13', 'name' => 'Junaidi Malik', 'email' => 'junaidi.malik@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Op Handycraft'],
            ['nik' => 'K0076RG17', 'name' => 'Ramadhani', 'email' => 'ramadhani@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Ass Op Outdoor'],
            ['nik' => 'K0234RG26', 'name' => 'Ahmad Rifa\'i Raqib', 'email' => 'ahmad.rifai.raqib@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Desainer'],
            ['nik' => 'K0223RG25', 'name' => 'Riky Ridho', 'email' => 'riky.ridho@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Desainer'],
            ['nik' => 'K0108RG22', 'name' => 'Muhammad Nasrudin', 'email' => 'muhammad.nasrudin@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Ass Op Outdoor'],
            ['nik' => 'K0109RG22', 'name' => 'Aya Shofia', 'email' => 'aya.shofia@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Admin'],
            ['nik' => 'K0207RG24', 'name' => 'Ahmad Zaini', 'email' => 'ahmad.zaini@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Ass Op Outdoor'],
            ['nik' => 'K0208RG24', 'name' => 'Nur Syifa', 'email' => 'nur.syifa@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Desainer'],
            ['nik' => 'K0211RG24', 'name' => 'M. Ali Yusni', 'email' => 'm.ali.yusni@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Desainer'],
            ['nik' => 'K0009RG14', 'name' => 'Dina Noviana', 'email' => 'dina.noviana@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Admin'],
            ['nik' => 'K0126RG23', 'name' => 'M Fajar Irwanda', 'email' => 'm.fajar.irwanda@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Desainer'],
            ['nik' => 'K0227RG26', 'name' => 'Rifqi Nazih', 'email' => 'rifqi.nazih@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Desainer'],
            ['nik' => 'K0069RG17', 'name' => 'Muhammad Akbar', 'email' => 'muhammad.akbar@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Op Outdoor'],
            ['nik' => 'K0120RG23', 'name' => 'Nazwah Fahiroh', 'email' => 'nazwah.fahiroh@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Desainer'],
            ['nik' => 'K0121RG23', 'name' => 'Rizky Mahdini', 'email' => 'rizky.mahdini@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Admin'],
            ['nik' => 'K0212RG25', 'name' => 'Muhammad Sayuti Aditia', 'email' => 'muhammad.sayuti.aditia@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Desainer'],
            ['nik' => 'K0021RG14', 'name' => 'Ahmad Mujahid', 'email' => 'ahmad.mujahid@restuguru.co.id', 'role' => 'supervisor', 'code' => 'MTP', 'division' => 'Supervisor'],
            ['nik' => 'K0048RG10', 'name' => 'Sam\'anuddin', 'email' => 'samanuddin@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Op Outdoor'],
            ['nik' => 'K0221RG25', 'name' => 'Indah Lestari', 'email' => 'indah.lestari@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Desainer'],
            ['nik' => 'K0075RG14', 'name' => 'Muhammad Riezky', 'email' => 'muhammad.riezky@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Op Indoor'],
            ['nik' => 'K0093RG21', 'name' => 'Mahmud', 'email' => 'mahmud@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Desainer'],
            ['nik' => 'K0100RG21', 'name' => 'Dini Rahman', 'email' => 'dini.rahman@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Desainer'],
            ['nik' => 'K0214RG25', 'name' => 'Alif Rizki Sya\'ban', 'email' => 'alif.rizki.syaban@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Desainer'],
            ['nik' => 'K0107RG22', 'name' => 'Firdaus', 'email' => 'firdaus@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Ass Op Outdoor'],
            ['nik' => 'K0123RG23', 'name' => 'Muhammad Nofal', 'email' => 'muhammad.nofal@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Multigrafika'],
            ['nik' => 'K0200RG24', 'name' => 'Egy Dinda Wulandari', 'email' => 'egy.dinda.wulandari@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Admin'],
            ['nik' => 'K0219RG25', 'name' => 'Bustomi', 'email' => 'bustomi@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Multigrafika'],
            ['nik' => 'K0220RG25', 'name' => 'Muhammad Fadil', 'email' => 'muhammad.fadil@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Ass Op Outdoor'],
            ['nik' => 'K0232RG26', 'name' => 'Siti Saidah', 'email' => 'siti.saidah@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Admin'],
            ['nik' => 'K0098RG21', 'name' => 'Jum\'ati Normila', 'email' => 'jumati.normila@restuguru.co.id', 'role' => 'supervisor', 'code' => 'LGG', 'division' => 'Supervisor'],
            ['nik' => 'K0031RG18', 'name' => 'Siti Fairuz Khalilah', 'email' => 'siti.fairuz.khalilah@restuguru.co.id', 'role' => 'karyawan', 'code' => 'LGG', 'division' => 'Admin'],
            ['nik' => 'K0047RG10', 'name' => 'Budi', 'email' => 'budi@restuguru.co.id', 'role' => 'karyawan', 'code' => 'LGG', 'division' => 'Op Outdoor'],
            ['nik' => 'K0110RG23', 'name' => 'Darian Ramadhan', 'email' => 'darian.ramadhan@restuguru.co.id', 'role' => 'karyawan', 'code' => 'LGG', 'division' => 'Desainer'],
            ['nik' => 'K0028RG18', 'name' => 'Jauhar Rabbani', 'email' => 'jauhar.rabbani@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'Desainer'],
            ['nik' => 'K0044RG19', 'name' => 'Rahmatillah', 'email' => 'rahmatillah@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'Op Outdoor'],
            ['nik' => 'K0045RG12', 'name' => 'Syahruji', 'email' => 'syahruji@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'Op Outdoor'],
            ['nik' => 'K0046RG15', 'name' => 'M Husaini', 'email' => 'm.husaini@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'Op Indoor'],
            ['nik' => 'K0073RG19', 'name' => 'Taufik Rahman', 'email' => 'taufik.rahman@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'Ass Op Outdoor'],
            ['nik' => 'K0092RG21', 'name' => 'Muhammad Iqbal', 'email' => 'muhammad.iqbal@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'Desainer'],
            ['nik' => 'K0203RG24', 'name' => 'Nur Lisdasifa', 'email' => 'nur.lisdasifa@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'Desainer'],
            ['nik' => 'K0205RG24', 'name' => 'Afdila Hidayah', 'email' => 'afdila.hidayah@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'Admin'],
            ['nik' => 'K0209RG24', 'name' => 'Handoko Atmo Sudiyarsana', 'email' => 'handoko.atmo.sudiyarsana@restuguru.co.id', 'role' => 'supervisor', 'code' => 'BJM', 'division' => 'Supervisor'],
            ['nik' => 'K0233RG26', 'name' => 'Normeilita Azhiza Abidin', 'email' => 'normeilita.azhiza.abidin@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'Admin'],
            ['nik' => 'K0236RG26', 'name' => 'Monica Frilia', 'email' => 'monica.frilia@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'Desainer'],
            ['nik' => 'K0237RG26', 'name' => 'Muhammad Ikram Alfarabi', 'email' => 'muhammad.ikram.alfarabi@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'Ass Op Outdoor'],
            ['nik' => 'K0003RG16', 'name' => 'Irma Dyah Saniscara', 'email' => 'irma.dyah.saniscara@restuguru.co.id', 'role' => 'manajement', 'code' => 'MTP', 'division' => 'Admin'],
            ['nik' => 'K0005RG19', 'name' => 'Nor Aisyah', 'email' => 'nor.aisyah@restuguru.co.id', 'role' => 'manajement', 'code' => 'MTP', 'division' => 'Admin'],
            ['nik' => 'K0089RG21', 'name' => 'Hairil Anwar', 'email' => 'hairil.anwar@restuguru.co.id', 'role' => 'manajement', 'code' => 'MTP', 'division' => 'Manager'],
            ['nik' => 'K0215RG25', 'name' => 'Yuliat Ananda', 'email' => 'yuliat.ananda@restuguru.co.id', 'role' => 'manajement', 'code' => 'MTP', 'division' => 'Gudang'],
        ];

        $defaultPassword = Hash::make('password');

        foreach ($employees as $employee) {
            $lokasi = $lokasis[$employee['code']];

            $existing = User::query()
                ->where('nik', $employee['nik'])
                ->orWhere('email', $employee['email'])
                ->first();

            $payload = [
                'name' => $employee['name'],
                'nik' => $employee['nik'],
                'email' => $employee['email'],
                'role' => $employee['role'],
                'division' => $employee['division'],
                'is_active' => true,
                'shift_id' => $shiftPagi->id,
                'lokasi_id' => $lokasi->id,
                'branch_id' => $branchIds[$employee['code']] ?? null,
            ];

            if ($existing !== null) {
                $existing->update($payload);
            } else {
                $payload['password'] = $defaultPassword;
                $payload['device_id'] = 'dev-'.strtolower($employee['nik']);
                User::create($payload);
            }
        }
    }

    /**
     * Ensure required branches exist in lokasis without overwriting existing coordinates/IPs.
     *
     * @return array<string, Lokasi>
     */
    private function ensureBranches(): array
    {
        $specs = [
            'BJB' => [
                'nama_lokasi' => 'Cabang Banjarbaru',
                'latitude' => -3.4424391,
                'longitude' => 114.8328872,
                'radius_meters' => 100,
                'qr_token' => 'LOC-BJB-77F1',
                'allowed_ips' => ['127.0.0.1', '::1'],
            ],
            'MTP' => [
                'nama_lokasi' => 'Cabang Martapura',
                'latitude' => -3.4108621,
                'longitude' => 114.8492513,
                'radius_meters' => 100,
                'qr_token' => 'LOC-MTP-44C9',
                'allowed_ips' => ['127.0.0.1', '::1'],
            ],
            'LGG' => [
                'nama_lokasi' => 'Cabang Lianganggang',
                'latitude' => -3.4426000,
                'longitude' => 114.7077000,
                'radius_meters' => 100,
                'qr_token' => 'LOC-LGG-55E2',
                'allowed_ips' => ['127.0.0.1', '::1'],
            ],
            'BJM' => [
                'nama_lokasi' => 'Cabang Banjarmasin',
                'latitude' => -3.3194374,
                'longitude' => 114.5907500,
                'radius_meters' => 100,
                'qr_token' => 'LOC-BJM-81A2',
                'allowed_ips' => ['127.0.0.1', '::1'],
            ],
        ];

        $result = [];

        foreach ($specs as $code => $data) {
            $lokasi = Lokasi::query()->where('kode_cabang', $code)->first();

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
            }

            $result[$code] = $lokasi;
        }

        return $result;
    }

    /**
     * Map branch codes to the shared branches table used by Pemeliharaan Alat.
     *
     * @return array<string, int|null>
     */
    private function resolveBranchIds(): array
    {
        if (! Schema::hasTable('branches')) {
            return [];
        }

        $nameMap = [
            'BJB' => 'Cabang Banjarbaru',
            'MTP' => 'Cabang Martapura',
            'LGG' => 'Cabang Liang Anggang',
            'BJM' => 'Cabang Banjarmasin',
        ];

        $ids = [];
        foreach ($nameMap as $code => $branchName) {
            $ids[$code] = Branch::query()->where('name', $branchName)->value('id');
        }

        return $ids;
    }
}
