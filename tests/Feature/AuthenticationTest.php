<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_the_first_page_and_accepts_named_accounts(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Nama akun atau email');

        $owner = User::factory()->create([
            'name' => 'Flora',
            'username' => 'flora',
            'email' => 'flora@kostgo.local',
            'role' => 'pemilik',
            'password' => 'owner-secret',
        ]);

        $this->post('/', [
            'login' => 'flora',
            'password' => 'owner-secret',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($owner);
        $this->get(route('dashboard'))->assertRedirect(route('owner.dashboard'));
    }

    public function test_tenant_can_register_with_a_gmail_address_and_six_character_password(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Nama akun untuk login')
            ->assertSee('@gmail.com');

        $this->post(route('register.store'), [
            'name' => 'Nama Bebas',
            'username' => 'Penghuni_Baru',
            'email' => 'Penghuni.Baru@gmail.com',
            'password' => '123456',
            'password_confirmation' => '123456',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $tenant = User::where('username', 'penghuni_baru')->firstOrFail();

        $this->assertSame('nama bebas', strtolower($tenant->name));
        $this->assertSame('penghuni.baru@gmail.com', $tenant->email);
        $this->assertSame('tenant', $tenant->role);
        $this->assertGuest();

        $this->post('/', [
            'login' => $tenant->username,
            'password' => '123456',
        ])->assertSessionHasErrors('login');
    }

    public function test_tenant_registration_rejects_non_gmail_addresses_and_short_passwords(): void
    {
        $payload = [
            'name' => 'Penghuni Baru',
            'username' => 'penghuni_baru',
            'email' => 'penghuni@example.com',
            'password' => '12345',
            'password_confirmation' => '12345',
        ];

        $this->post(route('register.store'), $payload)
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertDatabaseMissing('users', ['username' => 'penghuni_baru']);
    }

    public function test_admin_can_link_a_registered_account_to_an_active_tenant(): void
    {
        $tenant = User::factory()->create([
            'name' => 'Penghuni Baru',
            'username' => 'penghuni_baru',
            'email' => 'penghuni.baru@gmail.com',
            'role' => 'tenant',
        ]);

        $branchId = DB::table('cabang')->insertGetId([
            'nama_cabang' => 'Kost Test',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $roomId = DB::table('kamar')->insertGetId([
            'nomor_kamar' => 'A-02',
            'tipe_kamar' => 'Standar',
            'harga' => 1000000,
            'status' => 'tersedia',
            'cabang_id' => $branchId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.penghuni.create'))
            ->assertOk()
            ->assertSee('penghuni.baru@gmail.com');

        $this->post(route('admin.penghuni.store'), [
            'id_kamar' => $roomId,
            'user_id' => $tenant->id,
            'nama' => 'Penghuni Baru',
            'status' => 'aktif',
        ])->assertRedirect(route('admin.penghuni'));

        $this->assertDatabaseHas('penghuni', [
            'user_id' => $tenant->id,
            'status' => 'aktif',
        ]);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->post('/', [
            'login' => $tenant->username,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($tenant);
        $this->get(route('dashboard'))->assertRedirect(route('tenant.dashboard'));
    }

    public function test_tenant_login_requires_an_active_linked_tenant_account(): void
    {
        $tenant = User::factory()->create([
            'role' => 'tenant',
            'password' => 'tenant-secret',
        ]);

        $branchId = DB::table('cabang')->insertGetId([
            'nama_cabang' => 'Kost Test',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $roomId = DB::table('kamar')->insertGetId([
            'nomor_kamar' => 'A-01',
            'tipe_kamar' => 'Standar',
            'harga' => 1000000,
            'status' => 'terisi',
            'cabang_id' => $branchId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('penghuni')->insert([
            'id_kamar' => $roomId,
            'user_id' => $tenant->id,
            'nama' => $tenant->name,
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->post('/', [
            'login' => $tenant->email,
            'password' => 'tenant-secret',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($tenant);
        $this->get(route('dashboard'))->assertRedirect(route('tenant.dashboard'));
    }

    public function test_login_is_required_for_dashboards_and_tenant_cannot_open_admin_routes(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('tenant.dashboard'))->assertRedirect(route('login'));
        $this->get(route('landing'))->assertRedirect(route('login'));

        $tenant = User::factory()->create(['role' => 'tenant']);

        $this->actingAs($tenant)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_logout_clears_the_authenticated_session(): void
    {
        $user = User::factory()->create(['role' => 'pemilik']);

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
