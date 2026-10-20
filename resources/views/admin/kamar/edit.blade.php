@extends('admin.layouts.app')

@section('title', 'Edit Kamar')
@section('page-title', 'Edit Kamar')

@section('content')

<div class="max-w-2xl">

    <div class="mb-6">
        <h1 class="text-2xl font-bold">
            Edit Kamar
        </h1>

        <p class="text-slate-400 mt-1">
            Ubah data kamar yang dipilih.
        </p>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">

        <form action="{{ route('admin.kamar.update', $kamar->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Nomor Kamar
                </label>

                <p class="rounded-lg border border-slate-700 bg-slate-800 px-4 py-3 text-white">
                    {{ $kamar->nomor_kamar }}
                </p>
                <p class="mt-2 text-sm text-slate-400">Nomor mengikuti tipe kamar dan diperbarui otomatis jika tipenya diganti.</p>
            </div>

            <!-- TIPE KAMAR -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Tipe Kamar
                </label>

                <select id="tipe_kamar" name="tipe_kamar" required
                        class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-emerald-400">
                    <option value="Standar" {{ old('tipe_kamar', $kamar->tipe_kamar) === 'Standar' ? 'selected' : '' }}>Standar (A)</option>
                    <option value="Premium" {{ old('tipe_kamar', $kamar->tipe_kamar) === 'Premium' ? 'selected' : '' }}>Premium (B)</option>
                    <option value="Eksklusif" {{ old('tipe_kamar', $kamar->tipe_kamar) === 'Eksklusif' ? 'selected' : '' }}>Eksklusif (C)</option>
                </select>
                @error('tipe_kamar')
                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- HARGA -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Harga per bulan (Rp)
                </label>

                <input type="number"
                       id="harga"
                       value="{{ $kamar->harga }}"
                       readonly
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-emerald-400">
            </div>

            <!-- STATUS -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Status
                </label>

                <select name="status"
                        class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-emerald-400">

                    <option value="tersedia"
                        {{ $kamar->status == 'tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>

                    <option value="terisi"
                        {{ $kamar->status == 'terisi' ? 'selected' : '' }}>
                        Terisi
                    </option>

                    <option value="perbaikan"
                        {{ $kamar->status == 'perbaikan' ? 'selected' : '' }}>
                        Perbaikan
                    </option>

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
                          class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-emerald-400">{{ $kamar->keterangan }}</textarea>
            </div>

            <!-- TOMBOL -->
            <div class="flex gap-3">

                <a href="{{ route('admin.kamar') }}"
                   class="px-5 py-3 rounded-lg bg-slate-700 hover:bg-slate-600">
                    Batal
                </a>

                <button type="submit"
                        class="px-5 py-3 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-semibold">
                    Simpan Perubahan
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