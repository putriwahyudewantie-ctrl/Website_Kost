<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FotoKamar;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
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
            'tipe_kamar' => ['required', Rule::in(array_keys(Kamar::TYPES))],
            'status' => ['required', Rule::in(['tersedia', 'terisi', 'perbaikan'])],
            'foto.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $roomType = $this->roomTypeDetails($request->tipe_kamar);
        $kamar = Kamar::create([
            'nomor_kamar' => $this->nextRoomNumber($request->tipe_kamar),
            'tipe_kamar' => $request->tipe_kamar,
            'harga' => $roomType['price'],
            'status' => $request->status,
            'keterangan' => $roomType['facilities'],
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
        $kamar = Kamar::findOrFail($id);

        $request->validate([
            'tipe_kamar' => ['required', Rule::in(array_keys(Kamar::TYPES))],
            'status' => ['required', Rule::in(['tersedia', 'terisi', 'perbaikan'])],
        ]);

        $roomTypeChanged = $request->tipe_kamar !== $kamar->tipe_kamar;
        $roomType = $roomTypeChanged
            ? $this->roomTypeDetails($request->tipe_kamar)
            : [
                'price' => $kamar->harga,
                'facilities' => $kamar->keterangan,
            ];
        $kamar->update([
            'nomor_kamar' => !$roomTypeChanged
                ? $kamar->nomor_kamar
                : $this->nextRoomNumber($request->tipe_kamar),
            'tipe_kamar' => $request->tipe_kamar,
            'harga' => $roomType['price'],
            'status' => $request->status,
            'keterangan' => $roomType['facilities'],
        ]);

        return redirect()->route('admin.kamar')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    private function nextRoomNumber(string $roomType): string
    {
        $prefix = Kamar::TYPES[$roomType]['prefix'];

        for ($sequence = 1; ; $sequence++) {
            $roomNumber = sprintf('%s-%02d', $prefix, $sequence);

            if (!Kamar::where('nomor_kamar', $roomNumber)->exists()) {
                return $roomNumber;
            }
        }
    }

    private function roomTypeDetails(string $roomType): array
    {
        $existingRoom = Kamar::where('tipe_kamar', $roomType)
            ->orderBy('id')
            ->first(['harga', 'keterangan']);

        if ($existingRoom) {
            return [
                'price' => $existingRoom->harga,
                'facilities' => $existingRoom->keterangan,
            ];
        }

        $defaults = Kamar::TYPES[$roomType];

        return [
            'price' => $defaults['price'],
            'facilities' => implode(', ', $defaults['facilities']),
        ];
    }

    public function destroy($id)
    {
        $kamar = Kamar::findOrFail($id);

        $kamar->delete();

        return redirect()->route('admin.kamar')
            ->with('success', 'Data kamar berhasil dihapus.');
    }
}