<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penghuni;
use App\Models\Kamar;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenghuniController extends Controller
{
    public function index()
    {
        $penghuni = Penghuni::with('kamar')
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        return view('admin.penghuni.index', compact('penghuni'));
    }

    public function create()
    {
        $kamar = Kamar::where('status', 'tersedia')
            ->orderBy('nomor_kamar')
            ->get();

        $akunPenghuni = User::query()
            ->where('role', 'tenant')
            ->whereDoesntHave('penghuni')
            ->orderBy('name')
            ->get();

        return view('admin.penghuni.create', compact('kamar', 'akunPenghuni'));
    }

    public function edit($id)
    {
        $penghuni = Penghuni::findOrFail($id);

        $kamar = Kamar::where('status', 'tersedia')
            ->orWhere('id', $penghuni->id_kamar)
            ->orderBy('nomor_kamar')
            ->get();

        $akunPenghuni = User::query()
            ->where('role', 'tenant')
            ->where(function ($query) use ($penghuni) {
                $query->whereDoesntHave('penghuni')
                    ->orWhere('id', $penghuni->user_id);
            })
            ->orderBy('name')
            ->get();

        return view('admin.penghuni.edit', compact('penghuni', 'kamar', 'akunPenghuni'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kamar' => 'required|exists:kamar,id',
            'user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', 'tenant'),
                Rule::unique('penghuni', 'user_id'),
            ],
            'nama' => 'required',
            'no_hp' => 'nullable',
            'alamat' => 'nullable',
            'tanggal_masuk' => 'nullable|date',
            'tanggal_keluar' => 'nullable|date|after_or_equal:tanggal_masuk',
            'status' => 'required|in:aktif,tidak_aktif',
        ]);

        $penghuni = Penghuni::create([
            'id_kamar' => $request->id_kamar,
            'user_id' => $request->user_id,
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'tanggal_masuk' => $request->tanggal_masuk,
            'tanggal_keluar' => $request->tanggal_keluar,
            'status' => $request->status,
        ]);

        // Kamar menjadi terisi
        Kamar::where('id', $request->id_kamar)
            ->update([
                'status' => 'terisi'
            ]);

        return redirect()
            ->route('admin.penghuni')
            ->with('success', 'Data penghuni berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $penghuni = Penghuni::findOrFail($id);

        $request->validate([
            'id_kamar' => 'required|exists:kamar,id',
            'user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', 'tenant'),
                Rule::unique('penghuni', 'user_id')->ignore($penghuni->id),
            ],
            'nama' => 'required',
            'no_hp' => 'nullable',
            'alamat' => 'nullable',
            'tanggal_masuk' => 'nullable|date',
            'tanggal_keluar' => 'nullable|date|after_or_equal:tanggal_masuk',
            'status' => 'required|in:aktif,tidak_aktif',
        ]);

        $kamarLama = $penghuni->id_kamar;
        $kamarBaru = $request->id_kamar;

        $penghuni->update([
            'id_kamar' => $kamarBaru,
            'user_id' => $request->user_id,
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'tanggal_masuk' => $request->tanggal_masuk,
            'tanggal_keluar' => $request->tanggal_keluar,
            'status' => $request->status,
        ]);

        // Kalau kamar berubah
        if ($kamarLama != $kamarBaru) {

            // Kamar lama kembali tersedia
            Kamar::where('id', $kamarLama)
                ->update([
                    'status' => 'tersedia'
                ]);

            // Kamar baru menjadi terisi
            Kamar::where('id', $kamarBaru)
                ->update([
                    'status' => 'terisi'
                ]);
        }

        return redirect()
            ->route('admin.penghuni.show', $penghuni->id)
            ->with('success', 'Data penghuni berhasil diperbarui.');
    }

    public function nonaktifkan($id)
    {
        $penghuni = Penghuni::findOrFail($id);

        $idKamar = $penghuni->id_kamar;

        $penghuni->update([
            'status' => 'tidak_aktif',
            'tanggal_keluar' => now()->toDateString(),
        ]);

        // Kamar kembali tersedia
        Kamar::where('id', $idKamar)
            ->update([
                'status' => 'tersedia'
            ]);

        return redirect()
            ->route('admin.penghuni')
            ->with('success', 'Penghuni berhasil diarsipkan.');
    }

    public function show($id)
    {
        $penghuni = Penghuni::with('kamar')
            ->findOrFail($id);

        return view('admin.penghuni.show', compact('penghuni'));
    }

    public function arsip()
    {
        $penghuni = Penghuni::with('kamar')
            ->where('status', 'tidak_aktif')
            ->orderBy('nama')
            ->get();

        return view('admin.penghuni.arsip', compact('penghuni'));
    }

}