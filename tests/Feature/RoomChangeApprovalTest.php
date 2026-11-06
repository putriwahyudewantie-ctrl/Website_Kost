<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RoomChangeApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_room_specification_changes_wait_for_owner_approval(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'pemilik']);
        $roomId = $this->createRoom();

        $this->actingAs($admin)
            ->put(route('admin.kamar.update', $roomId), [
                'tipe_kamar' => 'Premium',
                'harga' => 1350000,
                'keterangan' => 'AC, Wi-Fi, Kamar mandi dalam',
                'status' => 'perbaikan',
            ])
            ->assertRedirect(route('admin.kamar'));

        $this->assertDatabaseHas('kamar', [
            'id' => $roomId,
            'nomor_kamar' => 'A-01',
            'tipe_kamar' => 'Standar',
            'harga' => 1000000,
            'keterangan' => 'Kasur, Lemari',
            'status' => 'perbaikan',
        ]);
        $this->assertDatabaseHas('permintaan_perubahan_kamar', [
            'kamar_id' => $roomId,
            'diminta_oleh' => $admin->id,
            'status' => 'menunggu',
        ]);

        $this->get(route('owner.persetujuan-perubahan'))->assertForbidden();

        $this->actingAs($owner)
            ->get(route('owner.persetujuan-perubahan'))
            ->assertOk()
            ->assertSee('Persetujuan perubahan kamar')
            ->assertSee('Tinjau dan setujui atau tolak')
            ->assertSee('Rp 1.350.000')
            ->assertSee('AC, Wi-Fi, Kamar mandi dalam');

        $requestId = DB::table('permintaan_perubahan_kamar')->value('id');
        $this->post(route('owner.persetujuan-perubahan.approve', $requestId))
            ->assertRedirect(route('owner.persetujuan-perubahan'));

        $this->assertDatabaseHas('kamar', [
            'id' => $roomId,
            'nomor_kamar' => 'B-01',
            'tipe_kamar' => 'Premium',
            'harga' => 1350000,
            'keterangan' => 'AC, Wi-Fi, Kamar mandi dalam',
            'status' => 'perbaikan',
        ]);
        $this->assertDatabaseHas('permintaan_perubahan_kamar', [
            'id' => $requestId,
            'status' => 'disetujui',
            'ditinjau_oleh' => $owner->id,
        ]);
    }

    public function test_owner_can_reject_a_change_without_applying_it(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'pemilik']);
        $roomId = $this->createRoom();

        $this->actingAs($admin)
            ->put(route('admin.kamar.update', $roomId), [
                'tipe_kamar' => 'Standar',
                'harga' => 1100000,
                'keterangan' => 'Kasur, Lemari',
                'status' => 'tersedia',
            ])
            ->assertRedirect(route('admin.kamar'));

        $requestId = DB::table('permintaan_perubahan_kamar')->value('id');

        $this->actingAs($owner)
            ->post(route('owner.persetujuan-perubahan.reject', $requestId), [
                'catatan_pemilik' => 'Harga perlu dibahas kembali.',
            ])
            ->assertRedirect(route('owner.persetujuan-perubahan'));

        $this->assertDatabaseHas('kamar', [
            'id' => $roomId,
            'harga' => 1000000,
            'keterangan' => 'Kasur, Lemari',
        ]);
        $this->assertDatabaseHas('permintaan_perubahan_kamar', [
            'id' => $requestId,
            'status' => 'ditolak',
            'catatan_pemilik' => 'Harga perlu dibahas kembali.',
        ]);
    }

    public function test_approval_queue_defaults_to_pending_and_history_shows_completed_requests(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'pemilik']);
        $pendingRoomId = $this->createRoom();
        $completedRoomId = $this->createRoom('A-02');

        foreach ([$pendingRoomId, $completedRoomId] as $roomId) {
            $this->actingAs($admin)->put(route('admin.kamar.update', $roomId), [
                'tipe_kamar' => 'Standar',
                'harga' => 1100000,
                'keterangan' => 'Kasur, Lemari',
                'status' => 'tersedia',
            ])->assertRedirect(route('admin.kamar'));
        }

        $completedRequestId = DB::table('permintaan_perubahan_kamar')
            ->where('kamar_id', $completedRoomId)
            ->value('id');

        $this->actingAs($owner)
            ->post(route('owner.persetujuan-perubahan.approve', $completedRequestId))
            ->assertRedirect(route('owner.persetujuan-perubahan'));

        $pendingRequestId = DB::table('permintaan_perubahan_kamar')
            ->where('kamar_id', $pendingRoomId)
            ->value('id');

        $this->get(route('owner.persetujuan-perubahan'))
            ->assertOk()
            ->assertSee('Menunggu (1)')
            ->assertSee('Setujui perubahan');

        $this->get(route('owner.persetujuan-perubahan', ['filter' => 'history']))
            ->assertOk()
            ->assertSee('Riwayat selesai')
            ->assertSee('Disetujui')
            ->assertDontSee('name="catatan_pemilik"', false)
            ->assertDontSee('Setujui perubahan')
            ->assertDontSee('Tolak');

        $this->assertDatabaseHas('permintaan_perubahan_kamar', [
            'id' => $pendingRequestId,
            'status' => 'menunggu',
        ]);
    }

    public function test_admin_cannot_submit_another_specification_change_while_one_is_pending(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $roomId = $this->createRoom();

        $this->actingAs($admin)->put(route('admin.kamar.update', $roomId), [
            'tipe_kamar' => 'Standar',
            'harga' => 1100000,
            'keterangan' => 'Kasur, Lemari',
            'status' => 'tersedia',
        ])->assertRedirect(route('admin.kamar'));

        $this->put(route('admin.kamar.update', $roomId), [
            'tipe_kamar' => 'Premium',
            'harga' => 1200000,
            'keterangan' => 'AC, Wi-Fi',
            'status' => 'terisi',
        ])->assertSessionHasErrors('tipe_kamar');

        $this->assertDatabaseCount('permintaan_perubahan_kamar', 1);
        $this->assertDatabaseHas('kamar', [
            'id' => $roomId,
            'tipe_kamar' => 'Standar',
            'harga' => 1000000,
            'status' => 'tersedia',
        ]);
    }

    private function createRoom(string $roomNumber = 'A-01'): int
    {
        return DB::table('kamar')->insertGetId([
            'nomor_kamar' => $roomNumber,
            'tipe_kamar' => 'Standar',
            'harga' => 1000000,
            'status' => 'tersedia',
            'keterangan' => 'Kasur, Lemari',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
