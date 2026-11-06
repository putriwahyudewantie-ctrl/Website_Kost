<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\PermintaanPerubahanKamar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RoomChangeApprovalController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->query('filter') === 'history' ? 'history' : 'pending';
        $permintaanQuery = PermintaanPerubahanKamar::with(['kamar', 'pemohon', 'peninjau']);

        if ($filter === 'history') {
            $permintaanQuery->whereIn('status', ['disetujui', 'ditolak']);
        } else {
            $permintaanQuery->where('status', 'menunggu');
        }

        $permintaan = $permintaanQuery
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $jumlahMenunggu = PermintaanPerubahanKamar::where('status', 'menunggu')->count();

        return view('owner.persetujuan-perubahan.index', compact(
            'permintaan',
            'jumlahMenunggu',
            'filter'
        ));
    }

    public function approve(int $id): RedirectResponse
    {
        $requestChange = PermintaanPerubahanKamar::findOrFail($id);

        $isApproved = DB::transaction(function () use ($requestChange): bool {
            $lockedRequest = PermintaanPerubahanKamar::query()
                ->whereKey($requestChange->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status !== 'menunggu') {
                return false;
            }

            $room = Kamar::query()
                ->whereKey($lockedRequest->kamar_id)
                ->lockForUpdate()
                ->firstOrFail();
            $newData = $lockedRequest->data_baru;

            $room->update([
                'nomor_kamar' => $newData['tipe_kamar'] === $room->tipe_kamar
                    ? $room->nomor_kamar
                    : Kamar::nextNumberForType($newData['tipe_kamar']),
                'tipe_kamar' => $newData['tipe_kamar'],
                'harga' => $newData['harga'],
                'keterangan' => $newData['keterangan'],
            ]);

            $lockedRequest->update([
                'status' => 'disetujui',
                'ditinjau_oleh' => auth()->id(),
                'ditinjau_pada' => now(),
            ]);

            return true;
        });

        return redirect()
            ->route('owner.persetujuan-perubahan')
            ->with(
                $isApproved ? 'success' : 'error',
                $isApproved
                    ? 'Perubahan kamar disetujui dan sudah diterapkan.'
                    : 'Permintaan ini sudah ditinjau sebelumnya.'
            );
    }

    public function reject(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'catatan_pemilik' => ['nullable', 'string', 'max:1000'],
        ]);

        $requestChange = PermintaanPerubahanKamar::findOrFail($id);

        $isRejected = DB::transaction(function () use ($requestChange, $validated): bool {
            $lockedRequest = PermintaanPerubahanKamar::query()
                ->whereKey($requestChange->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status !== 'menunggu') {
                return false;
            }

            $lockedRequest->update([
                'status' => 'ditolak',
                'ditinjau_oleh' => auth()->id(),
                'ditinjau_pada' => now(),
                'catatan_pemilik' => $validated['catatan_pemilik'] ?? null,
            ]);

            return true;
        });

        return redirect()
            ->route('owner.persetujuan-perubahan')
            ->with(
                $isRejected ? 'success' : 'error',
                $isRejected
                    ? 'Permintaan perubahan ditolak.'
                    : 'Permintaan ini sudah ditinjau sebelumnya.'
            );
    }

}
