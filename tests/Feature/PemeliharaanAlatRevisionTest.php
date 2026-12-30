<?php

namespace Tests\Feature;

use App\Enums\AssetStatus;
use App\Models\Asset;
use App\Models\Branch;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PemeliharaanAlatRevisionTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsPortalUser(User $user): static
    {
        return $this->actingAs($user)->withSession([
            'auth_role' => $user->role,
            'auth_user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'nik' => $user->nik,
                'division' => $user->division,
            ],
        ]);
    }

    private function createBranch(string $code, string $name, string $city): Branch
    {
        return Branch::query()->create([
            'code' => $code,
            'name' => $name,
            'city' => $city,
        ]);
    }

    public function test_only_manager_and_irma_have_full_access_while_non_admin_jabatan_is_blocked(): void
    {
        $bjb = $this->createBranch('BJB', 'Cabang Banjarbaru', 'Banjarbaru');
        $mtp = $this->createBranch('MTP', 'Cabang Martapura', 'Martapura');

        $hairil = User::factory()->create([
            'name' => 'Hairil Anwar',
            'email' => 'hairil.anwar@restuguru.co.id',
            'role' => User::ROLE_SUPER_ADMIN,
            'division' => 'Manager',
            'branch_id' => $mtp->id,
            'is_active' => true,
        ]);

        $irma = User::factory()->create([
            'name' => 'Irma Dyah Saniscara',
            'email' => 'irma.dyah.saniscara@restuguru.co.id',
            'role' => User::ROLE_SUPER_ADMIN,
            'division' => 'Admin',
            'branch_id' => $mtp->id,
            'is_active' => true,
        ]);

        $supervisor = User::factory()->create([
            'name' => 'Eddy Syarwani',
            'email' => 'eddy.syarwani@restuguru.co.id',
            'role' => User::ROLE_MANAGER,
            'division' => 'Supervisor',
            'branch_id' => $bjb->id,
            'is_active' => true,
        ]);

        $gudang = User::factory()->create([
            'name' => 'Yuliat Ananda',
            'email' => 'yuliat.ananda@restuguru.co.id',
            'role' => User::ROLE_SUPER_ADMIN,
            'division' => 'Gudang',
            'branch_id' => $mtp->id,
            'is_active' => true,
        ]);

        $desainer = User::factory()->create([
            'name' => 'Nur Syifa',
            'email' => 'nur.syifa@restuguru.co.id',
            'role' => User::ROLE_EMPLOYEE,
            'division' => 'Desainer',
            'branch_id' => $bjb->id,
            'is_active' => true,
        ]);

        // Gudang dan Desainer tidak boleh mengakses modul Pemeliharaan Alat
        foreach ([$gudang, $desainer] as $blockedUser) {
            $this->actingAsPortalUser($blockedUser)
                ->getJson(route('pemeliharaanalat.dashboard'))
                ->assertForbidden();
        }

        // Hairil Anwar (Manajer), Irma Dyah Saniscara (Manajer), dan Eddy Syarwani (Supervisor) memiliki akses penuh
        // dengan label navbar masing-masing ("Manajer" vs "Supervisor") dan tanpa menu Kelola Pengguna
        $sampleAsset = Asset::query()->create([
            'branch_id' => $bjb->id,
            'code' => 'BJB-MLT-099',
            'name' => 'Mesin Uji Manajer',
            'location' => 'Multimedia',
            'status' => AssetStatus::Normal,
        ]);

        foreach ([[$hairil, 'Manajer'], [$irma, 'Manajer'], [$supervisor, 'Supervisor']] as [$manager, $expectedLabel]) {
            $this->actingAsPortalUser($manager)
                ->get(route('pemeliharaanalat.dashboard'))
                ->assertOk()
                ->assertSee($expectedLabel)
                ->assertDontSee('id="nav-users"', false);

            $this->actingAsPortalUser($manager)
                ->get('/pemeliharaanalat/users')
                ->assertNotFound();

            $this->actingAsPortalUser($manager)
                ->get(route('pemeliharaanalat.branches.create'))
                ->assertOk();

            $this->actingAsPortalUser($manager)
                ->get(route('pemeliharaanalat.assets.edit', $sampleAsset))
                ->assertOk();
        }

        // Manajer dapat mengubah dan menghapus aset
        $this->actingAsPortalUser($irma)
            ->put(route('pemeliharaanalat.assets.update', $sampleAsset), [
                'branch_id' => $bjb->id,
                'code' => 'BJB-MLT-099',
                'name' => 'Mesin Diperbarui Irma',
                'location' => 'Multimedia',
            ])
            ->assertRedirect(route('pemeliharaanalat.assets.show', $sampleAsset));

        $this->assertDatabaseHas('assets', [
            'id' => $sampleAsset->id,
            'name' => 'Mesin Diperbarui Irma',
        ]);

        $this->actingAsPortalUser($hairil)
            ->delete(route('pemeliharaanalat.assets.destroy', $sampleAsset))
            ->assertRedirect(route('pemeliharaanalat.assets.index'));

        $this->assertDatabaseMissing('assets', ['id' => $sampleAsset->id]);
    }

    public function test_admin_jabatan_can_only_add_assets_and_cannot_edit_or_delete(): void
    {
        $bjb = $this->createBranch('BJB', 'Cabang Banjarbaru', 'Banjarbaru');
        $bjm = $this->createBranch('BJM', 'Cabang Banjarmasin', 'Banjarmasin');

        $adminBjb = User::factory()->create([
            'name' => 'Aya Shofia',
            'email' => 'aya.shofia@restuguru.co.id',
            'role' => User::ROLE_EMPLOYEE,
            'division' => 'Admin',
            'branch_id' => $bjb->id,
            'is_active' => true,
        ]);

        $bjbAsset = Asset::query()->create([
            'branch_id' => $bjb->id,
            'code' => 'BJB-MLT-001',
            'name' => 'Mesin Laminating BJB',
            'location' => 'Multimedia',
            'status' => AssetStatus::Normal,
        ]);

        $bjmAsset = Asset::query()->create([
            'branch_id' => $bjm->id,
            'code' => 'BJM-OUT-001',
            'name' => 'Mesin Outdoor BJM',
            'location' => 'Outdoor',
            'status' => AssetStatus::Normal,
        ]);

        // Admin bisa membuka dashboard, melihat daftar aset, melihat tombol Tambah Aset, tapi TIDAK melihat menu Pengguna / tombol Edit & Hapus
        $this->actingAsPortalUser($adminBjb)
            ->get(route('pemeliharaanalat.dashboard'))
            ->assertOk()
            ->assertDontSee('id="nav-users"', false);

        $this->actingAsPortalUser($adminBjb)
            ->get(route('pemeliharaanalat.assets.index'))
            ->assertOk()
            ->assertSee('Tambah Aset')
            ->assertDontSee(route('pemeliharaanalat.assets.edit', $bjbAsset));

        // Halaman tambah aset terkunci ke cabang BJB & kode aset otomatis tanpa tombol manual
        $this->actingAsPortalUser($adminBjb)
            ->get(route('pemeliharaanalat.assets.create'))
            ->assertOk()
            ->assertSee('Cabang Banjarbaru (Banjarbaru)')
            ->assertSee('Terkunci sesuai penempatan cabang Anda.')
            ->assertDontSee('btn-generate-code', false)
            ->assertDontSee('Cabang Banjarmasin');

        // Admin BOLEH menambahkan aset di cabangnya sendiri (kode otomatis dari cabang & lokasi)
        $this->actingAsPortalUser($adminBjb)
            ->post(route('pemeliharaanalat.assets.store'), [
                'branch_id' => $bjb->id,
                'name' => 'Mesin Outdoor BJB',
                'location' => 'Outdoor',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('assets', [
            'branch_id' => $bjb->id,
            'code' => 'BJB-OUT-001',
        ]);

        // Admin DITOLAK menambahkan aset ke cabang lain
        $this->actingAsPortalUser($adminBjb)
            ->post(route('pemeliharaanalat.assets.store'), [
                'branch_id' => $bjm->id,
                'code' => 'BJM-OUT-002',
                'name' => 'Mesin Lintas Cabang',
                'location' => 'Outdoor',
            ])
            ->assertForbidden();

        // Admin DITOLAK mengedit, memperbarui, maupun menghapus aset (bahkan di cabangnya sendiri)
        $this->actingAsPortalUser($adminBjb)
            ->get(route('pemeliharaanalat.assets.edit', $bjbAsset))
            ->assertForbidden();

        $this->actingAsPortalUser($adminBjb)
            ->put(route('pemeliharaanalat.assets.update', $bjbAsset), [
                'branch_id' => $bjb->id,
                'code' => 'BJB-MLT-001',
                'name' => 'Diubah Admin',
                'location' => 'Multimedia',
            ])
            ->assertForbidden();

        $this->actingAsPortalUser($adminBjb)
            ->delete(route('pemeliharaanalat.assets.destroy', $bjbAsset))
            ->assertForbidden();

        // Admin juga DITOLAK mengelola cabang & ekspor CSV, dan halaman users sudah tidak ada
        $this->actingAsPortalUser($adminBjb)
            ->get(route('pemeliharaanalat.branches.create'))
            ->assertForbidden();

        $this->actingAsPortalUser($adminBjb)
            ->get('/pemeliharaanalat/users')
            ->assertNotFound();

        $this->actingAsPortalUser($adminBjb)
            ->get(route('pemeliharaanalat.maintenance.export'))
            ->assertForbidden();

        // Admin tidak boleh melihat aset cabang lain
        $this->actingAsPortalUser($adminBjb)
            ->get(route('pemeliharaanalat.assets.show', $bjmAsset))
            ->assertForbidden();
    }

    public function test_asset_code_auto_generation_follows_branch_and_location_convention(): void
    {
        $bjb = $this->createBranch('BJB', 'Cabang Banjarbaru', 'Banjarbaru');
        $mtp = $this->createBranch('MTP', 'Cabang Martapura', 'Martapura');

        $manager = User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
            'division' => 'Manager',
            'is_active' => true,
        ]);

        Asset::query()->create([
            'branch_id' => $bjb->id,
            'code' => 'BJB-MLT-015',
            'name' => 'Mesin Plong ID Card',
            'location' => 'Multimedia',
            'status' => AssetStatus::Normal,
        ]);

        Asset::query()->create([
            'branch_id' => $mtp->id,
            'code' => 'MTP-KND-003',
            'name' => 'Daihatsu Grandmax Pickup',
            'location' => 'Parkiran',
            'status' => AssetStatus::Normal,
        ]);

        $this->actingAsPortalUser($manager)
            ->getJson(route('pemeliharaanalat.assets.next-code', ['branch_id' => $bjb->id, 'location' => 'Multimedia']))
            ->assertOk()
            ->assertExactJson(['code' => 'BJB-MLT-016']);

        $this->actingAsPortalUser($manager)
            ->getJson(route('pemeliharaanalat.assets.next-code', ['branch_id' => $mtp->id, 'location' => 'Parkiran']))
            ->assertOk()
            ->assertExactJson(['code' => 'MTP-KND-004']);

        $this->actingAsPortalUser($manager)
            ->getJson(route('pemeliharaanalat.assets.next-code', ['branch_id' => $bjb->id, 'location' => 'Gudang']))
            ->assertOk()
            ->assertExactJson(['code' => 'BJB-GDG-001']);

        $this->actingAsPortalUser($manager)
            ->getJson(route('pemeliharaanalat.assets.next-code', ['branch_id' => $bjb->id]))
            ->assertOk()
            ->assertExactJson(['code' => 'BJB-GEN-001']);
    }

    public function test_dashboard_renders_safely_with_updated_title_and_asset_status_counts(): void
    {
        $branch = $this->createBranch('BJB', 'Cabang Banjarbaru', 'Banjarbaru');
        $manager = User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
            'division' => 'Manager',
            'is_active' => true,
        ]);

        Asset::query()->create([
            'branch_id' => $branch->id,
            'code' => 'BJB-GEN-001',
            'name' => 'Mesin Normal',
            'location' => 'Gudang',
            'status' => AssetStatus::Normal,
        ]);

        Asset::query()->create([
            'branch_id' => $branch->id,
            'code' => 'BJB-GEN-002',
            'name' => 'Mesin Bermasalah',
            'location' => 'Gudang',
            'status' => AssetStatus::DalamPerbaikan,
        ]);

        $this->actingAsPortalUser($manager)
            ->get(route('pemeliharaanalat.dashboard'))
            ->assertOk()
            ->assertSee('<title>Dashboard · Restu Guru Promosindo</title>', false)
            ->assertDontSee('Restu Guru Promosindo Banjarbaru')
            ->assertViewHas('stats', fn (array $stats): bool => $stats['total_assets'] === 2
                && $stats['normal_assets'] === 1
                && $stats['problem_assets'] === 1);
    }

    public function test_paginated_assets_index_uses_compact_pagination_bar(): void
    {
        $branch = $this->createBranch('BJB', 'Cabang Banjarbaru', 'Banjarbaru');
        $manager = User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
            'division' => 'Manager',
            'is_active' => true,
        ]);

        for ($i = 1; $i <= 85; $i++) {
            Asset::query()->create([
                'branch_id' => $branch->id,
                'code' => sprintf('BJB-MLT-%03d', $i),
                'name' => "Alat {$i}",
                'location' => 'Multimedia',
                'status' => AssetStatus::Normal,
            ]);
        }

        $this->actingAsPortalUser($manager)
            ->get(route('pemeliharaanalat.assets.index'))
            ->assertOk()
            ->assertSee('pagination-bar')
            ->assertSee('rgp-pagination')
            ->assertSee('Menampilkan 1–10 dari 85 aset');

        $this->actingAsPortalUser($manager)
            ->get(route('pemeliharaanalat.style'))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/css; charset=UTF-8')
            ->assertSee('.asset-picker-menu', false)
            ->assertSee('.report-search-group', false);
    }

    public function test_full_report_lifecycle_print_and_maintenance_export_work_without_errors(): void
    {
        $bjb = $this->createBranch('BJB', 'Cabang Banjarbaru', 'Banjarbaru');

        $hairil = User::factory()->create([
            'name' => 'Hairil Anwar',
            'email' => 'hairil.anwar@restuguru.co.id',
            'role' => User::ROLE_SUPER_ADMIN,
            'division' => 'Manager',
            'branch_id' => $bjb->id,
            'is_active' => true,
        ]);

        $supervisorBjb = User::factory()->create([
            'name' => 'Eddy Syarwani',
            'email' => 'eddy.syarwani@restuguru.co.id',
            'role' => User::ROLE_MANAGER,
            'division' => 'Supervisor',
            'branch_id' => $bjb->id,
            'is_active' => true,
        ]);

        $adminBjb = User::factory()->create([
            'name' => 'Aya Shofia',
            'email' => 'aya.shofia@restuguru.co.id',
            'role' => User::ROLE_EMPLOYEE,
            'division' => 'Admin',
            'branch_id' => $bjb->id,
            'is_active' => true,
        ]);

        $asset = Asset::query()->create([
            'branch_id' => $bjb->id,
            'code' => 'BJB-OUT-001',
            'name' => 'Mesin Outdoor 3,2m',
            'location' => 'Outdoor',
            'status' => AssetStatus::Normal,
        ]);

        // 1. Admin cabang membuka halaman buat laporan & mengirim laporan kendala baru
        $this->actingAsPortalUser($adminBjb)
            ->get(route('pemeliharaanalat.reports.create'))
            ->assertOk()
            ->assertSee('Penjelasan Kendala');

        $this->actingAsPortalUser($adminBjb)
            ->post(route('pemeliharaanalat.reports.store'), [
                'asset_id' => $asset->id,
                'reporter_name' => $adminBjb->name,
                'issue_description' => 'Hasil cetak bergaris pada sisi kanan banner.',
            ])
            ->assertRedirect();

        $report = Report::query()->latest('id')->firstOrFail();

        // Notifikasi database masuk ke Manajer pusat (Hairil) dan Supervisor cabang terkait (Eddy)
        $this->assertSame(1, $hairil->notifications()->count());
        $this->assertSame(1, $supervisorBjb->notifications()->count());

        // 2. Admin ditolak mengubah penanganan, cetak SPK, atau menghapus laporan
        $this->actingAsPortalUser($adminBjb)
            ->put(route('pemeliharaanalat.reports.update', $report), [
                'status' => 'selesai',
                'technician_id' => $hairil->id,
                'repair_notes' => 'Tidak boleh oleh admin',
            ])
            ->assertForbidden();

        $this->actingAsPortalUser($adminBjb)
            ->get(route('pemeliharaanalat.reports.print', $report))
            ->assertForbidden();

        $this->actingAsPortalUser($adminBjb)
            ->delete(route('pemeliharaanalat.reports.destroy', $report))
            ->assertForbidden();

        // 3. Supervisor/Manajer menangani laporan hingga selesai, mencetak SPK, dan membuka Riwayat + Ekspor CSV
        $this->actingAsPortalUser($supervisorBjb)
            ->put(route('pemeliharaanalat.reports.update', $report), [
                'status' => 'selesai',
                'technician_id' => $supervisorBjb->id,
                'repair_notes' => 'Pembersihan printhead dan kalibrasi ulang.',
                'replaced_parts' => 'Damper DX5',
                'repair_cost' => 350000,
            ])
            ->assertRedirect(route('pemeliharaanalat.reports.show', $report));

        $this->actingAsPortalUser($supervisorBjb)
            ->get(route('pemeliharaanalat.reports.show', $report))
            ->assertOk()
            ->assertSee('Penanganan Manajer');

        $this->actingAsPortalUser($supervisorBjb)
            ->get(route('pemeliharaanalat.reports.print', $report))
            ->assertOk()
            ->assertSee('Penanggung Jawab')
            ->assertSee('Supervisor')
            ->assertDontSee('Super Admin');

        $this->actingAsPortalUser($supervisorBjb)
            ->get(route('pemeliharaanalat.branches.index'))
            ->assertOk();

        $this->actingAsPortalUser($supervisorBjb)
            ->get(route('pemeliharaanalat.branches.show', $bjb))
            ->assertOk();

        $this->actingAsPortalUser($supervisorBjb)
            ->get(route('pemeliharaanalat.maintenance.index'))
            ->assertOk()
            ->assertSee('Damper DX5');

        $this->actingAsPortalUser($supervisorBjb)
            ->get(route('pemeliharaanalat.maintenance.export'))
            ->assertOk();

        // Pelapor (Admin) menerima notifikasi saat laporan selesai
        $this->assertGreaterThanOrEqual(1, $adminBjb->notifications()->count());
    }
}
