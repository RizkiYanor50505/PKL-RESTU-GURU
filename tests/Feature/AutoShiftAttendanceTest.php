<?php

namespace Tests\Feature;

use App\Models\Lokasi;
use App\Models\Presensi;
use App\Models\Shift;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AutoShiftAttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_morning_check_in_auto_assigns_day_shift_and_checks_out_from_17(): void
    {
        [$lokasi, $user] = $this->seedBranchAndEmployee();
        $session = $this->sessionFor($user, $lokasi);

        Carbon::setTestNow(Carbon::create(2026, 12, 26, 9, 55, 0, config('attendance.timezone', 'Asia/Jakarta')));

        $this->withSession($session)
            ->postJson(route('karyawan.scan.verify'), $this->validPayload($lokasi))
            ->assertOk()
            ->assertJson([
                'success' => true,
                'type' => 'masuk',
                'shift_name' => 'Shift Siang',
                'status' => Presensi::STATUS_LATE,
                'late_minutes' => 55,
            ]);

        $record = Presensi::where('nik', $user->nik)->firstOrFail();
        $this->assertSame('Shift Pagi', Shift::find($record->shift_id)?->nama_shift);

        Carbon::setTestNow(Carbon::create(2026, 12, 26, 16, 45, 0, config('attendance.timezone', 'Asia/Jakarta')));
        $this->withSession($session)
            ->postJson(route('karyawan.scan.verify'), $this->validPayload($lokasi))
            ->assertStatus(422)
            ->assertJson(['success' => false, 'layer' => 7]);

        Carbon::setTestNow(Carbon::create(2026, 12, 26, 17, 5, 0, config('attendance.timezone', 'Asia/Jakarta')));
        $this->withSession($session)
            ->postJson(route('karyawan.scan.verify'), $this->validPayload($lokasi))
            ->assertOk()
            ->assertJson(['success' => true, 'type' => 'pulang', 'shift_name' => 'Shift Siang']);
    }

    public function test_day_shift_check_in_at_09_10_is_on_time(): void
    {
        [$lokasi, $user] = $this->seedBranchAndEmployee();
        $session = $this->sessionFor($user, $lokasi);

        Carbon::setTestNow(Carbon::create(2026, 12, 26, 9, 10, 0, config('attendance.timezone', 'Asia/Jakarta')));

        $this->withSession($session)
            ->postJson(route('karyawan.scan.verify'), $this->validPayload($lokasi))
            ->assertOk()
            ->assertJson([
                'success' => true,
                'shift_name' => 'Shift Siang',
                'status' => Presensi::STATUS_ON_TIME,
                'late_minutes' => 0,
            ]);
    }

    public function test_evening_check_in_auto_assigns_night_shift_and_checks_out_from_21(): void
    {
        [$lokasi, $user] = $this->seedBranchAndEmployee();
        $session = $this->sessionFor($user, $lokasi);

        Carbon::setTestNow(Carbon::create(2026, 12, 26, 17, 5, 0, config('attendance.timezone', 'Asia/Jakarta')));

        $this->withSession($session)
            ->postJson(route('karyawan.scan.verify'), $this->validPayload($lokasi))
            ->assertOk()
            ->assertJson([
                'success' => true,
                'type' => 'masuk',
                'shift_name' => 'Shift Malam',
                'status' => Presensi::STATUS_ON_TIME,
                'late_minutes' => 0,
            ]);

        $record = Presensi::where('nik', $user->nik)->firstOrFail();
        $this->assertSame('Shift Malam', Shift::find($record->shift_id)?->nama_shift);

        Carbon::setTestNow(Carbon::create(2026, 12, 26, 20, 45, 0, config('attendance.timezone', 'Asia/Jakarta')));
        $this->withSession($session)
            ->postJson(route('karyawan.scan.verify'), $this->validPayload($lokasi))
            ->assertStatus(422)
            ->assertJson(['success' => false, 'layer' => 7]);

        Carbon::setTestNow(Carbon::create(2026, 12, 26, 21, 5, 0, config('attendance.timezone', 'Asia/Jakarta')));
        $this->withSession($session)
            ->postJson(route('karyawan.scan.verify'), $this->validPayload($lokasi))
            ->assertOk()
            ->assertJson(['success' => true, 'type' => 'pulang', 'shift_name' => 'Shift Malam']);
    }

    public function test_night_shift_late_minutes_are_calculated_from_17_after_tolerance(): void
    {
        [$lokasi, $user] = $this->seedBranchAndEmployee();
        $session = $this->sessionFor($user, $lokasi);

        Carbon::setTestNow(Carbon::create(2026, 12, 26, 17, 30, 0, config('attendance.timezone', 'Asia/Jakarta')));

        $this->withSession($session)
            ->postJson(route('karyawan.scan.verify'), $this->validPayload($lokasi))
            ->assertOk()
            ->assertJson([
                'success' => true,
                'shift_name' => 'Shift Malam',
                'status' => Presensi::STATUS_LATE,
                'late_minutes' => 30,
            ]);
    }

    /**
     * @return array{0: Lokasi, 1: User}
     */
    private function seedBranchAndEmployee(): array
    {
        $lokasi = Lokasi::create([
            'kode_cabang' => 'BJB',
            'nama_lokasi' => 'Cabang Banjarbaru',
            'latitude' => -3.4424391,
            'longitude' => 114.8328872,
            'radius_meters' => 100,
            'qr_token' => 'LOC-BJB-SHIFT',
            'allowed_ips' => ['127.0.0.1'],
            'qr_rotated_at' => now(),
        ]);

        $user = User::factory()->create([
            'lokasi_id' => $lokasi->id,
        ]);

        return [$lokasi, $user];
    }

    /**
     * @return array{qr_token: string, latitude: float, longitude: float, accuracy: int}
     */
    private function validPayload(Lokasi $lokasi): array
    {
        return [
            'qr_token' => $lokasi->qr_token,
            'latitude' => $lokasi->latitude,
            'longitude' => $lokasi->longitude,
            'accuracy' => 10,
        ];
    }

    /**
     * @return array{auth_role: string, auth_user: array<string, mixed>}
     */
    private function sessionFor(User $user, Lokasi $lokasi): array
    {
        return [
            'auth_role' => 'karyawan',
            'auth_user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'nik' => $user->nik,
                'division' => $user->division,
                'lokasi_id' => $lokasi->id,
                'branch_name' => $lokasi->nama_lokasi,
                'role_label' => 'Karyawan',
            ],
        ];
    }
}
