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
            // Statistik kamar
            $totalKamar = Kamar::count();

            $kamarTerisi = Kamar::where('status', 'terisi')->count();

            // Kamar yang belum terisi dihitung dari total dikurangi kamar terisi
            $kamarTersedia = max(0, $totalKamar - $kamarTerisi);

            // Statistik penghuni
            $totalPenghuni = Penghuni::where('status', 'aktif')->count();

            // Statistik pembayaran
            $belumBayar = Pembayaran::where('status', 'belum_bayar')->count();

            $sudahBayar = Pembayaran::where('status', 'sudah_bayar')->count();

            // Statistik akun penghuni
            $akunPenghuniBelumTerhubung = User::query()
                ->where('role', 'tenant')
                ->whereDoesntHave('penghuni')
                ->count();

            return view('admin.dashboard', compact(
                'totalKamar',
                'kamarTerisi',
                'kamarTersedia',
                'totalPenghuni',
                'belumBayar',
                'sudahBayar',
                'akunPenghuniBelumTerhubung'
            ));
        }
}