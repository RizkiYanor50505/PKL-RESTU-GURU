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
        $bjb = Branch::updateOrCreate(
            ['code' => 'BJB'],
            [
                'name' => 'Cabang Banjarbaru',
                'city' => 'Banjarbaru',
                'address' => 'Jl. A. Yani Km. 34 No. 12, Loktabat Utara',
                'phone' => null,
                'manager_name' => 'Eddy Syarwani',
            ]
        );

        $bjm = Branch::updateOrCreate(
            ['code' => 'BJM'],
            [
                'name' => 'Cabang Banjarmasin',
                'city' => 'Banjarmasin',
                'address' => 'Jl. Brigjend H. Hasan Basry No. 88, Kayu Tangi',
                'phone' => null,
                'manager_name' => 'Handoko Atmo Sudiyarsana',
            ]
        );

        $mtp = Branch::updateOrCreate(
            ['code' => 'MTP'],
            [
                'name' => 'Cabang Martapura',
                'city' => 'Martapura',
                'address' => 'Jl. A. Yani No. 45, Cindai Alus',
                'phone' => null,
                'manager_name' => 'Ahmad Mujahid',
            ]
        );

        $lag = Branch::updateOrCreate(
            ['code' => 'LAG'],
            [
                'name' => 'Cabang Liang Anggang',
                'city' => 'Banjarbaru',
                'address' => 'Jl. Jurusan Pelaihari Km. 20, Liang Anggang',
                'phone' => null,
                'manager_name' => "Jum'ati Normila",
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

        // 6. Data 58 Akun Asli dari DAFTAR AKUN & KATA SANDI RGP PORTAL.xlsx
        //    (4 Super Admin, 4 Manajer/Supervisor cabang, 4 Teknisi cabang, 49 Karyawan, 1 Akun Uji Coba)
        $branchMap = [
            'BJB' => $bjb->id,
            'MTP' => $mtp->id,
            'LAG' => $lag->id,
            'BJM' => $bjm->id,
        ];

        $accounts = [
            // Akun Khusus Teknisi Setiap Cabang (4 akun: 1 Teknisi per cabang, terkunci di cabangnya masing-masing)
            ['nik' => 'TEK-BJB-01', 'name' => 'Teknisi Banjarbaru', 'email' => 'teknisi.banjarbaru@restuguru.co.id', 'role' => 'teknisi', 'code' => 'BJB', 'division' => 'Teknisi Cabang Banjarbaru'],
            ['nik' => 'TEK-BJM-01', 'name' => 'Teknisi Banjarmasin', 'email' => 'teknisi.banjarmasin@restuguru.co.id', 'role' => 'teknisi', 'code' => 'BJM', 'division' => 'Teknisi Cabang Banjarmasin'],
            ['nik' => 'TEK-MTP-01', 'name' => 'Teknisi Martapura', 'email' => 'teknisi.martapura@restuguru.co.id', 'role' => 'teknisi', 'code' => 'MTP', 'division' => 'Teknisi Cabang Martapura'],
            ['nik' => 'TEK-LAG-01', 'name' => 'Teknisi Liang Anggang', 'email' => 'teknisi.lianganggang@restuguru.co.id', 'role' => 'teknisi', 'code' => 'LAG', 'division' => 'Teknisi Cabang Liang Anggang'],

            // Cabang Banjarbaru (20 akun: 1 Manajer + 19 Karyawan)
            ['nik' => 'K0032RG11', 'name' => 'Eddy Syarwani', 'email' => 'eddy.syarwani@restuguru.co.id', 'role' => 'manajer', 'code' => 'BJB', 'division' => 'Supervisor'],
            ['nik' => 'K0041RG17', 'name' => 'Abdul Aziz', 'email' => 'abdul.aziz@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Op Outdoor'],
            ['nik' => 'K0234RG26', 'name' => "Ahmad Rifa'i Raqib", 'email' => 'ahmad.rifai.raqib@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Desainer'],
            ['nik' => 'K0207RG24', 'name' => 'Ahmad Zaini', 'email' => 'ahmad.zaini@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Ass Op Outdoor'],
            ['nik' => 'K0109RG22', 'name' => 'Aya Shofia', 'email' => 'aya.shofia@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Admin'],
            ['nik' => 'K0009RG14', 'name' => 'Dina Noviana', 'email' => 'dina.noviana@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Admin'],
            ['nik' => 'K0052RG15', 'name' => 'Gusti Aditya Rakhman', 'email' => 'gusti.aditya.rakhman@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Multigrafika'],
            ['nik' => 'K0068RG13', 'name' => 'Junaidi Malik', 'email' => 'junaidi.malik@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Op Handycraft'],
            ['nik' => 'K0126RG23', 'name' => 'M Fajar Irwanda', 'email' => 'm.fajar.irwanda@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Desainer'],
            ['nik' => 'K0056RG20', 'name' => 'M Rahman', 'email' => 'm.rahman@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Multigrafika'],
            ['nik' => 'K0065RG15', 'name' => 'M Rifian Noor', 'email' => 'm.rifian.noor@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Driver'],
            ['nik' => 'K0066RG17', 'name' => 'M Tovan Fernadi', 'email' => 'm.tovan.fernadi@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Driver'],
            ['nik' => 'K0211RG24', 'name' => 'M. Ali Yusni', 'email' => 'm.ali.yusni@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Desainer'],
            ['nik' => 'K0043RG19', 'name' => 'Muhammad Fathul Mubin', 'email' => 'muhammad.fathul.mubin@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Op Indoor'],
            ['nik' => 'K0108RG22', 'name' => 'Muhammad Nasrudin', 'email' => 'muhammad.nasrudin@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Ass Op Outdoor'],
            ['nik' => 'K0208RG24', 'name' => 'Nur Syifa', 'email' => 'nur.syifa@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Desainer'],
            ['nik' => 'K0076RG17', 'name' => 'Ramadhani', 'email' => 'ramadhani@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Ass Op Outdoor'],
            ['nik' => 'K0227RG26', 'name' => 'Rifqi Nazih', 'email' => 'rifqi.nazih@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Desainer'],
            ['nik' => 'K0223RG25', 'name' => 'Riky Ridho', 'email' => 'riky.ridho@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Desainer'],
            ['nik' => 'K0017RG19', 'name' => 'Yeni Dwi Wulansari', 'email' => 'yeni.dwi.wulansari@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJB', 'division' => 'Admin'],

            // Cabang Martapura (21 akun: 4 Super Admin + 1 Manajer + 16 Karyawan)
            ['nik' => 'K0089RG21', 'name' => 'Hairil Anwar', 'email' => 'hairil.anwar@restuguru.co.id', 'role' => 'super_admin', 'code' => 'MTP', 'division' => 'Manager'],
            ['nik' => 'K0003RG16', 'name' => 'Irma Dyah Saniscara', 'email' => 'irma.dyah.saniscara@restuguru.co.id', 'role' => 'super_admin', 'code' => 'MTP', 'division' => 'Admin'],
            ['nik' => 'K0005RG19', 'name' => 'Nor Aisyah', 'email' => 'nor.aisyah@restuguru.co.id', 'role' => 'super_admin', 'code' => 'MTP', 'division' => 'Admin'],
            ['nik' => 'K0215RG25', 'name' => 'Yuliat Ananda', 'email' => 'yuliat.ananda@restuguru.co.id', 'role' => 'super_admin', 'code' => 'MTP', 'division' => 'Gudang'],
            ['nik' => 'K0021RG14', 'name' => 'Ahmad Mujahid', 'email' => 'ahmad.mujahid@restuguru.co.id', 'role' => 'manajer', 'code' => 'MTP', 'division' => 'Supervisor'],
            ['nik' => 'K0214RG25', 'name' => "Alif Rizki Sya'ban", 'email' => 'alif.rizki.syaban@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Desainer'],
            ['nik' => 'K0219RG25', 'name' => 'Bustomi', 'email' => 'bustomi@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Multigrafika'],
            ['nik' => 'K0100RG21', 'name' => 'Dini Rahman', 'email' => 'dini.rahman@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Desainer'],
            ['nik' => 'K0200RG24', 'name' => 'Egy Dinda Wulandari', 'email' => 'egy.dinda.wulandari@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Admin'],
            ['nik' => 'K0107RG22', 'name' => 'Firdaus', 'email' => 'firdaus@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Ass Op Outdoor'],
            ['nik' => 'K0221RG25', 'name' => 'Indah Lestari', 'email' => 'indah.lestari@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Desainer'],
            ['nik' => 'K0093RG21', 'name' => 'Mahmud', 'email' => 'mahmud@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Desainer'],
            ['nik' => 'K0069RG17', 'name' => 'Muhammad Akbar', 'email' => 'muhammad.akbar@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Op Outdoor'],
            ['nik' => 'K0220RG25', 'name' => 'Muhammad Fadil', 'email' => 'muhammad.fadil@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Ass Op Outdoor'],
            ['nik' => 'K0123RG23', 'name' => 'Muhammad Nofal', 'email' => 'muhammad.nofal@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Multigrafika'],
            ['nik' => 'K0075RG14', 'name' => 'Muhammad Riezky', 'email' => 'muhammad.riezky@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Op Indoor'],
            ['nik' => 'K0212RG25', 'name' => 'Muhammad Sayuti Aditia', 'email' => 'muhammad.sayuti.aditia@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Desainer'],
            ['nik' => 'K0120RG23', 'name' => 'Nazwah Fahiroh', 'email' => 'nazwah.fahiroh@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Desainer'],
            ['nik' => 'K0121RG23', 'name' => 'Rizky Mahdini', 'email' => 'rizky.mahdini@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Admin'],
            ['nik' => 'K0048RG10', 'name' => "Sam'anuddin", 'email' => 'samanuddin@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Op Outdoor'],
            ['nik' => 'K0232RG26', 'name' => 'Siti Saidah', 'email' => 'siti.saidah@restuguru.co.id', 'role' => 'karyawan', 'code' => 'MTP', 'division' => 'Admin'],

            // Cabang Liang Anggang (4 akun: 1 Manajer + 3 Karyawan)
            ['nik' => 'K0098RG21', 'name' => "Jum'ati Normila", 'email' => 'jumati.normila@restuguru.co.id', 'role' => 'manajer', 'code' => 'LAG', 'division' => 'Supervisor'],
            ['nik' => 'K0047RG10', 'name' => 'Budi', 'email' => 'budi@restuguru.co.id', 'role' => 'karyawan', 'code' => 'LAG', 'division' => 'Op Outdoor'],
            ['nik' => 'K0110RG23', 'name' => 'Darian Ramadhan', 'email' => 'darian.ramadhan@restuguru.co.id', 'role' => 'karyawan', 'code' => 'LAG', 'division' => 'Desainer'],
            ['nik' => 'K0031RG18', 'name' => 'Siti Fairuz Khalilah', 'email' => 'siti.fairuz.khalilah@restuguru.co.id', 'role' => 'karyawan', 'code' => 'LAG', 'division' => 'Admin'],

            // Cabang Banjarmasin (13 akun: 1 Manajer + 11 Karyawan + 1 Akun Uji Coba)
            ['nik' => 'K0209RG24', 'name' => 'Handoko Atmo Sudiyarsana', 'email' => 'handoko.atmo.sudiyarsana@restuguru.co.id', 'role' => 'manajer', 'code' => 'BJM', 'division' => 'Supervisor'],
            ['nik' => 'K0205RG24', 'name' => 'Afdila Hidayah', 'email' => 'afdila.hidayah@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'Admin'],
            ['nik' => 'K0028RG18', 'name' => 'Jauhar Rabbani', 'email' => 'jauhar.rabbani@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'Desainer'],
            ['nik' => 'K0046RG15', 'name' => 'M Husaini', 'email' => 'm.husaini@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'Op Indoor'],
            ['nik' => 'K0236RG26', 'name' => 'Monica Frilia', 'email' => 'monica.frilia@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'Desainer'],
            ['nik' => 'K0237RG26', 'name' => 'Muhammad Ikram Alfarabi', 'email' => 'muhammad.ikram.alfarabi@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'Ass Op Outdoor'],
            ['nik' => 'K0092RG21', 'name' => 'Muhammad Iqbal', 'email' => 'muhammad.iqbal@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'Desainer'],
            ['nik' => 'K0233RG26', 'name' => 'Normeilita Azhiza Abidin', 'email' => 'normeilita.azhiza.abidin@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'Admin'],
            ['nik' => 'K0203RG24', 'name' => 'Nur Lisdasifa', 'email' => 'nur.lisdasifa@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'Desainer'],
            ['nik' => 'K0044RG19', 'name' => 'Rahmatillah', 'email' => 'rahmatillah@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'Op Outdoor'],
            ['nik' => 'K0045RG12', 'name' => 'Syahruji', 'email' => 'syahruji@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'Op Outdoor'],
            ['nik' => 'K0073RG19', 'name' => 'Taufik Rahman', 'email' => 'taufik.rahman@restuguru.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'Ass Op Outdoor'],
            ['nik' => 'PKL-2026-081', 'name' => 'Ahmad Fauzi', 'email' => 'ahmad.fauzi@perusahaan.co.id', 'role' => 'karyawan', 'code' => 'BJM', 'division' => 'IT Development'],
        ];

        $defaultPassword = Hash::make('password');

        foreach ($accounts as $acc) {
            User::updateOrCreate(
                ['email' => $acc['email']],
                [
                    'name' => $acc['name'],
                    'nik' => $acc['nik'],
                    'password' => $defaultPassword,
                    'role' => $acc['role'],
                    'device_id' => 'dev-'.strtolower($acc['nik']),
                    'is_active' => true,
                    'division' => $acc['division'],
                    'branch_id' => $branchMap[$acc['code']],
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
