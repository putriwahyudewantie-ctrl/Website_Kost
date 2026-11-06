@extends('admin.layouts.app')

@section('title', 'Edit Kamar')
@section('page-title', 'Edit Kamar')

@section('content')

<div class="max-w-2xl">

    <div class="mb-4">
        <h1 class="fs-3 fw-bold">
            Edit Kamar
        </h1>

        <p class="text-body-secondary mt-1">
            Perubahan tipe, harga, dan fasilitas harus disetujui pemilik sebelum diterapkan.
        </p>
    </div>

    <div class="bg-surface border border-theme rounded-4 p-4">

        @if (session('success'))
            <div class="mb-4 rounded-3 border border-success-subtle bg-success-subtle px-3 py-2 small text-success-emphasis">
                {{ session('success') }}
            </div>
        @endif

        @if ($permintaanMenunggu)
            <div class="mb-4 rounded-3 border border-warning-subtle bg-warning-subtle px-3 py-3 small">
                <p class="fw-semibold">Perubahan sedang menunggu persetujuan pemilik</p>
                <p class="mt-1 text-body-secondary">
                    Tipe, harga, dan fasilitas tetap menggunakan nilai saat ini sampai pemilik menyetujui.
                </p>
            </div>
        @endif

        <form action="{{ route('admin.kamar.update', $kamar->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="d-block small fw-medium mb-2">
                    Nomor Kamar
                </label>

                <p class="rounded-3 border border-theme bg-surface px-3 py-2 text-white">
                    {{ $kamar->nomor_kamar }}
                </p>
                <p class="mt-2 small text-body-secondary">Nomor mengikuti tipe kamar dan diperbarui otomatis jika tipenya diganti.</p>
            </div>

            <!-- TIPE KAMAR -->
            <div class="mb-4">
                <label class="d-block small fw-medium mb-2">
                    Tipe Kamar
                </label>

                <select id="tipe_kamar" name="tipe_kamar" required
                        {{ $permintaanMenunggu ? 'disabled' : '' }}
                        class="w-100 bg-surface border border-theme rounded-3 px-3 py-2 text-white form-select">
                    <option value="Standar" {{ old('tipe_kamar', $kamar->tipe_kamar) === 'Standar' ? 'selected' : '' }}>Standar (A)</option>
                    <option value="Premium" {{ old('tipe_kamar', $kamar->tipe_kamar) === 'Premium' ? 'selected' : '' }}>Premium (B)</option>
                    <option value="Eksklusif" {{ old('tipe_kamar', $kamar->tipe_kamar) === 'Eksklusif' ? 'selected' : '' }}>Eksklusif (C)</option>
                </select>
                @if ($permintaanMenunggu)
                    <input type="hidden" name="tipe_kamar" value="{{ $kamar->tipe_kamar }}">
                @endif
                @error('tipe_kamar')
                    <p class="mt-2 small text-danger-emphasis">{{ $message }}</p>
                @enderror
            </div>

            <!-- HARGA -->
            <div class="mb-4">
                <label class="d-block small fw-medium mb-2">
                    Harga per bulan (Rp)
                </label>

                <input type="number"
                       name="harga"
                       id="harga"
                       min="0"
                       step="0.01"
                       max="9999999999.99"
                       value="{{ old('harga', $kamar->harga) }}"
                       {{ $permintaanMenunggu ? 'readonly' : '' }}
                       required
                       class="w-100 bg-surface border border-theme rounded-3 px-3 py-2 text-white form-control">
                @error('harga')
                    <p class="mt-2 small text-danger-emphasis">{{ $message }}</p>
                @enderror
            </div>

            <!-- STATUS -->
            <div class="mb-4">
                <label class="d-block small fw-medium mb-2">
                    Status
                </label>

                <select name="status"
                        class="w-100 bg-surface border border-theme rounded-3 px-3 py-2 text-white form-select">

                    <option value="tersedia"
                        {{ old('status', $kamar->status) === 'tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>

                    <option value="terisi"
                        {{ old('status', $kamar->status) === 'terisi' ? 'selected' : '' }}>
                        Terisi
                    </option>

                    <option value="perbaikan"
                        {{ old('status', $kamar->status) === 'perbaikan' ? 'selected' : '' }}>
                        Perbaikan
                    </option>

                </select>
            </div>

            <!-- KETERANGAN -->
            <div class="mb-4">
                <label class="d-block small fw-medium mb-2">
                    Keterangan
                </label>

                <textarea id="keterangan"
                          name="keterangan"
                          rows="4"
                          {{ $permintaanMenunggu ? 'readonly' : '' }}
                          class="w-100 bg-surface border border-theme rounded-3 px-3 py-2 text-white form-control">{{ old('keterangan', $kamar->keterangan) }}</textarea>
                @error('keterangan')
                    <p class="mt-2 small text-danger-emphasis">{{ $message }}</p>
                @enderror
            </div>

            <!-- TOMBOL -->
            <div class="d-flex gap-3">

                <a href="{{ route('admin.kamar') }}"
                   class="px-4 py-2 rounded-3 bg-page hover-bg-line">
                    Batal
                </a>

                <button type="submit"
                        class="px-4 py-2 rounded-3 bg-primary hover-bg-primary text-body fw-semibold">
                    {{ $permintaanMenunggu ? 'Simpan Status Kamar' : 'Ajukan Perubahan' }}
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
        if (details) {
            roomPrice.value = details.price;
            roomFacilities.value = details.facilities.join(', ');
        }
    }

    roomTypeSelect.addEventListener('change', updateRoomDetails);
</script>

@endsection