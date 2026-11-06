<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialUser;
use Mockery;
use Tests\TestCase;

class SocialLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_social_buttons_are_clickable_without_provider_credentials_and_explain_setup(): void
    {
        config([
            'services.google.client_id' => null,
            'services.google.client_secret' => null,
            'services.facebook.client_id' => null,
            'services.facebook.client_secret' => null,
        ]);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('social.redirect', 'google'), false)
            ->assertSee(route('social.redirect', 'facebook'), false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee(route('social.redirect', 'google'), false)
            ->assertSee(route('social.redirect', 'facebook'), false);

        $this->get(route('social.redirect', 'google'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'social' => 'Login sosial belum dikonfigurasi. Silakan gunakan form login biasa.',
            ]);
    }

    public function test_social_buttons_are_shown_on_login_and_registration_when_configured(): void
    {
        $this->configureSocialProviders();

        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('social.redirect', 'google'), false)
            ->assertSee(route('social.redirect', 'facebook'), false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee(route('social.redirect', 'google'), false)
            ->assertSee(route('social.redirect', 'facebook'), false)
            ->assertSee(route('register.store'), false);
    }

    public function test_google_can_create_a_tenant_account_but_does_not_bypass_admin_linking(): void
    {
        $this->configureSocialProviders();
        $this->mockSocialUser('google', [
            'email' => 'new.tenant@gmail.com',
            'email_verified' => true,
            'name' => 'New Tenant',
        ]);

        $this->get(route('social.callback', 'google'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $user = User::where('email', 'new.tenant@gmail.com')->firstOrFail();
        $this->assertSame('tenant', $user->role);
        $this->assertSame('new-tenant', $user->username);
        $this->assertNotNull($user->email_verified_at);
        $this->assertGuest();
    }

    public function test_google_rejects_an_unverified_email(): void
    {
        $this->configureSocialProviders();
        $this->mockSocialUser('google', [
            'email' => 'unverified@gmail.com',
            'email_verified' => false,
        ]);

        $this->get(route('social.callback', 'google'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('social');

        $this->assertDatabaseMissing('users', ['email' => 'unverified@gmail.com']);
        $this->assertGuest();
    }

    public function test_social_registration_keeps_the_gmail_email_requirement(): void
    {
        $this->configureSocialProviders();
        $this->mockSocialUser('facebook', [
            'email' => 'new.tenant@example.com',
            'name' => 'New Tenant',
        ]);

        $this->get(route('social.callback', 'facebook'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('social');

        $this->assertDatabaseMissing('users', ['email' => 'new.tenant@example.com']);
    }

    public function test_facebook_can_log_in_an_existing_active_tenant_account(): void
    {
        $this->configureSocialProviders();
        $room = Kamar::create([
            'nomor_kamar' => 'A-01',
            'tipe_kamar' => 'Standar',
            'harga' => 1000000,
            'status' => 'terisi',
            'keterangan' => 'Kamar mandi luar',
        ]);
        $tenant = User::factory()->create([
            'email' => 'tenant@example.com',
            'role' => 'tenant',
        ]);
        Penghuni::create([
            'id_kamar' => $room->id,
            'user_id' => $tenant->id,
            'nama' => $tenant->name,
            'status' => 'aktif',
        ]);

        $this->mockSocialUser('facebook', [
            'email' => $tenant->email,
            'name' => $tenant->name,
        ]);

        $this->get(route('social.callback', 'facebook'))
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($tenant);
    }

    public function test_social_login_cannot_authenticate_admin_accounts(): void
    {
        $this->configureSocialProviders();
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);
        $this->mockSocialUser('facebook', [
            'email' => $admin->email,
            'name' => $admin->name,
        ]);

        $this->get(route('social.callback', 'facebook'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('social');

        $this->assertGuest();
    }

    private function configureSocialProviders(): void
    {
        foreach (['google', 'facebook'] as $provider) {
            config([
                "services.{$provider}.client_id" => "{$provider}-client-id",
                "services.{$provider}.client_secret" => "{$provider}-client-secret",
                "services.{$provider}.redirect" => "http://localhost/auth/{$provider}/callback",
            ]);
        }
    }

    private function mockSocialUser(string $providerName, array $attributes): void
    {
        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')
            ->once()
            ->andReturn(SocialUser::fake($attributes));

        Socialite::shouldReceive('driver')
            ->once()
            ->with($providerName)
            ->andReturn($provider);
    }
}
