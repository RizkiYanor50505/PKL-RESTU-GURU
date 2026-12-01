<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Revisual extends Model
{
    use HasFactory;

    protected $table = 'adv_revisual';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'kontrak_sewa_id',
        'user_id',
        'urutan',
        'materi_iklan',
        'tgl_tayang_mulai',
        'tgl_tayang_berakhir',
        'foto_terpasang',
        'biaya_revisual',
        'catatan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'tgl_tayang_mulai' => 'date',
            'tgl_tayang_berakhir' => 'date',
            'biaya_revisual' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<KontrakSewa, $this>
     */
    public function kontrakSewa(): BelongsTo
    {
        return $this->belongsTo(KontrakSewa::class, 'kontrak_sewa_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
