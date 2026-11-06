<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FotoKamar;
use App\Models\Kamar;
use App\Models\PermintaanPerubahanKamar;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class KamarController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $status = $request->query('status');

        $kamar = Kamar::withCount('penghuni')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nomor_kamar', 'like', "%{$search}%")
                        ->orWhere('tipe_kamar', 'like', "%{$search}%")
                        ->orWhereHas('penghuni', function ($query) use ($search) {
                            $query->where('nama', 'like', "%{$search}%");
                        });
                });
            })
            ->when(
                in_array($status, ['tersedia', 'terisi', 'perbaikan'], true),
                fn ($query) => $query->where('status', $status)
            )
            ->orderBy('nomor_kamar')
            ->paginate(10)
            ->withQueryString();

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
            'status' => ['sometimes', Rule::in(['tersedia', 'perbaikan'])],
            'foto.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'status.in' => 'Kamar tidak dapat dibuat dengan status Terisi. Tambahkan penghuni terlebih dahulu.',
        ]);

        $roomType = $this->roomTypeDetails($request->tipe_kamar);
        $kamar = Kamar::create([
            'nomor_kamar' => Kamar::nextNumberForType($request->tipe_kamar),
            'tipe_kamar' => $request->tipe_kamar,
            'harga' => $roomType['price'],
            'status' => $request->input('status', 'tersedia'),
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
        $permintaanMenunggu = $kamar->permintaanPerubahan()
            ->where('status', 'menunggu')
            ->latest()
            ->first();

        return view('admin.kamar.edit', compact('kamar', 'permintaanMenunggu'));
    }

    public function update(Request $request, $id)
    {
        $kamar = Kamar::findOrFail($id);

        $request->validate([
            'tipe_kamar' => ['required', Rule::in(array_keys(Kamar::TYPES))],
            'harga' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'keterangan' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in(['tersedia', 'terisi', 'perbaikan'])],
        ]);

        $newData = [
            'tipe_kamar' => $request->tipe_kamar,
            'harga' => number_format((float) $request->harga, 2, '.', ''),
            'keterangan' => trim((string) $request->input('keterangan', '')),
        ];

        $result = DB::transaction(function () use ($id, $request, $newData): ?bool {
            $room = Kamar::query()->whereKey($id)->lockForUpdate()->firstOrFail();
            $oldData = [
                'tipe_kamar' => $room->tipe_kamar,
                'harga' => number_format((float) $room->harga, 2, '.', ''),
                'keterangan' => trim((string) $room->keterangan),
            ];
            $specificationsChanged = $newData !== $oldData;

            if ($specificationsChanged && $room->permintaanPerubahan()->where('status', 'menunggu')->exists()) {
                return null;
            }

            $room->update(['status' => $request->status]);

            if (!$specificationsChanged) {
                return false;
            }

            PermintaanPerubahanKamar::create([
                'kamar_id' => $room->id,
                'diminta_oleh' => $request->user()->id,
                'data_lama' => $oldData,
                'data_baru' => $newData,
                'status' => 'menunggu',
            ]);

            return true;
        });

        if ($result === null) {
            return back()
                ->withErrors([
                    'tipe_kamar' => 'Masih ada perubahan kamar yang menunggu persetujuan pemilik. Selesaikan permintaan tersebut sebelum mengajukan perubahan baru.',
                ])
                ->withInput();
        }

        return redirect()->route('admin.kamar')
            ->with(
                'success',
                $result
                    ? 'Perubahan tipe, harga, dan fasilitas diajukan kepada pemilik. Status kamar diperbarui langsung.'
                    : 'Status kamar berhasil diperbarui.'
            );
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

        if ($kamar->penghuni()->exists()) {
            return redirect()->route('admin.kamar')
                ->withErrors([
                    'kamar' => 'Kamar tidak dapat dihapus selama masih terhubung dengan data penghuni.',
                ]);
        }

        $kamar->delete();

        return redirect()->route('admin.kamar')
            ->with('success', 'Data kamar berhasil dihapus.');
    }
}