<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;

class NotifikasiWhatsAppController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::with('penghuni.kamar')
            ->where('status', 'belum_bayar')
            ->orderBy('tanggal_jatuh_tempo')
            ->get();

        return view('admin.notifikasi-whatsapp.index', compact('pembayaran'));
    }
}
