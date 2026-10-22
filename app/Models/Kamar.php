<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $table = 'kamar';

    public const TYPES = [
        'Standar' => [
            'prefix' => 'A',
            'price' => 1000000,
            'facilities' => [
                'Kamar mandi luar',
                'Kasur',
                'Lemari pakaian',
                'Meja belajar',
            ],
        ],
        'Premium' => [
            'prefix' => 'B',
            'price' => 1200000,
            'facilities' => [
                'Kamar mandi dalam',
                'Kasur',
                'AC',
                'Lemari pakaian',
                'Wi-Fi',
                'Meja belajar',
            ],
        ],
        'Eksklusif' => [
            'prefix' => 'C',
            'price' => 1500000,
            'facilities' => [
                'Kamar mandi dalam',
                'Wi-Fi',
                'Lemari pakaian',
                'Kasur',
                'Listrik',
                'Meja belajar',
            ],
        ],
    ];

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
