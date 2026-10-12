<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $table = 'kamar';

    protected $fillable = [
        'nomor_kamar',
        'tipe_kamar',
        'harga',
        'status',
        'keterangan',
    ];

    public function penghuni()
    {
        return $this->hasMany(Penghuni::class, 'id_kamar');
    }

    public function fotoKamar()
    {
        return $this->hasMany(FotoKamar::class, 'id_kamar');
    }
}