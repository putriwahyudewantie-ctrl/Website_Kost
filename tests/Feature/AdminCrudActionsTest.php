<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudActionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_room_crud_actions_render_and_occupied_rooms_are_protected_from_delete(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $room = Kamar::create([
            'nomor_kamar' => 'A-01',
            'tipe_kamar' => 'Standar',
            'harga' => 1000000,
            'status' => 'tersedia',
            'keterangan' => 'Kamar mandi luar',
        ]);

        $this->get(route('admin.kamar'))
            ->assertOk()
            ->assertSee(route('admin.kamar.show', $room->id), false)
            ->assertSee(route('admin.kamar.edit', $room->id), false)
            ->assertSee(route('admin.kamar.destroy', $room->id), false);

        $this->get(route('admin.kamar.create'))
            ->assertOk()
            ->assertSee(route('admin.kamar.store'), false);

        $this->get(route('admin.kamar.show', $room->id))
            ->assertOk()
            ->assertSee(route('admin.kamar.edit', $room->id), false)
            ->assertSee(asset('assets/Kamar_Standar.png'), false);

        $this->get(route('admin.kamar.edit', $room->id))
            ->assertOk()
            ->assertSee(route('admin.kamar.update', $room->id), false);

        $this->post(route('admin.kamar.store'), [
            'tipe_kamar' => 'Premium',
            'status' => 'tersedia',
        ])->assertRedirect(route('admin.kamar'));

        $occupiedRoom = Kamar::create([
            'nomor_kamar' => 'A-02',
            'tipe_kamar' => 'Standar',
            'harga' => 1000000,
            'status' => 'terisi',
            'keterangan' => 'Kamar mandi luar',
        ]);

        Penghuni::create([
            'id_kamar' => $occupiedRoom->id,
            'nama' => 'Penghuni Uji',
            'status' => 'aktif',
        ]);

        $this->get(route('admin.kamar'))
            ->assertOk()
            ->assertSee('Sedang dipakai');

        $this->delete(route('admin.kamar.destroy', $occupiedRoom->id))
            ->assertRedirect(route('admin.kamar'))
            ->assertSessionHasErrors('kamar');

        $this->assertDatabaseHas('kamar', ['id' => $occupiedRoom->id]);
    }

    public function test_room_detail_uses_the_image_for_its_room_type(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        foreach ([
            ['Premium', 'B-01', 'assets/Kamar_Premium.png'],
            ['Eksklusif', 'C-01', 'assets/Kamar_Eksklusif.png'],
        ] as [$type, $number, $image]) {
            $room = Kamar::create([
                'nomor_kamar' => $number,
                'tipe_kamar' => $type,
                'harga' => Kamar::TYPES[$type]['price'],
                'status' => 'tersedia',
                'keterangan' => implode(', ', Kamar::TYPES[$type]['facilities']),
            ]);

            $this->get(route('admin.kamar.show', $room->id))
                ->assertOk()
                ->assertSee(asset($image), false);
        }
    }

    public function test_resident_create_edit_detail_archive_and_list_actions_are_available(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $room = Kamar::create([
            'nomor_kamar' => 'B-01',
            'tipe_kamar' => 'Premium',
            'harga' => 1200000,
            'status' => 'tersedia',
            'keterangan' => 'Kamar mandi dalam',
        ]);

        $this->get(route('admin.penghuni.create'))
            ->assertOk()
            ->assertSee(route('admin.penghuni.store'), false)
            ->assertSee('required');

        $this->post(route('admin.penghuni.store'), [
            'id_kamar' => $room->id,
            'nama' => 'Penghuni Uji',
            'status' => 'aktif',
        ])->assertRedirect(route('admin.penghuni'));

        $resident = Penghuni::where('nama', 'Penghuni Uji')->firstOrFail();

        $this->get(route('admin.penghuni'))
            ->assertOk()
            ->assertSee(route('admin.penghuni.show', $resident->id), false)
            ->assertSee(route('admin.penghuni.edit', $resident->id), false)
            ->assertSee(route('admin.penghuni.nonaktifkan', $resident->id), false);

        $this->get(route('admin.penghuni.show', $resident->id))
            ->assertOk();

        $this->get(route('admin.penghuni.edit', $resident->id))
            ->assertOk()
            ->assertSee(route('admin.penghuni.update', $resident->id), false);

        $this->put(route('admin.penghuni.update', $resident->id), [
            'id_kamar' => $room->id,
            'nama' => 'Penghuni Uji Diperbarui',
            'status' => 'aktif',
        ])->assertRedirect(route('admin.penghuni.show', $resident->id));

        $this->put(route('admin.penghuni.nonaktifkan', $resident->id))
            ->assertRedirect(route('admin.penghuni'));

        $this->get(route('admin.penghuni.arsip'))
            ->assertOk()
            ->assertSee('Penghuni Uji Diperbarui')
            ->assertSee(route('admin.penghuni.show', $resident->id), false);
    }
}
