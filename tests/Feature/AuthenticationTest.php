<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_links_to_login_and_login_accepts_named_accounts(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Kelola Bisnis Kost Lebih Rapi')
            ->assertSee(route('register'))
            ->assertSee(route('login'));
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Nama akun atau email');

        $owner = User::factory()->create([
            'name' => 'Flora',
            'username' => 'flora',
            'email' => 'flora@kostgo.local',
            'role' => 'pemilik',
            'password' => 'owner-secret',
        ]);

        $this->post(route('login.store'), [
            'login' => 'flora',
            'password' => 'owner-secret',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($owner);
        $this->get(route('dashboard'))->assertRedirect(route('owner.dashboard'));
    }

    public function test_all_seeded_owner_accounts_can_login_with_the_configured_password(): void
    {
        config()->set('auth.default_accounts.owner_password', '123asd');

        $this->seed(\Database\Seeders\AccountSeeder::class);

        foreach (['adit', 'flora', 'rasya', 'dewanti'] as $username) {
            $owner = User::where('username', $username)->firstOrFail();

            $this->post(route('login.store'), [
                'login' => ucfirst($username),
                'password' => '123asd',
            ])->assertRedirect(route('dashboard'));

            $this->assertAuthenticatedAs($owner);
            $this->get(route('dashboard'))->assertRedirect(route('owner.dashboard'));
            $this->post(route('logout'))->assertRedirect(route('login'));
        }
    }

    public function test_admin_registration_url_redirects_to_login_without_creating_an_admin_account(): void
    {
        $this->get(route('admin.register'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Pendaftaran akun admin tidak tersedia. Masuk menggunakan akun admin yang sudah disiapkan.');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_tenant_can_register_with_a_gmail_address_and_password_meeting_the_policy(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Nama akun untuk login')
            ->assertSee('@gmail.com');

        $this->post(route('register.store'), [
            'name' => 'Nama Bebas',
            'username' => 'Penghuni_Baru',
            'email' => 'Penghuni.Baru@gmail.com',
            'password' => 'Penghuni-2026!',
            'password_confirmation' => 'Penghuni-2026!',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $tenant = User::where('username', 'penghuni_baru')->firstOrFail();

        $this->assertSame('nama bebas', strtolower($tenant->name));
        $this->assertSame('penghuni.baru@gmail.com', $tenant->email);
        $this->assertSame('tenant', $tenant->role);
        $this->assertGuest();

        $this->post(route('login.store'), [
            'login' => $tenant->username,
            'password' => 'Penghuni-2026!',
        ])->assertSessionHasErrors('login');
    }

    public function test_tenant_can_choose_gmail_and_password_then_login_after_admin_links_room(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Nama Penghuni Bebas',
            'username' => 'penghuni_pilihan',
            'email' => 'Nama.Penghuni+Kost@gmail.com',
            'password' => 'Pilihan-2026!Kost',
            'password_confirmation' => 'Pilihan-2026!Kost',
        ])->assertRedirect(route('login'));

        $tenant = User::where('username', 'penghuni_pilihan')->firstOrFail();

        $this->assertSame('Nama Penghuni Bebas', $tenant->name);
        $this->assertSame('nama.penghuni+kost@gmail.com', $tenant->email);
        $this->assertSame('tenant', $tenant->role);
        $this->assertTrue(Hash::check('Pilihan-2026!Kost', $tenant->password));

        $roomId = DB::table('kamar')->insertGetId([
            'nomor_kamar' => 'T-01',
            'tipe_kamar' => 'Standar',
            'harga' => 1000000,
            'status' => 'tersedia',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->post(route('admin.penghuni.store'), [
                'id_kamar' => $roomId,
                'user_id' => $tenant->id,
                'nama' => $tenant->name,
                'status' => 'aktif',
            ])
            ->assertRedirect(route('admin.penghuni'));

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->post(route('login.store'), [
            'login' => $tenant->email,
            'password' => 'Pilihan-2026!Kost',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($tenant);
        $this->get(route('dashboard'))->assertRedirect(route('tenant.dashboard'));
        $this->get(route('tenant.dashboard'))
            ->assertOk()
            ->assertSee('Kamar T-01');
    }

    public function test_tenant_registration_rejects_non_gmail_addresses_and_passwords_that_break_the_policy(): void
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

    public function test_tenant_registration_enforces_username_rules(): void
    {
        foreach (['.penghuni', 'penghuni.', 'penghuni-baru', 'admin'] as $username) {
            $this->post(route('register.store'), [
                'name' => 'Penghuni Baru',
                'username' => $username,
                'email' => 'penghuni@example.com',
                'password' => 'Pilihan-2026!',
                'password_confirmation' => 'Pilihan-2026!',
            ])->assertSessionHasErrors('username');
        }

        $this->assertDatabaseCount('users', 0);
    }

    public function test_tenant_registration_rejects_passwords_with_missing_character_classes_or_forbidden_patterns(): void
    {
        foreach ([
            'lowercase-2026!',
            'UPPERCASE-2026!',
            'NoDigits-Here!',
            'NoSymbol2026',
            'Has Space-2026!',
            "Emoji-2026!\xF0\x9F\x99\x82",
            'Password-2026!',
            'User.penghuni_baru-2026!',
            'User-12345678!',
            'Short1!',
            'ThisPasswordIsDefinitelyWayTooLong-2026!',
        ] as $index => $password) {
            $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.'.($index + 1)])
                ->post(route('register.store'), [
                'name' => 'Penghuni Baru',
                'username' => 'penghuni_baru',
                'email' => 'penghuni@example.com',
                'password' => $password,
                'password_confirmation' => $password,
            ])->assertSessionHasErrors('password');
        }

        $this->assertDatabaseCount('users', 0);
    }

    public function test_unlinked_tenant_login_explains_that_admin_must_connect_the_account(): void
    {
        $tenant = User::factory()->create([
            'role' => 'tenant',
            'password' => 'tenant-secret',
        ]);

        $this->post(route('login.store'), [
            'login' => $tenant->email,
            'password' => 'tenant-secret',
        ])->assertSessionHasErrors([
            'login' => 'Password benar, tetapi akun ini belum ditautkan ke data penghuni aktif dan kamar. Minta admin menghubungkan akunmu melalui menu Data Penghuni.',
        ]);

        $this->assertGuest();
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

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('1')
            ->assertSee('akun belum terhubung')
            ->assertSee(route('admin.penghuni.create'));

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

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('0')
            ->assertSee('akun belum terhubung');

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->post(route('login.store'), [
            'login' => $tenant->username,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($tenant);
        $this->get(route('dashboard'))->assertRedirect(route('tenant.dashboard'));
        $this->get(route('tenant.dashboard'))
            ->assertOk()
            ->assertSee('Kost Test')
            ->assertSee('Kamar A-02');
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

        $this->post(route('login.store'), [
            'login' => $tenant->email,
            'password' => 'tenant-secret',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($tenant);
        $this->get(route('dashboard'))->assertRedirect(route('tenant.dashboard'));
    }

    public function test_tenant_can_login_when_email_case_differs_from_database_value(): void
    {
        $tenant = User::factory()->create([
            'username' => 'TenantCase',
            'email' => 'Tenant.Case@Gmail.com',
            'role' => 'tenant',
            'password' => 'tenant-secret',
        ]);

        $roomId = DB::table('kamar')->insertGetId([
            'nomor_kamar' => 'C-01',
            'tipe_kamar' => 'Standar',
            'harga' => 1000000,
            'status' => 'terisi',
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

        $this->post(route('login.store'), [
            'login' => 'tenant.case@gmail.com',
            'password' => 'tenant-secret',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($tenant);
        $this->get(route('dashboard'))->assertRedirect(route('tenant.dashboard'));
    }

    public function test_tenant_pages_work_for_a_room_without_a_branch_assignment(): void
    {
        $tenant = User::factory()->create(['role' => 'tenant']);

        $roomId = DB::table('kamar')->insertGetId([
            'nomor_kamar' => 'B-01',
            'tipe_kamar' => 'Standar',
            'harga' => 1000000,
            'status' => 'terisi',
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

        $this->actingAs($tenant)
            ->get(route('tenant.dashboard'))
            ->assertOk()
            ->assertSee('KostKu')
            ->assertSee('id="tenantMenuTrigger"', false);

        $this->get(route('tenant.rooms.index'))
            ->assertOk()
            ->assertSee('id="tenantMenuTrigger"', false);
        $this->get(route('tenant.complaints.index'))
            ->assertOk()
            ->assertSee('id="tenantMenuTrigger"', false);
        $this->get(route('tenant.complaints.create'))
            ->assertOk()
            ->assertSee('id="tenantMenuTrigger"', false);
        $this->get(route('tenant.profile.index'))
            ->assertOk()
            ->assertSee('id="tenantMenuTrigger"', false);
    }

    public function test_login_is_required_for_dashboards_and_tenant_cannot_open_admin_routes(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('tenant.dashboard'))->assertRedirect(route('login'));
        $this->get('/landing')->assertRedirect(route('landing'));

        $tenant = User::factory()->create(['role' => 'tenant']);

        $this->actingAs($tenant)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_owner_can_monitor_but_cannot_access_admin_management_actions(): void
    {
        $owner = User::factory()->create(['role' => 'pemilik']);

        $branchId = DB::table('cabang')->insertGetId([
            'nama_cabang' => 'Kost Test',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $roomId = DB::table('kamar')->insertGetId([
            'nomor_kamar' => 'A-03',
            'tipe_kamar' => 'Standar',
            'harga' => 1000000,
            'status' => 'terisi',
            'cabang_id' => $branchId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $occupantId = DB::table('penghuni')->insertGetId([
            'id_kamar' => $roomId,
            'nama' => 'Penghuni Test',
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $complaintId = DB::table('pengaduan')->insertGetId([
            'id_penghuni' => $occupantId,
            'judul' => 'Lampu rusak',
            'isi_pengaduan' => 'Lampu kamar mati',
            'status' => 'menunggu',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($owner)
            ->get(route('owner.dashboard'))
            ->assertOk()
            ->assertViewIs('owner.dashboard')
            ->assertSee('Pantauan keseluruhan')
            ->assertSee('Mode pemantauan')
            ->assertDontSee('Pengingat Pembayaran')
            ->assertDontSee(route('admin.notifikasi-whatsapp'));

        $this->get(route('admin.kamar'))
            ->assertOk()
            ->assertDontSee('Tambah Kamar')
            ->assertDontSee('Hapus')
            ->assertDontSee('Edit')
            ->assertSee(route('admin.kamar.show', $roomId))
            ->assertDontSee(route('admin.kamar.edit', $roomId));

        $this->get(route('admin.penghuni'))
            ->assertOk()
            ->assertDontSee('Tambah Penghuni')
            ->assertDontSee('Arsipkan')
            ->assertSee(route('admin.penghuni.show', $occupantId))
            ->assertDontSee(route('admin.penghuni.edit', $occupantId));

        $this->get(route('admin.layanan-aduan'))
            ->assertOk()
            ->assertSee('Lampu rusak')
            ->assertDontSee(route('admin.layanan-aduan.update-status', $complaintId));

        $this->get(route('admin.kamar.create'))->assertForbidden();
        $this->post(route('admin.kamar.store'), [])->assertForbidden();
        $this->get(route('admin.penghuni.create'))->assertForbidden();
        $this->put(route('admin.penghuni.nonaktifkan', 1))->assertForbidden();
        $this->get(route('admin.notifikasi-whatsapp'))->assertForbidden();
        $this->patch(route('admin.layanan-aduan.update-status', 1), [
            'status' => 'selesai',
        ])->assertForbidden();
        $this->get(route('admin.dashboard'))->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.kamar.create'))
            ->assertOk();

        $this->get(route('admin.penghuni.edit', $occupantId))
            ->assertOk();

        $this->patch(route('admin.layanan-aduan.update-status', $complaintId), [
            'status' => 'diproses',
        ])->assertRedirect(route('admin.layanan-aduan'));

        $this->assertDatabaseHas('pengaduan', [
            'id' => $complaintId,
            'status' => 'diproses',
        ]);
    }

    public function test_room_detail_hides_photo_records_when_the_stored_files_are_missing(): void
    {
        $roomId = DB::table('kamar')->insertGetId([
            'nomor_kamar' => 'C-01',
            'tipe_kamar' => 'Standar',
            'harga' => 1000000,
            'status' => 'tersedia',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('foto_kamar')->insert([
            'id_kamar' => $roomId,
            'foto' => 'kamar/missing-room-photo.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.kamar.show', $roomId))
            ->assertOk()
            ->assertSee(asset('assets/Kamar_Standar.png'), false)
            ->assertDontSee('kamar/missing-room-photo.jpg');
    }

    public function test_admin_room_type_changes_only_apply_after_owner_approval(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'pemilik']);

        $this->actingAs($admin)
            ->get(route('admin.kamar.create'))
            ->assertOk()
            ->assertSee('Standar (A-01, A-02, ...)')
            ->assertSee('Premium (B-01, B-02, ...)')
            ->assertSee('Eksklusif (C-01, C-02, ...)');

        $this->post(route('admin.kamar.store'), [
            'tipe_kamar' => 'Standar',
            'harga' => 1,
            'status' => 'tersedia',
            'keterangan' => 'fasilitas tidak sesuai',
        ])->assertRedirect(route('admin.kamar'));

        $standardRoom = DB::table('kamar')->where('nomor_kamar', 'A-01')->first();
        $this->assertNotNull($standardRoom);
        $this->assertSame(1000000, $standardRoom->harga);
        $this->assertSame(
            'Kamar mandi luar, Kasur, Lemari pakaian, Meja belajar',
            $standardRoom->keterangan
        );

        $this->post(route('admin.kamar.store'), [
            'tipe_kamar' => 'Premium',
            'harga' => 1,
            'status' => 'tersedia',
        ])->assertRedirect(route('admin.kamar'));
        $this->assertDatabaseHas('kamar', [
            'nomor_kamar' => 'B-01',
            'tipe_kamar' => 'Premium',
            'harga' => 1200000,
            'keterangan' => 'Kamar mandi dalam, Kasur, AC, Lemari pakaian, Wi-Fi, Meja belajar',
        ]);

        $this->post(route('admin.kamar.store'), [
            'tipe_kamar' => 'Eksklusif',
            'harga' => 1,
            'status' => 'tersedia',
        ])->assertRedirect(route('admin.kamar'));
        $this->assertDatabaseHas('kamar', [
            'nomor_kamar' => 'C-01',
            'tipe_kamar' => 'Eksklusif',
            'harga' => 1500000,
            'keterangan' => 'Kamar mandi dalam, Wi-Fi, Lemari pakaian, Kasur, Listrik, Meja belajar',
        ]);

        $this->put(route('admin.kamar.update', $standardRoom->id), [
            'tipe_kamar' => 'Premium',
            'harga' => 1200000,
            'keterangan' => 'Kamar mandi dalam, Kasur, AC, Lemari pakaian, Wi-Fi, Meja belajar',
            'status' => 'tersedia',
        ])->assertRedirect(route('admin.kamar'));

        $this->assertDatabaseHas('kamar', [
            'id' => $standardRoom->id,
            'nomor_kamar' => 'A-01',
            'tipe_kamar' => 'Standar',
            'harga' => 1000000,
        ]);

        $requestId = DB::table('permintaan_perubahan_kamar')->value('id');
        $this->actingAs($owner)
            ->post(route('owner.persetujuan-perubahan.approve', $requestId))
            ->assertRedirect(route('owner.persetujuan-perubahan'));

        $this->assertDatabaseHas('kamar', [
            'id' => $standardRoom->id,
            'nomor_kamar' => 'B-02',
            'tipe_kamar' => 'Premium',
            'harga' => 1200000,
            'keterangan' => 'Kamar mandi dalam, Kasur, AC, Lemari pakaian, Wi-Fi, Meja belajar',
        ]);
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