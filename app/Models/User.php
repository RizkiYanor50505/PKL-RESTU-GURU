<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserStatus;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_SUPER_ADMIN = 'super_admin';

    public const ROLE_MANAGER = 'manajer';

    public const ROLE_EMPLOYEE = 'karyawan';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'nik',
        'email',
        'password',
        'role',
        'device_id',
        'is_active',
        'division',
        'jabatan_id',
        'profile_photo',
        'shift_id',
        'lokasi_id',
        'branch_id',
        'status',
        'jabatan',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Shift, $this>
     */
    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    /**
     * @return BelongsTo<Lokasi, $this>
     */
    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class);
    }

    /**
     * @return HasMany<Presensi, $this>
     */
    public function presensis(): HasMany
    {
        return $this->hasMany(Presensi::class);
    }

    /**
     * @return HasMany<PengajuanIzin, $this>
     */
    public function pengajuanIzins(): HasMany
    {
        return $this->hasMany(PengajuanIzin::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isManager(): bool
    {
        return in_array($this->role, [self::ROLE_SUPER_ADMIN, self::ROLE_MANAGER, 'manajemen', 'hrd', 'admin'], true)
            || in_array(session('auth_role'), [self::ROLE_SUPER_ADMIN, self::ROLE_MANAGER], true);
    }

    public function isCentralManager(): bool
    {
        return $this->isSuperAdmin();
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, [self::ROLE_SUPER_ADMIN, self::ROLE_MANAGER, 'manajemen', 'admin'], true)
            || in_array(session('auth_role'), [self::ROLE_SUPER_ADMIN, self::ROLE_MANAGER], true);
    }

    public function isTechnician(): bool
    {
        return $this->role === 'teknisi'
            || str_contains(strtolower((string) $this->division), 'teknisi')
            || session('auth_role') === 'teknisi';
    }

    public function canHandleReports(): bool
    {
        return in_array($this->role, [self::ROLE_SUPER_ADMIN, self::ROLE_MANAGER, 'manajemen', 'admin', 'teknisi'], true)
            || in_array(session('auth_role'), [self::ROLE_SUPER_ADMIN, self::ROLE_MANAGER, 'teknisi'], true);
    }

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    public function getStatusAttribute(): UserStatus
    {
        return $this->is_active ? UserStatus::Aktif : UserStatus::Nonaktif;
    }

    public function setStatusAttribute(UserStatus|string|null $value): void
    {
        $val = $value instanceof UserStatus ? $value->value : (string) $value;
        $this->attributes['is_active'] = ($val === UserStatus::Aktif->value || $val === '1' || $val === 'true' || $val === true);
    }

    public function getJabatanAttribute(): ?string
    {
        return $this->attributes['jabatan'] ?? $this->division ?? null;
    }

    public function setJabatanAttribute(?string $value): void
    {
        $this->attributes['division'] = $value;
    }

    public function initials(): string
    {
        return collect(explode(' ', trim((string) $this->name)))
            ->filter()
            ->take(2)
            ->map(fn (string $w) => strtoupper(substr($w, 0, 1)))
            ->implode('');
    }

    /**
     * ID cabang terkunci untuk akun non-admin pusat (mis. Teknisi per cabang).
     * Mengembalikan null jika user berhak melihat seluruh cabang.
     */
    public function scopedBranchId(): ?int
    {
        if ($this->isSuperAdmin()) {
            return null;
        }

        if ($this->isAdmin() && $this->branch_id === null) {
            return null;
        }

        return $this->branch_id ? (int) $this->branch_id : null;
    }

    /**
     * @return BelongsTo<Branch, $this>
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * @return BelongsTo<Jabatan, $this>
     */
    public function jabatanRelasi(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }

    /**
     * @return HasMany<Report, $this>
     */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }
}
