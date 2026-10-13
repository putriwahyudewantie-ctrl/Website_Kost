<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CabangSeeder extends Seeder
{
    public function run(): void
    {
        $cabang = [
            ['id' => 1, 'nama_cabang' => 'Kost Standar'],
            ['id' => 2, 'nama_cabang' => 'Kost Eksklusif'],
            ['id' => 3, 'nama_cabang' => 'Kost Co-Living'],
        ];

        foreach ($cabang as $data) {
            DB::table('cabang')->updateOrInsert(
                ['id' => $data['id']],
                [
                    'nama_cabang' => $data['nama_cabang'],
                ]
            );
        }
    }
}
