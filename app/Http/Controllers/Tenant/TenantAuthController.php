<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TenantAuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        if (Auth::check()) {
            $penghuni = DB::table('penghuni')
                ->where('user_id', Auth::id())
                ->where('status', 'aktif')
                ->first();

            if ($penghuni) {
                return redirect()->route('tenant.dashboard');
            }
        }

        return view('tenant.login');
    }

    // Memproses login penghuni
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password salah.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        // Pastikan akun terdaftar sebagai penghuni aktif
        $penghuni = DB::table('penghuni')
            ->where('user_id', Auth::id())
            ->where('status', 'aktif')
            ->first();

        if (!$penghuni) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Akun ini belum terdaftar sebagai penghuni aktif.',
            ])->onlyInput('email');
        }

        return redirect()->route('tenant.dashboard');
    }

    // Logout penghuni
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('tenant.login');
    }
}
