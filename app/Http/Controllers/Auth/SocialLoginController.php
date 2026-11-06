<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class SocialLoginController extends Controller
{
    private const PROVIDERS = ['google', 'facebook'];

    public function redirect(string $provider): RedirectResponse
    {
        abort_unless(in_array($provider, self::PROVIDERS, true), 404);

        if (!$this->providerIsConfigured($provider)) {
            return redirect()->route('login')
                ->withErrors(['social' => 'Login sosial belum dikonfigurasi. Silakan gunakan form login biasa.']);
        }

        $socialite = Socialite::driver($provider);

        if ($provider === 'facebook') {
            $socialite->scopes(['email']);
        } else {
            $socialite->scopes(['openid', 'email', 'profile']);
        }

        return $socialite->redirect();
    }

    public function callback(Request $request, string $provider): RedirectResponse
    {
        abort_unless(in_array($provider, self::PROVIDERS, true), 404);

        if ($request->filled('error')) {
            return redirect()->route('login')
                ->withErrors(['social' => 'Login sosial dibatalkan. Kamu bisa mencoba lagi atau menggunakan form login biasa.']);
        }

        if (!$this->providerIsConfigured($provider)) {
            return redirect()->route('login')
                ->withErrors(['social' => 'Login sosial belum dikonfigurasi. Silakan gunakan form login biasa.']);
        }

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (InvalidStateException) {
            return redirect()->route('login')
                ->withErrors(['social' => 'Sesi login sosial sudah kedaluwarsa. Silakan coba lagi.']);
        } catch (GuzzleException) {
            return redirect()->route('login')
                ->withErrors(['social' => 'Tidak dapat menghubungi layanan login sosial. Silakan coba lagi nanti.']);
        }

        $email = strtolower(trim((string) $socialUser->getEmail()));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->route('login')
                ->withErrors(['social' => 'Provider tidak memberikan email yang valid. Gunakan form daftar atau login biasa.']);
        }

        if ($provider === 'google' && !($socialUser->user['email_verified'] ?? false)) {
            return redirect()->route('login')
                ->withErrors(['social' => 'Email Google belum terverifikasi. Verifikasi email di Google, lalu coba lagi.']);
        }

        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();

        if (!$user && !str_ends_with($email, '@gmail.com')) {
            return redirect()->route('login')
                ->withErrors(['social' => 'Pendaftaran penghuni memerlukan email @gmail.com. Silakan coba dengan akun Gmail.']);
        }

        if ($user && $user->role !== 'tenant') {
            return redirect()->route('login')
                ->withErrors(['social' => 'Email ini terdaftar untuk akun admin atau pemilik. Masuk menggunakan form biasa.']);
        }

        if (!$user) {
            $user = DB::transaction(function () use ($socialUser, $email): User {
                $name = trim((string) $socialUser->getName()) ?: Str::before($email, '@');

                return User::create([
                    'name' => $name,
                    'username' => $this->availableUsername($email),
                    'email' => $email,
                    'password' => Str::random(48),
                    'role' => 'tenant',
                ]);
            });
            $user->forceFill(['email_verified_at' => now()])->save();

            return redirect()->route('login')->with(
                'status',
                'Akun penghuni berhasil dibuat. Minta admin/pemilik menghubungkan akun ini ke data penghuni aktif sebelum login.'
            );
        }

        if (!$user->email_verified_at) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        $penghuniAktif = DB::table('penghuni')
            ->where('user_id', $user->id)
            ->where('status', 'aktif')
            ->exists();

        if (!$penghuniAktif) {
            return redirect()->route('login')->with(
                'status',
                'Akun dikenali, tetapi belum dihubungkan ke data penghuni aktif. Minta admin menghubungkan akunmu melalui menu Data Penghuni.'
            );
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    private function providerIsConfigured(string $provider): bool
    {
        return filled(config("services.{$provider}.client_id"))
            && filled(config("services.{$provider}.client_secret"))
            && filled(config("services.{$provider}.redirect"));
    }

    private function availableUsername(string $email): string
    {
        $base = Str::lower((string) preg_replace(
            '/[^a-zA-Z0-9_-]+/',
            '-',
            Str::before($email, '@')
        ));
        $base = trim(substr($base, 0, 50), '-_');
        $base = $base !== '' ? $base : 'penghuni';
        $username = $base;
        $suffix = 2;

        while (User::query()->where('username', $username)->exists()) {
            $suffixText = '-'.$suffix++;
            $username = substr($base, 0, 50 - strlen($suffixText)).$suffixText;
        }

        return $username;
    }
}
