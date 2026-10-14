<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;

class TenantComplaintController extends Controller
{
    /**
     * Mengambil data penghuni aktif yang sedang login.
     * Penghuni tidak boleh menentukan ID penghuni melalui form.
     */
    private function getPenghuni()
    {
        $penghuni = DB::table('penghuni')
            ->where('user_id', Auth::id())
            ->where('status', 'aktif')
            ->first();

        if (!$penghuni) {
            abort(403, 'Akses hanya untuk penghuni aktif.');
        }

        $kamar = DB::table('kamar')
            ->where('id', $penghuni->id_kamar)
            ->first();

        if (!$kamar || !$kamar->cabang_id) {
            abort(404, 'Data kamar penghuni tidak ditemukan.');
        }

        $cabang = DB::table('cabang')
            ->where('id', $kamar->cabang_id)
            ->first();

        if (!$cabang) {
            abort(404, 'Cabang kost tidak ditemukan.');
        }

        return compact('penghuni', 'kamar', 'cabang');
    }

    /**
     * Menampilkan form dan riwayat pengaduan milik penghuni.
     */
    public function index()
    {
        $data = $this->getPenghuni();

        $pengaduan = DB::table('pengaduan')
            ->where('id_penghuni', $data['penghuni']->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $jumlahMenunggu = $pengaduan
            ->where('status', 'menunggu')
            ->count();

        $jumlahDiproses = $pengaduan
            ->where('status', 'diproses')
            ->count();

        $jumlahSelesai = $pengaduan
            ->where('status', 'selesai')
            ->count();

        return view('tenant.complaints.index', array_merge(
            $data,
            compact(
                'pengaduan',
                'jumlahMenunggu',
                'jumlahDiproses',
                'jumlahSelesai'
            )
        ));
    }

    /**
     * Menyimpan pengaduan baru beserta foto bukti opsional.
     */
    public function store(Request $request)
    {
        $data = $this->getPenghuni();

        $validated = $request->validate([
            'judul' => [
                'required',
                'string',
                'min:5',
                'max:150'
            ],

            'isi_pengaduan' => [
                'required',
                'string',
                'min:10',
                'max:3000'
            ],

            'foto_bukti' => [
                'nullable',
                File::image()
                    ->types(['jpg', 'jpeg', 'png', 'webp'])
                    ->max('2mb'),
            ],
        ], [
            'judul.required' => 'Judul pengaduan wajib diisi.',
            'judul.min' => 'Judul minimal 5 karakter.',
            'judul.max' => 'Judul maksimal 150 karakter.',

            'isi_pengaduan.required' => 'Isi pengaduan wajib diisi.',
            'isi_pengaduan.min' => 'Isi pengaduan minimal 10 karakter.',
            'isi_pengaduan.max' => 'Isi pengaduan maksimal 3000 karakter.',

            'foto_bukti.image' => 'File harus berupa gambar.',
            'foto_bukti.mimes' => 'Foto harus JPG, JPEG, PNG, atau WebP.',
            'foto_bukti.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $fotoPath = null;

        // Simpan foto ke storage publik jika penghuni mengunggah foto.
        if ($request->hasFile('foto_bukti')) {
            $fotoPath = $request
                ->file('foto_bukti')
                ->store('pengaduan', 'public');
        }

        try {
            DB::table('pengaduan')->insert([
                'id_penghuni' => $data['penghuni']->id,
                'judul' => $validated['judul'],
                'isi_pengaduan' => $validated['isi_pengaduan'],
                'foto_bukti' => $fotoPath,
                'status' => 'menunggu',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Throwable $exception) {

            // Jika penyimpanan database gagal, hapus foto yang
            // telanjur diunggah agar tidak menjadi file sampah.
            if ($fotoPath !== null) {
                Storage::disk('public')->delete($fotoPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('tenant.complaints.index')
            ->with(
                'success',
                'Pengaduan dan foto bukti berhasil dikirim. Laporan menunggu tindak lanjut admin.'
            );
    }
}
