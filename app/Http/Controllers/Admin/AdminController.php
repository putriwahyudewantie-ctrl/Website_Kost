<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Pembayaran;
use App\Models\Pengaduan;
use App\Models\PermintaanPerubahanKamar;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalKamar = Kamar::count();
        $kamarTerisi = Kamar::where('status', 'terisi')->count();
        $kamarTersedia = Kamar::where('status', 'tersedia')->count();
        $kamarPerbaikan = Kamar::where('status', 'perbaikan')->count();

        $totalPenghuni = Penghuni::where('status', 'aktif')->count();
        $belumBayar = Pembayaran::where('status', 'belum_bayar')->count();
        $sudahBayar = Pembayaran::where('status', 'sudah_bayar')->count();
        $akunPenghuniBelumTerhubung = User::query()
            ->where('role', 'tenant')
            ->whereDoesntHave('penghuni')
            ->count();

        if (auth()->user()->role === 'pemilik') {
            $aduanAktif = Pengaduan::whereIn('status', ['menunggu', 'diproses'])->count();
            $jumlahPersetujuanMenunggu = PermintaanPerubahanKamar::where('status', 'menunggu')->count();
            $pendapatanBulanIni = Pembayaran::query()
                ->where('status', 'sudah_bayar')
                ->whereNotNull('tanggal_bayar')
                ->whereMonth('tanggal_bayar', now()->month)
                ->whereYear('tanggal_bayar', now()->year)
                ->sum('jumlah');

            return view('owner.dashboard', compact(
                'totalKamar',
                'kamarTerisi',
                'kamarTersedia',
                'kamarPerbaikan',
                'totalPenghuni',
                'belumBayar',
                'sudahBayar',
                'aduanAktif',
                'jumlahPersetujuanMenunggu',
                'pendapatanBulanIni'
            ));
        }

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