<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PemeliharaanAlatSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Cabang Restu Guru Promosindo
        $bjb = Branch::firstOrCreate(
            ['code' => 'BJB'],
            [
                'name' => 'Cabang Banjarbaru',
                'city' => 'Banjarbaru',
                'address' => 'Jl. A. Yani Km. 34 No. 12, Loktabat Utara',
                'phone' => null,
                'manager_name' => 'Rahmat Hidayat',
            ]
        );

        $bjm = Branch::firstOrCreate(
            ['code' => 'BJM'],
            [
                'name' => 'Cabang Banjarmasin',
                'city' => 'Banjarmasin',
                'address' => 'Jl. Brigjend H. Hasan Basry No. 88, Kayu Tangi',
                'phone' => null,
                'manager_name' => 'Muhammad Firdaus',
            ]
        );

        $mtp = Branch::firstOrCreate(
            ['code' => 'MTP'],
            [
                'name' => 'Cabang Martapura',
                'city' => 'Martapura',
                'address' => 'Jl. A. Yani No. 45, Cindai Alus',
                'phone' => null,
                'manager_name' => 'Akhmad Zaini',
            ]
        );

        $lag = Branch::firstOrCreate(
            ['code' => 'LAG'],
            [
                'name' => 'Cabang Liang Anggang',
                'city' => 'Banjarbaru',
                'address' => 'Jl. Jurusan Pelaihari Km. 20, Liang Anggang',
                'phone' => null,
                'manager_name' => 'Hendra Saputra',
            ]
        );

        // 2. Data Aset Asli — Cabang Banjarbaru (39 unit)
        $this->seedBranchAssets($bjb, [
            // Multimedia (15 unit)
            ['prefix' => 'BJB-MLT', 'name' => 'Komputer (PC)', 'subtitle' => 'Komputer Multimedia', 'brand' => 'LG', 'location' => 'Multimedia', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-MLT', 'name' => 'Mesin Fotokopi & Printer Warna A3', 'subtitle' => 'Mesin Fotokopi & Printer A3', 'brand' => 'Fuji Xerox DocuCentre-VI C3372', 'location' => 'Multimedia', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-MLT', 'name' => 'Mesin Cutting Sticker / Print & Cut (A3)', 'subtitle' => 'Mesin Cutting Sticker A3', 'brand' => 'Silhouette Cameo 4', 'location' => 'Multimedia', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-MLT', 'name' => 'Printer Inkjet', 'subtitle' => 'Printer Multimedia', 'brand' => 'Epson', 'location' => 'Multimedia', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-MLT', 'name' => 'Mesin Laminating (A3)', 'subtitle' => 'Mesin Laminating A3', 'brand' => 'TOPAS FGK-330', 'location' => 'Multimedia', 'qty' => 2],
            ['prefix' => 'BJB-MLT', 'name' => 'Stapler Jilid Tengah Heavy Duty', 'subtitle' => 'Alat Finishing Jilid', 'brand' => null, 'location' => 'Multimedia', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-MLT', 'name' => 'Mesin Jilid Spiral Kawat (Lubang Kotak 3:1)', 'subtitle' => 'Mesin Jilid Spiral Kawat', 'brand' => 'Topas TD-200', 'location' => 'Multimedia', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-MLT', 'name' => 'Mesin Jilid Spiral Kawat (Lubang Bulat 2:1)', 'subtitle' => 'Mesin Jilid Spiral Kawat', 'brand' => 'Topas TD-202R', 'location' => 'Multimedia', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-MLT', 'name' => 'Mesin Creasing / Rel Lipat Kertas Manual', 'subtitle' => 'Alat Finishing Kertas', 'brand' => null, 'location' => 'Multimedia', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-MLT', 'name' => 'AC (Pendingin Ruangan)', 'subtitle' => 'Pendingin Ruangan (AC)', 'brand' => 'Panasonic', 'location' => 'Multimedia', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-MLT', 'name' => 'Mesin Heat Press Mug Twin (Double Moulding)', 'subtitle' => 'Mesin Press Mug', 'brand' => 'INNOVATEC', 'location' => 'Multimedia', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-MLT', 'name' => 'Mesin Stempel Flash (Lampu Blitz)', 'subtitle' => 'Mesin Stempel Flash', 'brand' => 'Fast Print', 'location' => 'Multimedia', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-MLT', 'name' => 'Alat Pemotong Busa Karet Stempel Flash', 'subtitle' => 'Alat Pemotong Karet Stempel', 'brand' => 'Fast Print', 'location' => 'Multimedia', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-MLT', 'name' => 'Mesin Plong / Pemotong ID Card (Die Cutter)', 'subtitle' => 'Mesin Pemotong ID Card', 'brand' => 'No. 8251', 'location' => 'Multimedia', 'qty' => 1, 'number_single' => false],

            // Outdoor (7 unit)
            ['prefix' => 'BJB-OUT', 'name' => 'Mesin Digital Printing Outdoor (3,2m)', 'subtitle' => 'Mesin Printing Outdoor', 'brand' => null, 'location' => 'Outdoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-OUT', 'name' => 'Mesin Seaming / Lem Lipat Banner Otomatis', 'subtitle' => 'Mesin Seaming Banner', 'brand' => null, 'location' => 'Outdoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-OUT', 'name' => 'Komputer (PC) Operator', 'subtitle' => 'Komputer Operator Outdoor', 'brand' => null, 'location' => 'Outdoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-OUT', 'name' => 'Stabilizer Listrik (5000VA)', 'subtitle' => 'Stabilizer Listrik', 'brand' => 'Krisbow Pro SVC-5000VA', 'location' => 'Outdoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-OUT', 'name' => 'AC (Pendingin Ruangan)', 'subtitle' => 'Pendingin Ruangan (AC)', 'brand' => 'Panasonic', 'location' => 'Outdoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-OUT', 'name' => 'Exhaust Fan / Blower Dinding', 'subtitle' => 'Ventilasi / Exhaust Fan', 'brand' => 'Panasonic', 'location' => 'Outdoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-OUT', 'name' => 'Kipas Angin', 'subtitle' => 'Kipas Angin Outdoor', 'brand' => null, 'location' => 'Outdoor', 'qty' => 1, 'number_single' => false],

            // Indoor (7 unit)
            ['prefix' => 'BJB-IND', 'name' => 'Mesin Digital Printing Indoor (Eco-Solvent)', 'subtitle' => 'Mesin Printing Indoor', 'brand' => null, 'location' => 'Indoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-IND', 'name' => 'Mesin Laminasi Dingin Roll (Motor / Pedal)', 'subtitle' => 'Mesin Laminasi Dingin', 'brand' => 'INNOVATEC', 'location' => 'Indoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-IND', 'name' => 'Alat Press Mata Ayam / Eyelet Spanduk', 'subtitle' => 'Alat Press Mata Ayam', 'brand' => null, 'location' => 'Indoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-IND', 'name' => 'Komputer (PC) Operator / SPK', 'subtitle' => 'Komputer Operator Indoor', 'brand' => null, 'location' => 'Indoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-IND', 'name' => 'Printer Inkjet A3+ (Mesin Indoor)', 'subtitle' => 'Printer Indoor A3+', 'brand' => 'Epson L1300', 'location' => 'Indoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-IND', 'name' => 'Monitor PC', 'subtitle' => 'Monitor Indoor', 'brand' => 'LG', 'location' => 'Indoor', 'qty' => 1],
            ['prefix' => 'BJB-IND', 'name' => 'Monitor PC', 'subtitle' => 'Monitor Indoor', 'brand' => null, 'location' => 'Indoor', 'qty' => 1],

            // Desain (4 unit)
            ['prefix' => 'BJB-DSN', 'name' => 'Komputer (PC)', 'subtitle' => 'Komputer Desain', 'brand' => null, 'location' => 'Desain', 'qty' => 4],

            // Admin (6 unit)
            ['prefix' => 'BJB-ADM', 'name' => 'Komputer (PC)', 'subtitle' => 'Komputer Admin', 'brand' => null, 'location' => 'Admin', 'qty' => 2],
            ['prefix' => 'BJB-ADM', 'name' => 'Monitor PC', 'subtitle' => 'Monitor Admin', 'brand' => 'Philips', 'location' => 'Admin', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-ADM', 'name' => 'Mesin Cutting Sticker (Cutting Plotter)', 'subtitle' => 'Mesin Cutting Plotter', 'brand' => 'Rhinotec', 'location' => 'Admin', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-ADM', 'name' => 'Printer Inkjet', 'subtitle' => 'Printer Admin', 'brand' => 'Epson L110', 'location' => 'Admin', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJB-ADM', 'name' => 'AC (Pendingin Ruangan)', 'subtitle' => 'Pendingin Ruangan (AC)', 'brand' => 'Sharp', 'location' => 'Admin', 'qty' => 1, 'number_single' => false],
        ]);

        // 3. Data Aset Asli — Cabang Martapura (43 unit)
        $this->seedBranchAssets($mtp, [
            // Parkiran (3 unit)
            ['prefix' => 'MTP-KND', 'name' => 'Mitsubishi L300 Pickup', 'subtitle' => 'Kendaraan Operasional', 'brand' => 'Mitsubishi L300 (Mobil)', 'location' => 'Parkiran', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'MTP-KND', 'name' => 'Daihatsu Grandmax Blindvan', 'subtitle' => 'Kendaraan Operasional', 'brand' => 'Daihatsu Grandmax (Mobil)', 'location' => 'Parkiran', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'MTP-KND', 'name' => 'Daihatsu Grandmax Pickup', 'subtitle' => 'Kendaraan Operasional', 'brand' => 'Daihatsu Grandmax', 'location' => 'Parkiran', 'qty' => 1, 'number_single' => false],

            // Outdoor (4 unit)
            ['prefix' => 'MTP-OUT', 'name' => 'Mesin Digital Printing Outdoor', 'subtitle' => 'Mesin Printing Outdoor', 'brand' => 'Times Seiko 510', 'location' => 'Outdoor', 'qty' => 1],
            ['prefix' => 'MTP-OUT', 'name' => 'Mesin Digital Printing Outdoor', 'subtitle' => 'Mesin Printing Outdoor', 'brand' => 'Splash Konica 512i', 'location' => 'Outdoor', 'qty' => 3],

            // Indoor (3 unit)
            ['prefix' => 'MTP-IND', 'name' => 'Mesin Digital Printing Indoor', 'subtitle' => 'Mesin Printing Indoor', 'brand' => 'Splash', 'location' => 'Indoor', 'qty' => 3],

            // Multimedia (8 unit)
            ['prefix' => 'MTP-MLT', 'name' => 'Mesin Printing Docu', 'subtitle' => 'Mesin Printing Docu', 'brand' => 'Fuji Xerox', 'location' => 'Multimedia', 'qty' => 3],
            ['prefix' => 'MTP-MLT', 'name' => 'Mesin Printing DTF', 'subtitle' => 'Mesin Printing DTF', 'brand' => 'Times', 'location' => 'Multimedia', 'qty' => 2],
            ['prefix' => 'MTP-MLT', 'name' => 'Mesin Printing UV', 'subtitle' => 'Mesin Printing UV', 'brand' => 'Times', 'location' => 'Multimedia', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'MTP-MLT', 'name' => 'Mesin CNC Plasma', 'subtitle' => 'Mesin CNC Plasma', 'brand' => 'Denkai', 'location' => 'Multimedia', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'MTP-MLT', 'name' => 'Mesin CNC Router', 'subtitle' => 'Mesin CNC Router', 'brand' => 'Denkai', 'location' => 'Multimedia', 'qty' => 1, 'number_single' => false],

            // Desain (17 unit)
            ['prefix' => 'MTP-DSN', 'name' => 'Komputer (PC)', 'subtitle' => 'Komputer Desain', 'brand' => null, 'location' => 'Desain', 'qty' => 17],

            // Admin (8 unit)
            ['prefix' => 'MTP-ADM', 'name' => 'Komputer (PC)', 'subtitle' => 'Komputer Admin', 'brand' => null, 'location' => 'Admin', 'qty' => 8],
        ]);

        // 4. Data Aset Asli — Cabang Banjarmasin (24 unit)
        $this->seedBranchAssets($bjm, [
            // Admin (2 unit)
            ['prefix' => 'BJM-ADM', 'name' => 'Monitor PC', 'subtitle' => 'Monitor Admin', 'brand' => 'Asus', 'location' => 'Admin', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJM-ADM', 'name' => 'Komputer (PC)', 'subtitle' => 'Komputer Admin', 'brand' => null, 'location' => 'Admin', 'qty' => 1, 'number_single' => false],

            // Desain (8 unit)
            ['prefix' => 'BJM-DSN', 'name' => 'Printer Inkjet', 'subtitle' => 'Printer Desain', 'brand' => 'Epson', 'location' => 'Desain', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJM-DSN', 'name' => 'Monitor PC', 'subtitle' => 'Monitor Desain', 'brand' => 'Samsung', 'location' => 'Desain', 'qty' => 1],
            ['prefix' => 'BJM-DSN', 'name' => 'Monitor PC', 'subtitle' => 'Monitor Desain', 'brand' => 'LG', 'location' => 'Desain', 'qty' => 2],
            ['prefix' => 'BJM-DSN', 'name' => 'Komputer (PC)', 'subtitle' => 'Komputer Desain', 'brand' => null, 'location' => 'Desain', 'qty' => 3],
            ['prefix' => 'BJM-DSN', 'name' => 'AC (Pendingin Ruangan)', 'subtitle' => 'Pendingin Ruangan (AC)', 'brand' => 'Sharp', 'location' => 'Desain', 'qty' => 1, 'number_single' => false],

            // Outdoor (7 unit)
            ['prefix' => 'BJM-OUT', 'name' => 'Mesin Digital Printing Outdoor (3,2m)', 'subtitle' => 'Mesin Printing Outdoor', 'brand' => null, 'location' => 'Outdoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJM-OUT', 'name' => 'Mesin Seaming / Lem Lipat Banner Otomatis', 'subtitle' => 'Mesin Seaming Banner', 'brand' => null, 'location' => 'Outdoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJM-OUT', 'name' => 'Alat Press Mata Ayam / Eyelet Spanduk', 'subtitle' => 'Alat Press Mata Ayam', 'brand' => null, 'location' => 'Outdoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJM-OUT', 'name' => 'Kipas Angin Berdiri (Stand Fan)', 'subtitle' => 'Kipas Angin Outdoor', 'brand' => 'Cosmos', 'location' => 'Outdoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJM-OUT', 'name' => 'Komputer (PC) & Monitor Operator', 'subtitle' => 'Komputer Operator Outdoor', 'brand' => 'Monitor Dell', 'location' => 'Outdoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJM-OUT', 'name' => 'Stabilizer Listrik (Stavolt)', 'subtitle' => 'Stabilizer Listrik', 'brand' => null, 'location' => 'Outdoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJM-OUT', 'name' => 'AC (Pendingin Ruangan)', 'subtitle' => 'Pendingin Ruangan (AC)', 'brand' => 'Daikin (AC 1)', 'location' => 'Outdoor', 'qty' => 1, 'number_single' => false],

            // Ruangan Mbak Nia (5 unit)
            ['prefix' => 'BJM-RMN', 'name' => 'AC (Pendingin Ruangan)', 'subtitle' => 'Pendingin Ruangan (AC)', 'brand' => 'Sharp', 'location' => 'Ruangan Mbak Nia', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJM-RMN', 'name' => 'Printer Inkjet (Tangki Infus)', 'subtitle' => 'Printer Infus', 'brand' => 'Canon PIXMA G1010 / G2010', 'location' => 'Ruangan Mbak Nia', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJM-RMN', 'name' => 'Printer Inkjet Multifungsi (Infus Modif)', 'subtitle' => 'Printer Multifungsi', 'brand' => 'Brother MFC-J200', 'location' => 'Ruangan Mbak Nia', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJM-RMN', 'name' => 'Genset (Generator Set)', 'subtitle' => 'Generator Set (Genset)', 'brand' => 'Shark (Beroda & Electric Starter)', 'location' => 'Ruangan Mbak Nia', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJM-RMN', 'name' => 'Stabilizer Listrik (Stavolt)', 'subtitle' => 'Stabilizer Listrik', 'brand' => 'Analog (di belakang genset)', 'location' => 'Ruangan Mbak Nia', 'qty' => 1, 'number_single' => false],

            // Indoor / Produksi & Indoor (2 unit)
            ['prefix' => 'BJM-IND', 'name' => 'Mesin Fotokopi & Printer Warna A3', 'subtitle' => 'Mesin Fotokopi & Printer A3', 'brand' => 'Fuji Xerox ApeosPort-VII C3373', 'location' => 'Indoor / Produksi', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'BJM-IND', 'name' => 'Monitor PC', 'subtitle' => 'Monitor Indoor', 'brand' => 'LG', 'location' => 'Indoor', 'qty' => 1, 'number_single' => false],
        ]);

        // 5. Data Aset Asli — Cabang Liang Anggang (15 unit)
        $this->seedBranchAssets($lag, [
            // Desain (4 unit)
            ['prefix' => 'LAG-DSN', 'name' => 'Komputer (PC) & Monitor', 'subtitle' => 'Komputer Desain', 'brand' => 'Monitor Dahua (Keyboard Mekanikal)', 'location' => 'Desain', 'qty' => 1],
            ['prefix' => 'LAG-DSN', 'name' => 'Komputer (PC) & Monitor', 'subtitle' => 'Komputer Desain', 'brand' => 'Monitor LG — i3-3220 / RAM 8 GB / GT 730 / SSD 256 GB + HDD 1 TB', 'location' => 'Desain', 'qty' => 1],
            ['prefix' => 'LAG-DSN', 'name' => 'Komputer (PC) & Monitor', 'subtitle' => 'Komputer Desain', 'brand' => 'Monitor Philips — i5-2400 / RAM 8 GB / Win 10 Pro', 'location' => 'Desain', 'qty' => 1],
            ['prefix' => 'LAG-DSN', 'name' => 'AC (Pendingin Ruangan)', 'subtitle' => 'Pendingin Ruangan (AC)', 'brand' => 'Sharp (LED Display)', 'location' => 'Desain', 'qty' => 1, 'number_single' => false],

            // Admin (2 unit)
            ['prefix' => 'LAG-ADM', 'name' => 'Komputer (PC)', 'subtitle' => 'Komputer Admin', 'brand' => 'Vurrion / Warro', 'location' => 'Admin', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'LAG-ADM', 'name' => 'Printer Inkjet Multifungsi (Print, Scan, Copy)', 'subtitle' => 'Printer Multifungsi Admin', 'brand' => 'Epson L360', 'location' => 'Admin', 'qty' => 1, 'number_single' => false],

            // Desain & Administrasi (1 unit)
            ['prefix' => 'LAG-DSA', 'name' => 'AC (Pendingin Ruangan)', 'subtitle' => 'Pendingin Ruangan (AC)', 'brand' => 'LG', 'location' => 'Desain & Administrasi', 'qty' => 1, 'number_single' => false],

            // Outdoor (8 unit)
            ['prefix' => 'LAG-OUT', 'name' => 'Mesin Digital Printing Outdoor (3,2m)', 'subtitle' => 'Mesin Printing Outdoor', 'brand' => 'TAIMES', 'location' => 'Outdoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'LAG-OUT', 'name' => 'Mesin Seaming / Lem Lipat Banner Otomatis', 'subtitle' => 'Mesin Seaming Banner', 'brand' => null, 'location' => 'Outdoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'LAG-OUT', 'name' => 'Alat Press Mata Ayam / Eyelet Spanduk', 'subtitle' => 'Alat Press Mata Ayam', 'brand' => null, 'location' => 'Outdoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'LAG-OUT', 'name' => 'Komputer (PC) & Monitor Operator', 'subtitle' => 'Komputer Operator Outdoor', 'brand' => 'Monitor LG', 'location' => 'Outdoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'LAG-OUT', 'name' => 'Blower / Kipas Pengering Spanduk', 'subtitle' => 'Blower Pengering Spanduk', 'brand' => null, 'location' => 'Outdoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'LAG-OUT', 'name' => 'Kipas Angin Berdiri (Stand Fan)', 'subtitle' => 'Kipas Angin Outdoor', 'brand' => 'Cosmos', 'location' => 'Outdoor', 'qty' => 1, 'number_single' => false],
            ['prefix' => 'LAG-OUT', 'name' => 'AC (Pendingin Ruangan)', 'subtitle' => 'Pendingin Ruangan (AC)', 'brand' => 'Sharp', 'location' => 'Outdoor', 'qty' => 2],
        ]);

        // 6. 1 Akun Admin Pusat (Semua Cabang)
        User::firstOrCreate(
            ['email' => 'superadmin@perusahaan.co.id'],
            [
                'name' => 'Admin Pusat',
                'nik' => 'SA-2026-001',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'device_id' => 'dev-sa-001',
                'is_active' => true,
                'division' => 'Admin Pemeliharaan Alat',
                'branch_id' => null,
            ]
        );

        // 5. 4 Akun Teknisi (1 Akun untuk Setiap Cabang)
        $technicians = [
            [
                'email' => 'teknisi.banjarbaru@perusahaan.co.id',
                'name' => 'Teknisi Banjarbaru',
                'nik' => 'TEK-BJB-001',
                'device_id' => 'dev-tek-bjb',
                'division' => 'Teknisi Cabang Banjarbaru',
                'branch_id' => $bjb->id,
            ],
            [
                'email' => 'teknisi.banjarmasin@perusahaan.co.id',
                'name' => 'Teknisi Banjarmasin',
                'nik' => 'TEK-BJM-001',
                'device_id' => 'dev-tek-bjm',
                'division' => 'Teknisi Cabang Banjarmasin',
                'branch_id' => $bjm->id,
            ],
            [
                'email' => 'teknisi.martapura@perusahaan.co.id',
                'name' => 'Teknisi Martapura',
                'nik' => 'TEK-MTP-001',
                'device_id' => 'dev-tek-mtp',
                'division' => 'Teknisi Cabang Martapura',
                'branch_id' => $mtp->id,
            ],
            [
                'email' => 'teknisi.lianganggang@perusahaan.co.id',
                'name' => 'Teknisi Liang Anggang',
                'nik' => 'TEK-LAG-001',
                'device_id' => 'dev-tek-lag',
                'division' => 'Teknisi Cabang Liang Anggang',
                'branch_id' => $lag->id,
            ],
        ];

        foreach ($technicians as $tech) {
            User::updateOrCreate(
                ['email' => $tech['email']],
                [
                    'name' => $tech['name'],
                    'nik' => $tech['nik'],
                    'password' => Hash::make('password'),
                    'role' => 'teknisi',
                    'device_id' => $tech['device_id'],
                    'is_active' => true,
                    'division' => $tech['division'],
                    'branch_id' => $tech['branch_id'],
                ]
            );
        }
    }

    /**
     * @param  list<array{prefix: string, name: string, subtitle: string, brand: ?string, location: string, qty: int, number_single?: bool}>  $items
     */
    private function seedBranchAssets(Branch $branch, array $items): void
    {
        $prefixCounters = [];
        $nameCounters = [];

        foreach ($items as $item) {
            $prefix = $item['prefix'];
            $baseName = $item['name'];
            $qty = $item['qty'];
            $numberSingle = $item['number_single'] ?? true;

            for ($i = 1; $i <= $qty; $i++) {
                $prefixCounters[$prefix] = ($prefixCounters[$prefix] ?? 0) + 1;
                $code = sprintf('%s-%03d', $prefix, $prefixCounters[$prefix]);

                $nameKey = $item['location'].'|'.$baseName;
                $nameCounters[$nameKey] = ($nameCounters[$nameKey] ?? 0) + 1;
                $unitIndex = $nameCounters[$nameKey];

                $displayName = ($qty === 1 && $unitIndex === 1 && ! $numberSingle)
                    ? $baseName
                    : sprintf('%s %02d', $baseName, $unitIndex);

                Asset::updateOrCreate(
                    ['code' => $code],
                    [
                        'branch_id' => $branch->id,
                        'name' => $displayName,
                        'subtitle' => $item['subtitle'],
                        'location' => $item['location'],
                        'brand' => $item['brand'],
                        'status' => 'normal',
                        'description' => null,
                    ]
                );
            }
        }
    }
}
