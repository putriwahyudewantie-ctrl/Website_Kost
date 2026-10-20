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
        $roomCount = Kamar::count();
        $activeTenantCount = Penghuni::where('status', 'aktif')->count();
        $occupiedRoomCount = Kamar::where('status', 'terisi')->count();

        $roomsToAdd = max(0, 10 - $roomCount);
        $tenantsToAdd = max(0, 5 - $activeTenantCount);
        $occupiedRoomsToAdd = min($roomsToAdd, max(0, 5 - $occupiedRoomCount));
        $newOccupiedRooms = [];
        $sampleRoomIds = [];
        $newRoomsCreated = 0;

        while ($newRoomsCreated < $roomsToAdd) {
            $isOccupied = $newRoomsCreated < $occupiedRoomsToAdd;
            $roomType = ['Standar', 'Premium', 'Eksklusif'][$newRoomsCreated % 3];
            $room = Kamar::create([
                'nomor_kamar' => $this->nextRoomNumber($roomType),
                'tipe_kamar' => $roomType,
                'harga' => Kamar::TYPES[$roomType]['price'],
                'status' => $isOccupied ? 'terisi' : 'tersedia',
                'keterangan' => implode(', ', Kamar::TYPES[$roomType]['facilities']),
            ]);
            $sampleRoomIds[] = $room->id;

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
            ->get() as $room) {
            $room->update([
                'keterangan' => implode(', ', Kamar::TYPES[$room->tipe_kamar]['facilities']),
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

    private function nextRoomNumber(string $roomType): string
    {
        $prefix = match ($roomType) {
            'Standar' => 'A',
            'Premium' => 'B',
            'Eksklusif' => 'C',
        };

        for ($sequence = 1; ; $sequence++) {
            $roomNumber = sprintf('%s-%02d', $prefix, $sequence);

            if (!Kamar::where('nomor_kamar', $roomNumber)->exists()) {
                return $roomNumber;
            }
        }
    }
}
