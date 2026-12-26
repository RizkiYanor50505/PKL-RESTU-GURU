<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AbsensiProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_karyawan_can_view_own_profile_and_is_redirected_from_admin_profile(): void
    {
        $user = User::factory()->create();

        $this->withSession($this->sessionFor($user, 'karyawan'))
            ->get(route('karyawan.profil'))
            ->assertOk()
            ->assertSee('Profil Akun')
            ->assertSee($user->name)
            ->assertSee('Ubah Kata Sandi');

        $this->withSession($this->sessionFor($user, 'karyawan'))
            ->get(route('admin.profil'))
            ->assertRedirect(route('karyawan.dashboard'));
    }

    public function test_manajer_can_view_own_profile_and_is_redirected_from_karyawan_profile(): void
    {
        $manager = User::factory()->manager()->create();

        $this->withSession($this->sessionFor($manager, 'manajer'))
            ->get(route('admin.profil'))
            ->assertOk()
            ->assertSee('Profil Akun')
            ->assertSee($manager->name)
            ->assertSee('Manajemen');

        $this->withSession($this->sessionFor($manager, 'manajer'))
            ->get(route('karyawan.profil'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_user_can_upload_replace_stream_and_delete_profile_photo(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $session = $this->sessionFor($user, 'karyawan');

        $firstUpload = UploadedFile::fake()->create('avatar1.jpg', 120, 'image/jpeg');
        $this->withSession($session)
            ->post(route('karyawan.profil.photo'), ['photo' => $firstUpload])
            ->assertRedirect()
            ->assertSessionHas('profile_success');

        $user->refresh();
        $firstPath = $user->profile_photo;
        $this->assertNotNull($firstPath);
        Storage::disk('local')->assertExists($firstPath);

        $this->withSession($session)
            ->get(route('karyawan.profil.photo.show'))
            ->assertOk();

        $secondUpload = UploadedFile::fake()->create('avatar2.png', 150, 'image/png');
        $this->withSession($session)
            ->post(route('karyawan.profil.photo'), ['photo' => $secondUpload])
            ->assertRedirect()
            ->assertSessionHas('profile_success');

        $user->refresh();
        $secondPath = $user->profile_photo;
        $this->assertNotNull($secondPath);
        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk('local')->assertMissing($firstPath);
        Storage::disk('local')->assertExists($secondPath);

        $this->withSession($session)
            ->delete(route('karyawan.profil.photo.delete'))
            ->assertRedirect()
            ->assertSessionHas('profile_success');

        $user->refresh();
        $this->assertNull($user->profile_photo);
        Storage::disk('local')->assertMissing($secondPath);

        $this->withSession($session)
            ->get(route('karyawan.profil.photo.show'))
            ->assertNotFound();
    }

    public function test_manajer_can_update_profile_photo_and_password(): void
    {
        Storage::fake('local');
        $manager = User::factory()->manager()->create([
            'password' => Hash::make('rahasia123'),
        ]);
        $session = $this->sessionFor($manager, 'manajer');

        $upload = UploadedFile::fake()->create('manager.png', 100, 'image/png');
        $this->withSession($session)
            ->post(route('admin.profil.photo'), ['photo' => $upload])
            ->assertRedirect()
            ->assertSessionHas('profile_success');

        $manager->refresh();
        $this->assertNotNull($manager->profile_photo);
        Storage::disk('local')->assertExists($manager->profile_photo);

        $this->withSession($session)
            ->post(route('admin.profil.password'), [
                'current_password' => 'rahasia123',
                'password' => 'baru12345',
                'password_confirmation' => 'baru12345',
            ])
            ->assertRedirect()
            ->assertSessionHas('profile_success');

        $manager->refresh();
        $this->assertTrue(Hash::check('baru12345', $manager->password));
    }

    public function test_password_update_rejects_wrong_current_password_and_confirmation_mismatch(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('sandi_lama'),
        ]);
        $session = $this->sessionFor($user, 'karyawan');

        $this->withSession($session)
            ->post(route('karyawan.profil.password'), [
                'current_password' => 'salah_nih',
                'password' => 'sandi_baru',
                'password_confirmation' => 'sandi_baru',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors(['current_password']);

        $this->withSession($session)
            ->post(route('karyawan.profil.password'), [
                'current_password' => 'sandi_lama',
                'password' => 'sandi_baru',
                'password_confirmation' => 'beda_konfirmasi',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors(['password']);

        $user->refresh();
        $this->assertTrue(Hash::check('sandi_lama', $user->password));
    }

    /**
     * @return array{auth_role: string, auth_user: array<string, mixed>}
     */
    private function sessionFor(User $user, string $role): array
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
                'branch_name' => 'Cabang Banjarmasin',
                'role_label' => $role === 'manajer' ? 'Manajemen Cabang' : 'Karyawan',
                'profile_photo' => $user->profile_photo,
            ],
        ];
    }
}
