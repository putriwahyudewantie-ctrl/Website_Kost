<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SessionController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('tenant.login');
    }

    public function registration(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('tenant.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $request->merge([
            'username' => is_string($request->input('username'))
                ? strtolower($request->input('username'))
                : $request->input('username'),
            'email' => is_string($request->input('email'))
                ? strtolower(trim($request->input('email')))
                : $request->input('email'),
        ]);

        $username = $request->input('username');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'min:3',
                'max:30',
                'regex:/\A(?!\.)(?!.*\.$)[a-z0-9._]{3,30}\z/',
                'not_in:admin,official,support',
                Rule::unique('users', 'username'),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'regex:/^[^@\s]+@gmail\.com$/i',
                Rule::unique('users', 'email'),
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'max:32',
                'ascii',
                'regex:/\A(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9])[!-~]{8,32}\z/',
                static function ($attribute, $value, $fail) use ($username) {
                    if (! is_string($value)) {
                        return;
                    }

                    if (preg_match('/[^\x00-\x7F]/', $value) === 1) {
                        $fail('Password tidak boleh memakai emoji atau karakter non-standar.');

                        return;
                    }

                    $password = strtolower($value);
                    $predictableSequences = ['0123456789', '12345678', '23456789', '34567890', '98765432', '87654321', '76543210'];

                    if (
                        (is_string($username) && strlen($username) >= 4 && str_contains($password, $username))
                        || str_contains($password, 'password')
                        || collect($predictableSequences)->contains(fn ($sequence) => str_contains($password, $sequence))
                    ) {
                        $fail('Password tidak boleh memuat nama akun, kata "password", atau urutan angka yang mudah ditebak.');
                    }
                },
                'confirmed',
            ],
        ], [
            'username.regex' => 'Nama akun harus 3–30 karakter, hanya berisi huruf, angka, titik, atau garis bawah, dan tidak boleh diawali/diakhiri titik.',
            'username.not_in' => 'Nama akun tersebut tidak dapat digunakan.',
            'email.regex' => 'Pendaftaran penghuni hanya menerima alamat email @gmail.com.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.max' => 'Password maksimal 32 karakter.',
            'password.ascii' => 'Password tidak boleh memakai emoji atau karakter non-standar.',
            'password.regex' => 'Password harus 8–32 karakter tanpa spasi atau emoji, serta mengandung huruf besar, huruf kecil, angka, dan simbol.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => strtolower($validated['username']),
            'email' => strtolower($validated['email']),
            'password' => $validated['password'],
            'role' => 'tenant',
        ]);

        return redirect()
            ->route('login')
            ->with('status', 'Akun berhasil dibuat. Minta admin/pemilik menghubungkan akun ini ke data penghuni aktif sebelum login.');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'login' => ['nullable', 'required_without:email', 'string', 'max:255'],
            'email' => ['nullable', 'required_without:login', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $inputName = $request->filled('login') ? 'login' : 'email';
        $identifier = trim($validated[$inputName]);
        $field = filter_var($identifier, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'username';
        $normalizedIdentifier = mb_strtolower($identifier);

        if (!Auth::attempt([
            $field => static fn ($query) => $query->whereRaw(
                'LOWER('.$field.') = ?',
                [$normalizedIdentifier]
            ),
            'password' => $validated['password'],
        ])) {
            return back()
                ->withErrors([$inputName => 'Nama akun/email atau password salah.'])
                ->onlyInput($inputName);
        }

        $request->session()->regenerate();

        if (Auth::user()->role === 'tenant') {
            $penghuniAktif = DB::table('penghuni')
                ->where('user_id', Auth::id())
                ->where('status', 'aktif')
                ->exists();

            if (!$penghuniAktif) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withErrors([
                        $inputName => 'Password benar, tetapi akun ini belum ditautkan ke data penghuni aktif dan kamar. Minta admin menghubungkan akunmu melalui menu Data Penghuni.',
                    ])
                    ->onlyInput($inputName);
            }
        }

        return redirect()->route('dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function dashboard(): RedirectResponse
    {
        return match (Auth::user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'pemilik' => redirect()->route('owner.dashboard'),
            default => redirect()->route('tenant.dashboard'),
        };
    }
}
