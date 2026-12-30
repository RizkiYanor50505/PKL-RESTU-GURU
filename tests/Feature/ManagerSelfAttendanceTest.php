<?php

namespace Tests\Feature;

use App\Models\Lokasi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManagerSelfAttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::create(2026, 12, 26, 7, 50, 0, config('attendance.timezone', 'Asia/Jakarta')));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_manajer_can_scan_view_history_and_appear_in_branch_recap(): void
    {
        $lokasi = Lokasi::create([
            'kode_cabang' => 'BJB',
            'nama_lokasi' => 'Cabang Banjarbaru',
            'latitude' => -3.4424391,
            'longitude' => 114.8328872,
            'radius_meters' => 100,
            'qr_token' => 'LOC-BJB-TEST',
            'allowed_ips' => ['127.0.0.1'],
            'qr_rotated_at' => now(),
        ]);

        $manager = User::factory()->create([
            'name' => 'Eddy Syarwani',
            'nik' => 'K0032RG11',
            'role' => 'supervisor',
            'division' => 'Supervisor',
            'lokasi_id' => $lokasi->id,
        ]);

        $session = $this->sessionFor($manager, 'supervisor', $lokasi->nama_lokasi);

        $this->withSession($session)
            ->get(route('admin.scan'))
            ->assertOk()
            ->assertSee('\/admin\/scan\/verify', false);

        $this->withSession($session)
            ->postJson(route('admin.scan.verify'), [
                'qr_token' => 'LOC-BJB-TEST',
                'latitude' => -3.4424391,
                'longitude' => 114.8328872,
                'accuracy' => 10,
            ])
            ->assertOk()
            ->assertJson(['success' => true, 'type' => 'masuk']);

        $this->withSession($session)
            ->get(route('admin.riwayat'))
            ->assertOk()
            ->assertSee('Riwayat Kehadiran');

        $this->withSession($session)
            ->get(route('admin.rekap', ['lokasi_id' => $lokasi->id]))
            ->assertOk()
            ->assertSee('Eddy Syarwani');

        $this->withSession($session)
            ->get(route('admin.rekap.export', ['lokasi_id' => $lokasi->id]))
            ->assertOk()
            ->assertSee('Eddy Syarwani', false);
    }

    public function test_super_admin_can_scan_and_record_cuti_for_supervisor(): void
    {
        $lokasi = Lokasi::create([
            'kode_cabang' => 'MTP',
            'nama_lokasi' => 'Cabang Martapura',
            'latitude' => -3.4108621,
            'longitude' => 114.8492513,
            'radius_meters' => 100,
            'qr_token' => 'LOC-MTP-TEST',
            'allowed_ips' => ['127.0.0.1'],
            'qr_rotated_at' => now(),
        ]);

        $superAdmin = User::factory()->create([
            'name' => 'Hairil Anwar',
            'nik' => 'K0089RG21',
            'role' => 'manajement',
            'lokasi_id' => $lokasi->id,
        ]);

        $supervisor = User::factory()->create([
            'name' => 'Ahmad Mujahid',
            'nik' => 'K0021RG14',
            'role' => 'supervisor',
            'division' => 'Supervisor',
            'lokasi_id' => $lokasi->id,
        ]);

        $session = $this->sessionFor($superAdmin, 'manajement', 'Semua Cabang (Pusat)');

        $this->withSession($session)
            ->postJson(route('admin.scan.verify'), [
                'qr_token' => 'LOC-MTP-TEST',
                'latitude' => -3.4108621,
                'longitude' => 114.8492513,
                'accuracy' => 8,
            ])
            ->assertOk()
            ->assertJson(['success' => true, 'type' => 'masuk']);

        $this->withSession($session)
            ->get(route('admin.rekap', ['lokasi_id' => $lokasi->id]))
            ->assertOk()
            ->assertSee('Hairil Anwar')
            ->assertSee('Ahmad Mujahid');

        $this->withSession($session)
            ->postJson(route('admin.cuti.store'), [
                'user_id' => $supervisor->id,
                'tgl_mulai' => '2026-12-28',
                'tgl_selesai' => '2026-12-28',
                'alasan' => 'Cuti tahunan supervisor',
            ])
            ->assertStatus(201)
            ->assertJson(['success' => true]);
    }

    public function test_karyawan_cannot_access_admin_scan_route(): void
    {
        $employee = User::factory()->create();

        $this->withSession($this->sessionFor($employee, 'karyawan', 'Cabang Banjarmasin'))
            ->get(route('admin.scan'))
            ->assertRedirect(route('karyawan.dashboard'));
    }

    /**
     * @return array{auth_role: string, auth_user: array<string, mixed>}
     */
    private function sessionFor(User $user, string $role, string $branchName): array
    {
        return [
            'auth_role' => $role,
            'auth_user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'nik' => $user->nik,
                'division' => $user->division,
                'lokasi_id' => $user->lokasi_id,
                'branch_name' => $branchName,
                'role_label' => $role,
            ],
        ];
    }
}
