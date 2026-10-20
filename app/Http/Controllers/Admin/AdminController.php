<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Pembayaran;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalKamar = Kamar::count();

        $kamarTerisi = Kamar::where('status', 'terisi')->count();

        $totalPenghuni = Penghuni::where('status', 'aktif')->count();

        $belumBayar = Pembayaran::where('status', 'belum_bayar')->count();
        $akunPenghuniBelumTerhubung = User::query()
            ->where('role', 'tenant')
            ->whereDoesntHave('penghuni')
            ->count();

        return view('admin.dashboard', compact(
            'totalKamar',
            'kamarTerisi',
            'totalPenghuni',
            'belumBayar',
            'akunPenghuniBelumTerhubung'
        ));
    }
}