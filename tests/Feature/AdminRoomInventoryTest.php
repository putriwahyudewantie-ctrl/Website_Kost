<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRoomInventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_room_inventory_searches_and_filters_with_query_parameters_kept_in_pagination(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        foreach (range(1, 11) as $number) {
            Kamar::create([
                'nomor_kamar' => sprintf('A-%02d', $number),
                'tipe_kamar' => 'Standar',
                'harga' => 1000000,
                'status' => 'tersedia',
                'keterangan' => 'Kamar mandi luar',
            ]);
        }

        Kamar::create([
            'nomor_kamar' => 'A-12',
            'tipe_kamar' => 'Standar',
            'harga' => 1000000,
            'status' => 'terisi',
            'keterangan' => 'Kamar mandi luar',
        ]);

        $this->get(route('admin.kamar', ['q' => 'Standar', 'status' => 'tersedia']))
            ->assertOk()
            ->assertSee('A-01')
            ->assertDontSee('A-12')
            ->assertSee('q=Standar&amp;status=tersedia&amp;page=2', false);

        $this->get(route('admin.kamar', ['q' => 'Standar', 'status' => 'tersedia', 'page' => 2]))
            ->assertOk()
            ->assertSee('A-11')
            ->assertDontSee('A-01');
    }

    public function test_room_search_matches_resident_names_and_shows_a_filtered_empty_state(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $room = Kamar::create([
            'nomor_kamar' => 'B-01',
            'tipe_kamar' => 'Premium',
            'harga' => 1200000,
            'status' => 'tersedia',
            'keterangan' => 'Kamar mandi dalam',
        ]);

        Penghuni::create([
            'id_kamar' => $room->id,
            'nama' => 'Rani Penghuni',
            'status' => 'aktif',
        ]);

        $this->get(route('admin.kamar', ['q' => 'Rani']))
            ->assertOk()
            ->assertSee('B-01');

        $this->get(route('admin.kamar', ['q' => 'tidak-ditemukan']))
            ->assertOk()
            ->assertSee('Tidak ada kamar yang cocok dengan pencarian atau filter.')
            ->assertDontSee('Silakan tambahkan data kamar terlebih dahulu.');

        Penghuni::where('id_kamar', $room->id)->delete();
        $room->delete();

        $this->get(route('admin.kamar'))
            ->assertOk()
            ->assertSee('Belum ada data kamar.');
    }

    public function test_new_rooms_default_to_available_and_cannot_be_created_as_occupied(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->get(route('admin.kamar.create'))
            ->assertOk()
            ->assertSee('value="tersedia" selected', false)
            ->assertDontSee('value="terisi"', false);

        $this->post(route('admin.kamar.store'), [
            'tipe_kamar' => 'Standar',
        ])->assertRedirect(route('admin.kamar'));

        $this->assertDatabaseHas('kamar', [
            'nomor_kamar' => 'A-01',
            'status' => 'tersedia',
        ]);

        $this->from(route('admin.kamar.create'))
            ->post(route('admin.kamar.store'), [
                'tipe_kamar' => 'Premium',
                'status' => 'terisi',
            ])
            ->assertRedirect(route('admin.kamar.create'))
            ->assertSessionHasErrors('status');

        $this->assertDatabaseMissing('kamar', [
            'nomor_kamar' => 'B-01',
        ]);
    }
}
