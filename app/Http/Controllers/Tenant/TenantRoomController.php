<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TenantRoomController extends Controller
{
    public function index()
    {
        // Ambil data penghuni aktif berdasarkan akun yang login.
        $penghuni = DB::table('penghuni')
            ->where('user_id', Auth::id())
            ->where('status', 'aktif')
            ->first();

        if (!$penghuni) {
            abort(403, 'Halaman ini hanya untuk penghuni aktif.');
        }

        // Cari kamar yang ditempati penghuni.
        $kamar = DB::table('kamar')
            ->where('id', $penghuni->id_kamar)
            ->first();

        if (!$kamar) {
            abort(404, 'Kamar penghuni tidak ditemukan.');
        }

        // Tentukan cabang berdasarkan kamar, bukan dari input pengguna.
        $cabang = DB::table('cabang')
            ->where('id', $kamar->cabang_id)
            ->first();

        $cabang ??= (object) [
            'id' => null,
            'nama_cabang' => 'KostKu',
        ];

        // Hanya ambil daftar kamar dalam cabang penghuni tersebut.
        $daftarKamar = DB::table('kamar')
            ->where('cabang_id', $cabang->id)
            ->orderBy('nomor_kamar')
            ->get();

        // Hitung status kamar dalam cabang yang sama.
        $jumlahKosong = $daftarKamar
            ->where('status', 'tersedia')
            ->count();

        $jumlahTerisi = $daftarKamar
            ->where('status', 'terisi')
            ->count();

        $jumlahPerbaikan = $daftarKamar
            ->where('status', 'perbaikan')
            ->count();

        return view('tenant.rooms.index', compact(
            'penghuni',
            'kamar',
            'cabang',
            'daftarKamar',
            'jumlahKosong',
            'jumlahTerisi',
            'jumlahPerbaikan'
        ));
    }
}
