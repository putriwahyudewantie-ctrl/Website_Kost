<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $roomTypes = [
            'standar' => [
                'type' => 'Standar',
                'price' => 1000000,
                'facilities' => 'Kamar mandi luar, Kasur, Lemari pakaian, Meja belajar',
            ],
            'standard' => [
                'type' => 'Standar',
                'price' => 1000000,
                'facilities' => 'Kamar mandi luar, Kasur, Lemari pakaian, Meja belajar',
            ],
            'premium' => [
                'type' => 'Premium',
                'price' => 1200000,
                'facilities' => 'Kamar mandi dalam, Kasur, AC, Lemari pakaian, Wi-Fi, Meja belajar',
            ],
            'eksklusif' => [
                'type' => 'Eksklusif',
                'price' => 1500000,
                'facilities' => 'Kamar mandi dalam, Wi-Fi, Lemari pakaian, Kasur, Listrik, Meja belajar',
            ],
            'exclusive' => [
                'type' => 'Eksklusif',
                'price' => 1500000,
                'facilities' => 'Kamar mandi dalam, Wi-Fi, Lemari pakaian, Kasur, Listrik, Meja belajar',
            ],
        ];

        DB::transaction(function () use ($roomTypes): void {
            foreach (DB::table('kamar')->get(['id', 'tipe_kamar']) as $room) {
                $type = mb_strtolower(trim($room->tipe_kamar));

                if (!isset($roomTypes[$type])) {
                    continue;
                }

                $details = $roomTypes[$type];
                DB::table('kamar')
                    ->where('id', $room->id)
                    ->update([
                        'tipe_kamar' => $details['type'],
                        'harga' => $details['price'],
                        'keterangan' => $details['facilities'],
                    ]);
            }
        });
    }

    public function down(): void
    {
        // Previous room prices and descriptions are not reliably recoverable.
    }
};
