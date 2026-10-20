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
                ? strtolower(trim($request->input('username')))
                : $request->input('username'),
            'email' => is_string($request->input('email'))
                ? strtolower(trim($request->input('email')))
                : $request->input('email'),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'alpha_dash', Rule::unique('users', 'username')],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'regex:/^[^@\s]+@gmail\.com$/i',
                Rule::unique('users', 'email'),
            ],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'username.alpha_dash' => 'Nama akun hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'email.regex' => 'Pendaftaran penghuni hanya menerima alamat email @gmail.com.',
            'password.min' => 'Password minimal 6 karakter.',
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
