<?php

namespace App\Models;

use App\Enums\AssetStatus;
use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Asset extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'branch_id',
        'code',
        'name',
        'subtitle',
        'location',
        'brand',
        'status',
        'description',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => AssetStatus::class,
        ];
    }

    // ------------------------------------------------------------------
    // Relationships
    // ------------------------------------------------------------------

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    /** Laporan yang belum tuntas (menunggu / diproses). */
    public function activeReports(): HasMany
    {
        return $this->reports()->whereIn('status', array_map(
            fn (ReportStatus $status) => $status->value,
            ReportStatus::active(),
        ));
    }

    // ------------------------------------------------------------------
    // Scopes
    // ------------------------------------------------------------------

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
                ->orWhere('code', 'like', "%{$term}%")
                ->orWhere('brand', 'like', "%{$term}%")
                ->orWhere('subtitle', 'like', "%{$term}%");
        });
    }

    // ------------------------------------------------------------------
    // Domain logic
    // ------------------------------------------------------------------

    /**
     * Sinkronisasi status aset berdasarkan laporan kendala yang aktif:
     *  - ada laporan "diproses"  => dalam_perbaikan
     *  - ada laporan "menunggu"  => dalam_kendala
     *  - tidak ada laporan aktif => normal
     */
    public function syncStatus(): self
    {
        $activeStatuses = $this->activeReports()->pluck('status')->map(
            fn (ReportStatus|string $status) => $status instanceof ReportStatus ? $status : ReportStatus::from($status)
        );

        $status = match (true) {
            $activeStatuses->contains(ReportStatus::Diproses) => AssetStatus::DalamPerbaikan,
            $activeStatuses->contains(ReportStatus::Menunggu) => AssetStatus::DalamKendala,
            default => AssetStatus::Normal,
        };

        if ($this->status !== $status) {
            $this->forceFill(['status' => $status])->save();
        }

        return $this;
    }

    /**
     * Menghasilkan kode aset otomatis mengikuti pola {KODE_CABANG}-{PREFIX_LOKASI}-{NNN}.
     * Contoh: BJB-MLT-016, MTP-KND-004, BJM-OUT-008.
     */
    public static function generateNextCode(Branch $branch, ?string $location = null): string
    {
        $branchCode = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $branch->code) ?: 'AST');
        $locationPrefix = self::resolveLocationPrefix($branch, $location);
        $prefix = "{$branchCode}-{$locationPrefix}";

        $existingCodes = self::query()
            ->where('code', 'like', "{$prefix}-%")
            ->pluck('code');

        $maxNumber = 0;
        $pattern = '/^'.preg_quote($prefix, '/').'-(\d+)$/i';

        foreach ($existingCodes as $code) {
            if (preg_match($pattern, (string) $code, $matches) === 1) {
                $num = (int) $matches[1];
                if ($num > $maxNumber) {
                    $maxNumber = $num;
                }
            }
        }

        $nextNumber = str_pad((string) ($maxNumber + 1), 3, '0', STR_PAD_LEFT);

        return "{$prefix}-{$nextNumber}";
    }

    private static function resolveLocationPrefix(Branch $branch, ?string $location): string
    {
        $normalizedLocation = trim((string) $location);

        if ($normalizedLocation === '') {
            return 'GEN';
        }

        $branchCode = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $branch->code) ?: 'AST');

        // 1. Jika sudah ada aset pada cabang & lokasi yang sama, ikuti prefix kode yang sudah dipakai.
        $existingCode = self::query()
            ->where('branch_id', $branch->id)
            ->whereRaw('LOWER(location) = ?', [mb_strtolower($normalizedLocation)])
            ->orderByDesc('id')
            ->value('code');

        if (is_string($existingCode) && preg_match('/^'.preg_quote($branchCode, '/').'-([A-Z0-9]{2,5})-\d+$/i', $existingCode, $matches) === 1) {
            return strtoupper($matches[1]);
        }

        // 2. Pemetaan lokasi umum sesuai konvensi Restu Guru Promosindo.
        $lower = mb_strtolower($normalizedLocation);
        $knownMap = [
            'desain & administrasi' => 'DSA',
            'ruangan mbak nia' => 'RMN',
            'multimedia' => 'MLT',
            'outdoor' => 'OUT',
            'indoor' => 'IND',
            'desain' => 'DSN',
            'desainer' => 'DSN',
            'admin' => 'ADM',
            'administrasi' => 'ADM',
            'parkiran' => 'KND',
            'kendaraan' => 'KND',
            'gudang' => 'GDG',
            'produksi' => 'PRD',
            'finishing' => 'FNS',
            'workshop' => 'WRK',
            'kantor' => 'KTR',
        ];

        foreach ($knownMap as $keyword => $prefix) {
            if ($lower === $keyword || str_contains($lower, $keyword)) {
                return $prefix;
            }
        }

        // 3. Fallback: ambil singkatan 3 huruf kapital dari nama lokasi.
        $words = preg_split('/[^A-Za-z0-9]+/', $normalizedLocation, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if (count($words) >= 3) {
            return strtoupper(substr($words[0], 0, 1).substr($words[1], 0, 1).substr($words[2], 0, 1));
        }

        if (count($words) === 2) {
            $combined = substr($words[0], 0, 2).substr($words[1], 0, 1);

            return strtoupper(str_pad($combined, 3, 'X'));
        }

        $letters = preg_replace('/[^A-Za-z0-9]/', '', $normalizedLocation) ?: '';
        if ($letters === '') {
            return 'GEN';
        }

        return strtoupper(substr(str_pad($letters, 3, 'X'), 0, 3));
    }
}
