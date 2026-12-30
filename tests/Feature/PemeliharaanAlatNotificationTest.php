<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Str;
use Tests\TestCase;

class PemeliharaanAlatNotificationTest extends TestCase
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
            ],
        ]);
    }

    private function createDatabaseNotification(User $user, ?\DateTimeInterface $createdAt = null): DatabaseNotification
    {
        $timestamp = $createdAt ?? now();

        return DatabaseNotification::query()->create([
            'id' => (string) Str::uuid(),
            'type' => 'App\\Notifications\\ReportActivityNotification',
            'notifiable_type' => User::class,
            'notifiable_id' => $user->id,
            'data' => [
                'title' => 'Laporan Baru RPT-2026-0001',
                'message' => 'AC bermasalah di Cabang Banjarbaru.',
                'url' => '/pemeliharaanalat/reports',
                'icon' => 'bi-megaphone-fill',
                'tone' => 'warning',
            ],
            'read_at' => null,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
    }

    public function test_user_can_manually_delete_single_own_notification_only(): void
    {
        $owner = User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
            'division' => 'Manager',
            'is_active' => true,
        ]);
        $otherUser = User::factory()->create([
            'role' => User::ROLE_EMPLOYEE,
            'division' => 'Admin',
            'is_active' => true,
        ]);

        $ownerNotif = $this->createDatabaseNotification($owner);
        $otherNotif = $this->createDatabaseNotification($otherUser);

        $this->actingAsPortalUser($owner)
            ->delete(route('pemeliharaanalat.notifications.destroy', $ownerNotif->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('notifications', ['id' => $ownerNotif->id]);
        $this->assertDatabaseHas('notifications', ['id' => $otherNotif->id]);

        // Pastikan user tidak bisa menghapus notifikasi milik user lain
        $this->actingAsPortalUser($owner)
            ->delete(route('pemeliharaanalat.notifications.destroy', $otherNotif->id))
            ->assertRedirect();

        $this->assertDatabaseHas('notifications', ['id' => $otherNotif->id]);
    }

    public function test_user_can_manually_delete_all_own_notifications(): void
    {
        $owner = User::factory()->create([
            'role' => User::ROLE_EMPLOYEE,
            'division' => 'Admin',
            'is_active' => true,
        ]);
        $otherUser = User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
            'division' => 'Manager',
            'is_active' => true,
        ]);

        $this->createDatabaseNotification($owner);
        $this->createDatabaseNotification($owner);
        $otherNotif = $this->createDatabaseNotification($otherUser);

        $this->actingAsPortalUser($owner)
            ->delete(route('pemeliharaanalat.notifications.destroy-all'))
            ->assertRedirect();

        $this->assertSame(0, $owner->notifications()->count());
        $this->assertDatabaseHas('notifications', ['id' => $otherNotif->id]);
    }

    public function test_prune_command_deletes_notifications_older_than_90_days(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
            'is_active' => true,
        ]);

        $expiredNotif = $this->createDatabaseNotification($user, now()->subDays(91));
        $recentNotif = $this->createDatabaseNotification($user, now()->subDays(89));

        $this->artisan('notifications:prune', ['--days' => 90])
            ->assertSuccessful();

        $this->assertDatabaseMissing('notifications', ['id' => $expiredNotif->id]);
        $this->assertDatabaseHas('notifications', ['id' => $recentNotif->id]);
    }

    public function test_navbar_displays_delete_controls_and_auto_prunes_expired_notifications(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
            'division' => 'Manager',
            'is_active' => true,
        ]);

        $expiredNotif = $this->createDatabaseNotification($user, now()->subDays(95));
        $recentNotif = $this->createDatabaseNotification($user, now()->subDays(5));

        $this->actingAsPortalUser($user)
            ->get(route('pemeliharaanalat.dashboard'))
            ->assertOk()
            ->assertSee('Hapus semua')
            ->assertSee('Otomatis terhapus setelah 90 hari')
            ->assertSee(route('pemeliharaanalat.notifications.destroy', $recentNotif->id));

        $this->assertDatabaseMissing('notifications', ['id' => $expiredNotif->id]);
        $this->assertDatabaseHas('notifications', ['id' => $recentNotif->id]);
    }
}
