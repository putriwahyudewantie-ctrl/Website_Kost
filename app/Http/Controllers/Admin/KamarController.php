<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\FotoKamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KamarController extends Controller
{
    public function index()
    {
        $kamar = Kamar::orderBy('nomor_kamar')->get();

        return view('admin.kamar.index', compact('kamar'));
    }

    public function show($id)
    {
        $kamar = Kamar::with('fotoKamar')->findOrFail($id);
        $kamar->setRelation(
            'fotoKamar',
            $kamar->fotoKamar
                ->filter(fn (FotoKamar $foto) => Storage::disk('public')->exists($foto->foto))
                ->values()
        );

        return view('admin.kamar.show', compact('kamar'));
    }

    public function create()
    {
        return view('admin.kamar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_kamar' => 'required',
            'tipe_kamar' => 'required',
            'harga' => 'required|numeric',
            'status' => 'required',
            'foto.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $kamar = Kamar::create([
            'nomor_kamar' => $request->nomor_kamar,
            'tipe_kamar' => $request->tipe_kamar,
            'harga' => $request->harga,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        // Simpan semua foto yang dipilih
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $foto) {
                $path = $foto->store('kamar', 'public');

                FotoKamar::create([
                    'id_kamar' => $kamar->id,
                    'foto' => $path,
                ]);
            }
        }

        return redirect()->route('admin.kamar')
            ->with('success', 'Data kamar berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kamar = Kamar::findOrFail($id);

        return view('admin.kamar.edit', compact('kamar'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nomor_kamar' => 'required',
            'tipe_kamar' => 'required',
            'harga' => 'required|numeric',
            'status' => 'required',
        ]);

        $kamar = Kamar::findOrFail($id);

        $kamar->update([
            'nomor_kamar' => $request->nomor_kamar,
            'tipe_kamar' => $request->tipe_kamar,
            'harga' => $request->harga,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('admin.kamar')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kamar = Kamar::findOrFail($id);

        $kamar->delete();

        return redirect()->route('admin.kamar')
            ->with('success', 'Data kamar berhasil dihapus.');
    }
}