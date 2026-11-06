@extends('admin.layouts.app')

@section('title', 'Tambah Kamar')
@section('page-title', 'Tambah Kamar')

@section('content')

<div class="max-w-2xl">

    <div class="mb-4">
        <h1 class="fs-3 fw-bold">
            Tambah Kamar
        </h1>

        <p class="text-body-secondary mt-1">
            Masukkan data kamar yang ingin ditambahkan.
        </p>
    </div>

    <div class="bg-surface border border-theme rounded-4 p-4">

        <form action="{{ route('admin.kamar.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- TIPE KAMAR -->
            <div class="mb-4">
                <label class="d-block small fw-medium mb-2">
                    Tipe Kamar
                </label>

                <select id="tipe_kamar" name="tipe_kamar" required
                        class="w-100 bg-surface border border-theme rounded-3 px-3 py-2 text-white form-select">
                    <option value="">Pilih tipe kamar</option>
                    <option value="Standar" {{ old('tipe_kamar') === 'Standar' ? 'selected' : '' }}>Standar (A-01, A-02, ...)</option>
                    <option value="Premium" {{ old('tipe_kamar') === 'Premium' ? 'selected' : '' }}>Premium (B-01, B-02, ...)</option>
                    <option value="Eksklusif" {{ old('tipe_kamar') === 'Eksklusif' ? 'selected' : '' }}>Eksklusif (C-01, C-02, ...)</option>
                </select>
                @error('tipe_kamar')
                    <p class="mt-2 small text-danger-emphasis">{{ $message }}</p>
                @enderror
                <p class="mt-2 small text-body-secondary">Nomor, harga, dan fasilitas kamar ditentukan otomatis berdasarkan tipe.</p>
            </div>

            <!-- HARGA -->
            <div class="mb-4">
                <label class="d-block small fw-medium mb-2">
                    Harga per bulan (Rp)
                </label>

                <input type="number"
                       id="harga"
                       readonly
                       class="w-100 bg-surface border border-theme rounded-3 px-3 py-2 text-white form-control"
                       placeholder="Pilih tipe kamar">
            </div>

            <!-- STATUS -->
            <div class="mb-4">
                <label class="d-block small fw-medium mb-2">
                    Status
                </label>

                <select name="status"
                        class="w-100 bg-surface border border-theme rounded-3 px-3 py-2 text-white form-select">

                    <option value="tersedia" {{ old('status', 'tersedia') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="perbaikan">Perbaikan</option>

                </select>
                @error('status')
                    <p class="mt-2 small text-danger-emphasis">{{ $message }}</p>
                @enderror
                <p class="mt-2 small text-body-secondary">Untuk mengubah status menjadi Terisi, tambahkan penghuni melalui menu Penghuni.</p>
            </div>

            <!-- KETERANGAN -->
            <div class="mb-4">
                <label class="d-block small fw-medium mb-2">
                    Keterangan
                </label>

                <textarea id="keterangan"
                          rows="4"
                          readonly
                          class="w-100 bg-surface border border-theme rounded-3 px-3 py-2 text-white form-control"
                          placeholder="Fasilitas kamar tampil otomatis setelah tipe dipilih"></textarea>
            </div>

            <!-- FOTO KAMAR -->
            <div class="mb-4">
                <label class="d-block small fw-medium mb-2">
                    Foto Kamar
                </label>

                <input type="file"
                    name="foto[]"
                    multiple
                    accept="image/*"
                    class="w-100 bg-surface border border-theme rounded-3 px-3 py-2 text-white form-control">

                <p class="text-body-secondary small mt-2">
                    Kamu bisa memilih beberapa foto sekaligus.
                </p>
            </div>

            <!-- TOMBOL -->
            <div class="d-flex gap-3">

                <a href="{{ url('/admin/kamar') }}"
                   class="px-4 py-2 rounded-3 bg-page hover-bg-line">
                    Batal
                </a>

                <button type="submit"
                        class="px-4 py-2 rounded-3 bg-primary hover-bg-primary text-body fw-semibold">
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