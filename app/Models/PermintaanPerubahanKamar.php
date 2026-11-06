<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermintaanPerubahanKamar extends Model
{
    protected $table = 'permintaan_perubahan_kamar';

    protected $fillable = [
        'kamar_id',
        'diminta_oleh',
        'ditinjau_oleh',
        'data_lama',
        'data_baru',
        'status',
        'catatan_pemilik',
        'ditinjau_pada',
    ];

    protected function casts(): array
    {
        return [
            'data_lama' => 'array',
            'data_baru' => 'array',
            'ditinjau_pada' => 'datetime',
        ];
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class, 'kamar_id');
    }

    public function pemohon(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diminta_oleh');
    }

    public function peninjau(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditinjau_oleh');
    }
}
