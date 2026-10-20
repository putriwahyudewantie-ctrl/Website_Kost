<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function (): void {
            $prefixes = [
                'standar' => ['prefix' => 'A', 'type' => 'Standar'],
                'standard' => ['prefix' => 'A', 'type' => 'Standar'],
                'premium' => ['prefix' => 'B', 'type' => 'Premium'],
                'eksklusif' => ['prefix' => 'C', 'type' => 'Eksklusif'],
                'exclusive' => ['prefix' => 'C', 'type' => 'Eksklusif'],
            ];
            $rooms = DB::table('kamar')->orderBy('id')->get(['id', 'nomor_kamar', 'tipe_kamar']);
            $renumberedRooms = [];
            $sequenceByPrefix = [];

            foreach ($rooms as $room) {
                $type = mb_strtolower(trim($room->tipe_kamar));

                if (!isset($prefixes[$type])) {
                    continue;
                }

                $prefix = $prefixes[$type]['prefix'];
                $sequenceByPrefix[$prefix] = ($sequenceByPrefix[$prefix] ?? 0) + 1;
                $renumberedRooms[] = [
                    'id' => $room->id,
                    'nomor_kamar' => sprintf('%s-%02d', $prefix, $sequenceByPrefix[$prefix]),
                    'tipe_kamar' => $prefixes[$type]['type'],
                ];
            }

            $newNumbers = array_column($renumberedRooms, 'nomor_kamar');
            $renumberedIds = array_column($renumberedRooms, 'id');

            if ($newNumbers !== [] && DB::table('kamar')
                ->whereNotIn('id', $renumberedIds)
                ->whereIn('nomor_kamar', $newNumbers)
                ->exists()) {
                throw new RuntimeException(
                    'Room renumbering would conflict with a room that has an unsupported room type.'
                );
            }

            foreach ($renumberedRooms as $room) {
                DB::table('kamar')
                    ->where('id', $room['id'])
                    ->update(['nomor_kamar' => '__room_renumber_'.$room['id']]);
            }

            foreach ($renumberedRooms as $room) {
                DB::table('kamar')
                    ->where('id', $room['id'])
                    ->update([
                        'nomor_kamar' => $room['nomor_kamar'],
                        'tipe_kamar' => $room['tipe_kamar'],
                    ]);
            }
        });
    }

    public function down(): void
    {
        // Room identifiers may already be used outside this database, so they are not reversed.
    }
};
