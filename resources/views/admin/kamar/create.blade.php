@extends('admin.layouts.app')

@section('title', 'Tambah Kamar')
@section('page-title', 'Tambah Kamar')

@section('content')

<div class="max-w-2xl">

    <div class="mb-6">
        <h1 class="text-2xl font-bold">
            Tambah Kamar
        </h1>

        <p class="text-slate-400 mt-1">
            Masukkan data kamar yang ingin ditambahkan.
        </p>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">

        <form action="{{ route('admin.kamar.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- TIPE KAMAR -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Tipe Kamar
                </label>

                <select id="tipe_kamar" name="tipe_kamar" required
                        class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-emerald-400">
                    <option value="">Pilih tipe kamar</option>
                    <option value="Standar" {{ old('tipe_kamar') === 'Standar' ? 'selected' : '' }}>Standar (A-01, A-02, ...)</option>
                    <option value="Premium" {{ old('tipe_kamar') === 'Premium' ? 'selected' : '' }}>Premium (B-01, B-02, ...)</option>
                    <option value="Eksklusif" {{ old('tipe_kamar') === 'Eksklusif' ? 'selected' : '' }}>Eksklusif (C-01, C-02, ...)</option>
                </select>
                @error('tipe_kamar')
                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                @enderror
                <p class="mt-2 text-sm text-slate-400">Nomor, harga, dan fasilitas kamar ditentukan otomatis berdasarkan tipe.</p>
            </div>

            <!-- HARGA -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Harga per bulan (Rp)
                </label>

                <input type="number"
                       id="harga"
                       readonly
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-emerald-400"
                       placeholder="Pilih tipe kamar">
            </div>

            <!-- STATUS -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Status
                </label>

                <select name="status"
                        class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-emerald-400">

                    <option value="tersedia">Tersedia</option>
                    <option value="terisi">Terisi</option>
                    <option value="perbaikan">Perbaikan</option>

                </select>
            </div>

            <!-- KETERANGAN -->
            <div class="mb-6">
                <label class="block text-sm font-medium mb-2">
                    Keterangan
                </label>

                <textarea id="keterangan"
                          rows="4"
                          readonly
                          class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-emerald-400"
                          placeholder="Fasilitas kamar tampil otomatis setelah tipe dipilih"></textarea>
            </div>

            <!-- FOTO KAMAR -->
            <div class="mb-6">
                <label class="block text-sm font-medium mb-2">
                    Foto Kamar
                </label>

                <input type="file"
                    name="foto[]"
                    multiple
                    accept="image/*"
                    class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white">

                <p class="text-slate-400 text-sm mt-2">
                    Kamu bisa memilih beberapa foto sekaligus.
                </p>
            </div>

            <!-- TOMBOL -->
            <div class="flex gap-3">

                <a href="{{ url('/admin/kamar') }}"
                   class="px-5 py-3 rounded-lg bg-slate-700 hover:bg-slate-600">
                    Batal
                </a>

                <button type="submit"
                        class="px-5 py-3 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-semibold">
                    Simpan Kamar
                </button>

            </div>

        </form>

    </div>

</div>

<script>
    const roomTypeDetails = @json(\App\Models\Kamar::TYPES);
    const roomTypeSelect = document.getElementById('tipe_kamar');
    const roomPrice = document.getElementById('harga');
    const roomFacilities = document.getElementById('keterangan');

    function updateRoomDetails() {
        const details = roomTypeDetails[roomTypeSelect.value];
        roomPrice.value = details ? details.price : '';
        roomFacilities.value = details ? details.facilities.join(', ') : '';
    }

    roomTypeSelect.addEventListener('change', updateRoomDetails);
    updateRoomDetails();
</script>

@endsection