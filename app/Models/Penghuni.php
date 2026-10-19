<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penghuni extends Model
{
    protected $table = 'penghuni';

    protected $fillable = [
        'id_kamar',
        'user_id',
        'nama',
        'no_hp',
        'alamat',
        'tanggal_masuk',
        'tanggal_keluar',
        'status',
    ];

    public function kamar()
    {
        return $this->belongsTo(Kamar::class, 'id_kamar');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'id_penghuni');
    }

    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class, 'id_penghuni');
    }
}