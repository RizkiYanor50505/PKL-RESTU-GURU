<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class TitikReklame extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'adv_titik_reklame';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'kode_titik',
        'kategori_space',
        'wilayah',
        'alamat_lokasi',
        'latitude',
        'longitude',
        'google_maps_url',
        'ukuran',
        'spesifikasi_lampu',
        'foto_papan',
        'status_titik',
        'keterangan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    /**
     * @return HasMany<KontrakSewa, $this>
     */
    public function kontrakSewas(): HasMany
    {
        return $this->hasMany(KontrakSewa::class, 'titik_reklame_id');
    }

    /**
     * @return HasOne<KontrakSewa, $this>
     */
    public function kontrakAktif(): HasOne
    {
        return $this->hasOne(KontrakSewa::class, 'titik_reklame_id')
            ->where('status_kontrak', 'aktif')
            ->latestOfMany('tgl_mulai');
    }

    /**
     * Daftar penawaran / calon klien yang berminat menyewa titik ini.
     *
     * @return HasMany<KontrakSewa, $this>
     */
    public function penawarans(): HasMany
    {
        return $this->hasMany(KontrakSewa::class, 'titik_reklame_id')
            ->whereIn('status_kontrak', ['penawaran', 'acc'])
            ->latest('tgl_penawaran')
            ->latest('id');
    }
}
