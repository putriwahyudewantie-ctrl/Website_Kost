<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class ArsipPembayaranController extends Controller
{
    public function index(Request $request)
    {
        $query = Pembayaran::with('penghuni.kamar')
            ->orderByDesc('tanggal_jatuh_tempo');

        // Pencarian berdasarkan nama penghuni atau nomor kamar
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->whereHas('penghuni', function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                    ->orWhereHas('kamar', function ($k) use ($cari) {
                        $k->where('nomor_kamar', 'like', "%{$cari}%");
                    });
            });
        }

        // Filter status pembayaran
        if ($request->filled('status') &&
            in_array($request->status, ['sudah_bayar', 'belum_bayar'])) {
            $query->where('status', $request->status);
        }

        $pembayaran = $query->paginate(10)->withQueryString();

        return view('admin.pembayaran.arsip', compact('pembayaran'));
    }
}
