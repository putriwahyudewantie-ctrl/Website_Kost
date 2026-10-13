<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;

class PengingatPembayaranController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::with('penghuni.kamar')
            ->where('status', 'belum_bayar')
            ->orderBy('tanggal_jatuh_tempo')
            ->paginate(10);

        return view('admin.pengingat-pembayaran.index', compact('pembayaran'));
    }
}
