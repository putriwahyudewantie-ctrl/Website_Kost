<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TenantProfileController extends Controller
{
    /**
     * Menampilkan Portal Pribadi penghuni KOSTGO.
     */
    public function index()
    {
        // Ambil penghuni aktif sesuai akun yang login.
        $penghuni = DB::table('penghuni')
            ->where('user_id', Auth::id())
            ->where('status', 'aktif')
            ->first();

        if (!$penghuni) {
            abort(403, 'Halaman ini hanya untuk penghuni aktif.');
        }

        // Ambil kamar penghuni.
        $kamar = DB::table('kamar')
            ->where('id', $penghuni->id_kamar)
            ->first();

        if (!$kamar) {
            abort(404, 'Kamar penghuni tidak ditemukan.');
        }

        // Ambil cabang berdasarkan kamar penghuni.
        $cabang = DB::table('cabang')
            ->where('id', $kamar->cabang_id)
            ->first();

        $cabang ??= (object) [
            'id' => null,
            'nama_cabang' => 'KostKu',
        ];

        // Ambil seluruh data pembayaran milik penghuni ini saja.
        $pembayaran = DB::table('pembayaran')
            ->where('id_penghuni', $penghuni->id)
            ->orderByDesc('tanggal_jatuh_tempo')
            ->orderByDesc('id')
            ->get();

        // Tagihan yang belum dibayar.
        $tagihan = $pembayaran
            ->where('status', 'belum_bayar')
            ->values();

        // Transaksi yang sudah dibayar.
        $riwayatPembayaran = $pembayaran
            ->where('status', 'sudah_bayar')
            ->values();

        // Jumlah seluruh tagihan yang belum dibayar.
        $totalTagihan = $tagihan->sum('jumlah');

        // Total nominal pembayaran yang sudah dibayar.
        $totalDibayar = $riwayatPembayaran->sum('jumlah');

        return view('tenant.profile.index', compact(
            'penghuni',
            'kamar',
            'cabang',
            'pembayaran',
            'tagihan',
            'riwayatPembayaran',
            'totalTagihan',
            'totalDibayar'
        ));
    }
}
