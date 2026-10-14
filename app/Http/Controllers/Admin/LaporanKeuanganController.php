<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanKeuanganController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', now()->month);
        $tahun = $request->input('tahun', now()->year);

        $query = Pembayaran::with('penghuni.kamar')
            ->where('status', 'sudah_bayar')
            ->whereNotNull('tanggal_bayar')
            ->whereMonth('tanggal_bayar', $bulan)
            ->whereYear('tanggal_bayar', $tahun);

        $totalPemasukan = (clone $query)->sum('jumlah');
        $jumlahTransaksi = (clone $query)->count();

        $pembayaran = (clone $query)
            ->orderByDesc('tanggal_bayar')
            ->paginate(10)
            ->withQueryString();

        $pemasukanBulanan = Pembayaran::where('status', 'sudah_bayar')
            ->whereNotNull('tanggal_bayar')
            ->whereYear('tanggal_bayar', $tahun)
            ->select(
                DB::raw('MONTH(tanggal_bayar) as bulan'),
                DB::raw('SUM(jumlah) as total')
            )
            ->groupBy(DB::raw('MONTH(tanggal_bayar)'))
            ->pluck('total', 'bulan');

        return view('admin.laporan-keuangan.index', compact(
            'bulan',
            'tahun',
            'totalPemasukan',
            'jumlahTransaksi',
            'pembayaran',
            'pemasukanBulanan'
        ));
    }
}
