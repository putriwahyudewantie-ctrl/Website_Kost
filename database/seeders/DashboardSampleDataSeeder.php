<?php

namespace Database\Seeders;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use Illuminate\Database\Seeder;

class DashboardSampleDataSeeder extends Seeder
{
    public function run(): void
    {
        $sampleTenantNames = [
            'Nadia Putri',
            'Rizky Pratama',
            'Aulia Safitri',
            'Dimas Saputra',
            'Raina Putri',
        ];
        $roomDescriptions = [
            'Kamar mandi dalam, AC, lemari pakaian, dan meja belajar.',
            'Kamar mandi dalam, Wi-Fi, lemari pakaian, dan kasur.',
            'Kamar mandi dalam, kipas angin, lemari pakaian, dan meja belajar.',
            'Kamar mandi dalam, AC, Wi-Fi, dan lemari pakaian.',
            'Kamar mandi dalam, kasur, lemari pakaian, dan akses dapur bersama.',
        ];

        $roomCount = Kamar::count();
        $activeTenantCount = Penghuni::where('status', 'aktif')->count();
        $occupiedRoomCount = Kamar::where('status', 'terisi')->count();

        $roomsToAdd = max(0, 10 - $roomCount);
        $tenantsToAdd = max(0, 5 - $activeTenantCount);
        $occupiedRoomsToAdd = min($roomsToAdd, max(0, 5 - $occupiedRoomCount));
        $newOccupiedRooms = [];
        $newRoomsCreated = 0;
        $roomNumberIndex = 1;

        while ($newRoomsCreated < $roomsToAdd) {
            $roomNumber = sprintf('D-%02d', $roomNumberIndex);
            $roomNumberIndex++;

            if (Kamar::where('nomor_kamar', $roomNumber)->exists()) {
                continue;
            }

            $isOccupied = $newRoomsCreated < $occupiedRoomsToAdd;
            $room = Kamar::create([
                'nomor_kamar' => $roomNumber,
                'tipe_kamar' => $roomNumberIndex % 2 === 0 ? 'Standar' : 'Eksklusif',
                'harga' => $roomNumberIndex % 2 === 0 ? 1000000 : 1500000,
                'status' => $isOccupied ? 'terisi' : 'tersedia',
                'keterangan' => $roomDescriptions[($roomNumberIndex - 2) % count($roomDescriptions)],
            ]);

            if ($isOccupied) {
                $newOccupiedRooms[] = $room;
            }

            $newRoomsCreated++;
        }

        for ($index = 1; $index <= min($tenantsToAdd, count($newOccupiedRooms)); $index++) {
            Penghuni::create([
                'id_kamar' => $newOccupiedRooms[$index - 1]->id,
                'nama' => $sampleTenantNames[max(0, $activeTenantCount - 1 + $index - 1) % count($sampleTenantNames)],
                'tanggal_masuk' => now()->subMonths($index)->toDateString(),
                'status' => 'aktif',
            ]);
        }

        $sampleRoomIds = Kamar::where('nomor_kamar', 'like', 'D-%')
            ->pluck('id');
        $placeholderTenants = Penghuni::whereIn('id_kamar', $sampleRoomIds)
            ->where('nama', 'like', 'Penghuni Demo%')
            ->orderBy('id')
            ->get();

        foreach ($placeholderTenants as $index => $tenant) {
            $tenant->update([
                'nama' => $sampleTenantNames[$index % count($sampleTenantNames)],
            ]);
        }

        foreach (Kamar::whereIn('id', $sampleRoomIds)
            ->where('keterangan', 'Data contoh dashboard')
            ->get() as $index => $room) {
            $room->update([
                'keterangan' => $roomDescriptions[$index % count($roomDescriptions)],
            ]);
        }

        foreach (Pembayaran::where('keterangan', 'Data contoh dashboard')->get() as $payment) {
            $payment->update([
                'keterangan' => $payment->status === 'belum_bayar'
                    ? 'Tagihan sewa kost'
                    : 'Pembayaran sewa kost',
            ]);
        }

        $activeTenants = Penghuni::where('status', 'aktif')
            ->orderBy('id')
            ->take(5)
            ->get();

        foreach ($activeTenants as $index => $tenant) {
            $unpaid = $index < 3;

            Pembayaran::updateOrCreate(
                [
                    'id_penghuni' => $tenant->id,
                    'keterangan' => $unpaid ? 'Tagihan sewa kost' : 'Pembayaran sewa kost',
                ],
                [
                    'jumlah' => $tenant->kamar?->harga ?? 1000000,
                    'tanggal_bayar' => $unpaid ? null : now()->subDays($index + 1)->toDateString(),
                    'tanggal_jatuh_tempo' => now()->addDays($index + 1)->toDateString(),
                    'status' => $unpaid ? 'belum_bayar' : 'sudah_bayar',
                    'metode_pembayaran' => $unpaid ? null : 'transfer',
                ]
            );
        }
    }
}
