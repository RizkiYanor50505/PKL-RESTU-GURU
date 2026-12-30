<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class KontrakSewa extends Model
{
    use HasFactory;

    protected $table = 'adv_kontrak_sewa';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'titik_reklame_id',
        'klien_id',
        'user_id',
        'no_penawaran',
        'no_kontrak',
        'tgl_penawaran',
        'tgl_acc',
        'tgl_mulai',
        'tgl_berakhir',
        'tgl_tayang_mulai',
        'tgl_tayang_berakhir',
        'durasi_bulan',
        'harga_penawaran',
        'nilai_kontrak',
        'materi_iklan',
        'tgl_pemasangan',
        'file_berita_acara',
        'file_penawaran',
        'file_kontrak',
        'status_kontrak',
        'status_perpanjangan',
        'status_materi',
        'catatan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tgl_penawaran' => 'date',
            'tgl_acc' => 'date',
            'tgl_mulai' => 'date',
            'tgl_berakhir' => 'date',
            'tgl_tayang_mulai' => 'date',
            'tgl_tayang_berakhir' => 'date',
            'tgl_pemasangan' => 'date',
            'durasi_bulan' => 'integer',
            'harga_penawaran' => 'decimal:2',
            'nilai_kontrak' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<TitikReklame, $this>
     */
    public function titikReklame(): BelongsTo
    {
        return $this->belongsTo(TitikReklame::class, 'titik_reklame_id')->withTrashed();
    }

    /**
     * @return BelongsTo<Klien, $this>
     */
    public function klien(): BelongsTo
    {
        return $this->belongsTo(Klien::class, 'klien_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return HasMany<Pembayaran, $this>
     */
    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'kontrak_sewa_id');
    }

    /**
     * @return HasMany<Revisual, $this>
     */
    public function revisuals(): HasMany
    {
        return $this->hasMany(Revisual::class, 'kontrak_sewa_id')
            ->orderByDesc('urutan')
            ->orderByDesc('id');
    }

    /**
     * @return HasOne<Revisual, $this>
     */
    public function revisualTerbaru(): HasOne
    {
        return $this->hasOne(Revisual::class, 'kontrak_sewa_id')
            ->latestOfMany('id');
    }

    public function totalNilaiDenganRevisual(): float
    {
        $biayaRevisual = $this->relationLoaded('revisuals')
            ? (float) $this->revisuals->sum('biaya_revisual')
            : (float) $this->revisuals()->sum('biaya_revisual');

        return (float) $this->nilai_kontrak + $biayaRevisual;
    }
}
