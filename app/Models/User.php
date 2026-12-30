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
use Illuminate\Support\Facades\Schema;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_SUPER_ADMIN = 'manajement';

    public const ROLE_MANAGER = 'supervisor';

    public const ROLE_EMPLOYEE = 'karyawan';

    /**
     * Email tambahan yang memiliki hak penuh Manajer pada modul Pemeliharaan Alat.
     *
     * @var list<string>
     */
    public const PEMELIHARAAN_MANAGER_EMAILS = [
        'irma.dyah.saniscara@restuguru.co.id',
    ];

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

    public function isAbsensiOnly(): bool
    {
        $jabatan = strtolower(trim((string) ($this->jabatanRelasi?->nama_jabatan ?? $this->division ?? '')));

        return in_array($jabatan, ['operator', 'desainer', 'driver'], true);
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

    public function normalizedJabatan(): string
    {
        return strtolower(trim((string) ($this->jabatan ?? '')));
    }

    public function isPemeliharaanSupervisor(): bool
    {
        return $this->normalizedJabatan() === 'supervisor';
    }

    /**
     * Manajer Pemeliharaan Alat (akses penuh: tambah/edit/hapus alat & cabang,
     * tangani/hapus laporan, ekspor CSV).
     * Mengikuti Jabatan "Manager" (Hairil Anwar), "Supervisor" (4 Supervisor cabang),
     * serta Irma Dyah Saniscara.
     */
    public function isPemeliharaanManager(): bool
    {
        $email = strtolower(trim((string) $this->email));
        if ($email !== '' && in_array($email, self::PEMELIHARAAN_MANAGER_EMAILS, true)) {
            return true;
        }

        return in_array($this->normalizedJabatan(), ['manager', 'supervisor', 'supervisor'], true);
    }

    /**
     * Label tampilan peran pada modul Pemeliharaan Alat.
     */
    public function pemeliharaanRoleLabel(): string
    {
        if ($this->isPemeliharaanSupervisor()) {
            return 'Supervisor';
        }

        if ($this->isPemeliharaanManager()) {
            return 'Manajer';
        }

        return 'Admin';
    }

    /**
     * Admin Pemeliharaan Alat (akses terbatas: buka modul, lapor kendala, lihat data,
     * dan hanya boleh menambah alat baru tanpa edit & hapus).
     */
    public function isPemeliharaanAdmin(): bool
    {
        if ($this->isPemeliharaanManager()) {
            return false;
        }

        return $this->normalizedJabatan() === 'admin';
    }

    /**
     * Hanya Admin & Manajer Pemeliharaan Alat yang diizinkan membuka modul ini.
     */
    public function canAccessPemeliharaanAlat(): bool
    {
        return $this->isPemeliharaanManager() || $this->isPemeliharaanAdmin();
    }

    /**
     * Scope cabang khusus modul Pemeliharaan Alat:
     * - Manajer Pemeliharaan (Hairil Anwar & Irma Dyah Saniscara) => null (semua cabang)
     * - Admin Pemeliharaan => terkunci ke branch_id masing-masing
     */
    public function pemeliharaanScopedBranchId(): ?int
    {
        if ($this->isPemeliharaanManager()) {
            return null;
        }

        if ($this->branch_id) {
            return (int) $this->branch_id;
        }

        if ($this->lokasi_id && Schema::hasTable('lokasis') && Schema::hasTable('branches')) {
            $kode = strtoupper((string) $this->lokasi?->kode_cabang);
            $branchCode = $kode === 'LGG' ? 'LAG' : $kode;

            if ($branchCode !== '') {
                $matchedId = Branch::query()->where('code', $branchCode)->value('id');
                if ($matchedId) {
                    return (int) $matchedId;
                }
            }
        }

        return null;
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
