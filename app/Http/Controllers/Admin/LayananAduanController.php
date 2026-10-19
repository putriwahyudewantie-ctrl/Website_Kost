<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LayananAduanController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('pengaduan')
            ->leftJoin('penghuni', 'pengaduan.id_penghuni', '=', 'penghuni.id')
            ->select(
                'pengaduan.*',
                'penghuni.nama as nama_penghuni'
            );

        // Pencarian berdasarkan nama penghuni atau judul aduan
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('penghuni.nama', 'like', "%{$cari}%")
                    ->orWhere('pengaduan.judul', 'like', "%{$cari}%");
            });
        }

        // Filter berdasarkan status aduan
        if ($request->filled('status')) {
            $query->where('pengaduan.status', $request->status);
        }

        $aduan = $query
            ->orderByDesc('pengaduan.created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.layanan-aduan.index', compact('aduan'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai',
        ]);

        DB::table('pengaduan')
            ->where('id', $id)
            ->update([
                'status' => $request->status,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.layanan-aduan')
            ->with('success', 'Status pengaduan berhasil diperbarui.');
    }
}
