@php
    $socialProviders = collect(['google', 'facebook'])->mapWithKeys(fn ($provider) => [
        $provider => filled(config("services.{$provider}.client_id"))
            && filled(config("services.{$provider}.client_secret"))
            && filled(config("services.{$provider}.redirect")),
    ]);
@endphp

<div class="social-auth" aria-label="Pilihan login sosial">
    @foreach (['google', 'facebook'] as $provider)
        <a class="social-auth-button" href="{{ route('social.redirect', $provider) }}">
            @include('tenant.auth.social-provider-icon', ['provider' => $provider])
            <span>Lanjutkan dengan {{ ucfirst($provider) }}</span>
        </a>
    @endforeach
</div>
<div class="social-divider"><span>atau lanjut dengan email</span></div>
