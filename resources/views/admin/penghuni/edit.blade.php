@extends('admin.layouts.app')

@section('title', 'Edit Penghuni')
@section('page-title', 'Edit Penghuni')

@section('content')

<div class="max-w-4xl">

    <div class="mb-4">
        <h1 class="fs-3 fw-bold">
            Edit Penghuni
        </h1>

        <p class="text-body-secondary mt-1">
            Ubah data penghuni kost.
        </p>
    </div>

    <div class="bg-surface border border-theme rounded-4 p-4">

        <form action="{{ route('admin.penghuni.update', $penghuni->id) }}" method="POST">

            @csrf
            @method('PUT')

            <!-- Nama -->
            <div class="mb-4">
                <label class="d-block small fw-medium mb-2">
                    Nama Penghuni
                </label>

                <input type="text"
                       id="nama"
                       name="nama"
                       value="{{ old('nama', $penghuni->nama) }}"
                       required
                       class="w-100 px-3 py-2 rounded-3 bg-surface border border-theme text-white form-control">
            </div>

            <div class="mb-4">
                <label for="user_id" class="d-block small fw-medium mb-2">
                    Akun login penghuni (opsional)
                </label>

                <select id="user_id" name="user_id"
                        class="w-100 px-3 py-2 rounded-3 bg-surface border border-theme text-white form-select">
                    <option value="">Belum dihubungkan</option>
                    @foreach($akunPenghuni as $akun)
                        <option value="{{ $akun->id }}"
                            {{ (string) old('user_id', $penghuni->user_id) === (string) $akun->id ? 'selected' : '' }}>
                            {{ $akun->name }} — {{ $akun->username }} ({{ $akun->email }})
                        </option>
                    @endforeach
                </select>

                <p class="mt-2 small text-body-secondary">
                    Penghuni harus berstatus aktif agar akun dapat login.
                </p>

                @error('user_id')
                    <p class="text-danger-emphasis small mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kamar -->
            <div class="mb-4">
                <label class="d-block small fw-medium mb-2">
                    Kamar
                </label>

                <select id="id_kamar"
                        name="id_kamar"
                        required
                        class="w-100 px-3 py-2 rounded-3 bg-surface border border-theme text-white form-select">

                    @foreach($kamar as $item)
                        <option value="{{ $item->id }}"
                            {{ old('id_kamar', $penghuni->id_kamar) == $item->id ? 'selected' : '' }}>
                            Kamar {{ $item->nomor_kamar }}
                        </option>
                    @endforeach

                </select>
            </div>

            <!-- No HP -->
            <div class="mb-4">
                <label class="d-block small fw-medium mb-2">
                    No. HP
                </label>

                <input type="text"
                       name="no_hp"
                       value="{{ old('no_hp', $penghuni->no_hp) }}"
                       class="w-100 px-3 py-2 rounded-3 bg-surface border border-theme text-white form-control">
            </div>

            <!-- Alamat -->
            <div class="mb-4">
                <label class="d-block small fw-medium mb-2">
                    Alamat
                </label>

                <textarea name="alamat"
                          rows="4"
                          class="w-100 px-3 py-2 rounded-3 bg-surface border border-theme text-white form-control">{{ old('alamat', $penghuni->alamat) }}</textarea>
            </div>

            <!-- Tanggal Masuk -->
            <div class="d-grid grid-template-1 grid-template-md-2 gap-4 mb-4">

                <div>
                    <label class="d-block small fw-medium mb-2">
                        Tanggal Masuk
                    </label>

                    <input type="date"
                           name="tanggal_masuk"
                           value="{{ old('tanggal_masuk', $penghuni->tanggal_masuk) }}"
                           class="w-100 px-3 py-2 rounded-3 bg-surface border border-theme text-white form-control">
                </div>

                <!-- Tanggal Keluar -->
                <div>
                    <label class="d-block small fw-medium mb-2">
                        Tanggal Keluar
                    </label>

                    <input type="date"
                           name="tanggal_keluar"
                           value="{{ old('tanggal_keluar', $penghuni->tanggal_keluar) }}"
                           class="w-100 px-3 py-2 rounded-3 bg-surface border border-theme text-white form-control">
                </div>

            </div>

            <!-- Status -->
            <div class="mb-4">
                <label class="d-block small fw-medium mb-2">
                    Status
                </label>

                <select name="status"
                        required
                        class="w-100 px-3 py-2 rounded-3 bg-surface border border-theme text-white form-select">

                    <option value="aktif"
                        {{ old('status', $penghuni->status) == 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="tidak_aktif"
                        {{ old('status', $penghuni->status) == 'tidak_aktif' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>

                </select>
            </div>

            <!-- Tombol -->
            <div class="d-flex gap-3">

                <a href="{{ route('admin.penghuni.show', $penghuni->id) }}"
                style="display: inline-block; padding: 12px 20px; border-radius: 8px; background-color: #334155; color: white;">
                    Batal
                </a>

                <button type="submit"
                        style="padding: 12px 20px; border-radius: 8px; background-color: #10b981; color: white;">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection