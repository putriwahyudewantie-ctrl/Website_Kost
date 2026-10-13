<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TenantDashboardController extends Controller
{
    public function index()
    {
        // Pastikan pengguna sudah login
        if (!Auth::check()) {
            return redirect()->route('tenant.login');
        }

        // Ambil penghuni aktif sesuai akun yang login
        $penghuni = DB::table('penghuni')
            ->where('user_id', Auth::id())
            ->where('status', 'aktif')
            ->first();

        // Akun yang bukan penghuni aktif tidak boleh masuk
        if (!$penghuni) {
            abort(403, 'Akses hanya untuk penghuni aktif.');
        }

        // Cari kamar yang ditempati penghuni
        $kamar = DB::table('kamar')
            ->where('id', $penghuni->id_kamar)
            ->first();

        if (!$kamar) {
            abort(404, 'Kamar penghuni tidak ditemukan.');
        }

        // Tentukan cabang dari kamar penghuni
        $cabang = DB::table('cabang')
            ->where('id', $kamar->cabang_id)
            ->first();

        if (!$cabang) {
            abort(404, 'Cabang kost tidak ditemukan.');
        }

        // Hitung status kamar khusus cabang penghuni
        $jumlahKosong = DB::table('kamar')
            ->where('cabang_id', $cabang->id)
            ->where('status', 'tersedia')
            ->count();

        $jumlahTerisi = DB::table('kamar')
            ->where('cabang_id', $cabang->id)
            ->where('status', 'terisi')
            ->count();

        $jumlahPerbaikan = DB::table('kamar')
            ->where('cabang_id', $cabang->id)
            ->where('status', 'perbaikan')
            ->count();

        // Tampilkan dashboard sesuai cabang penghuni
        return view('tenant.dashboard', compact(
            'penghuni',
            'kamar',
            'cabang',
            'jumlahKosong',
            'jumlahTerisi',
            'jumlahPerbaikan'
        ));
    }
}
