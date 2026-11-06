@extends('admin.layouts.app')

@section('title', 'Tambah Penghuni')
@section('page-title', 'Tambah Penghuni')

@section('content')

<div class="max-w-4xl">

    <!-- HEADER -->
    <div class="mb-4">
        <h1 class="fs-3 fw-bold">
            Tambah Penghuni
        </h1>

        <p class="text-body-secondary mt-1">
            Tambahkan data penghuni baru.
        </p>
    </div>


    <!-- FORM -->
    <div class="bg-surface border border-theme rounded-4 p-4">

        <form action="{{ route('admin.penghuni.store') }}" method="POST">

            @csrf

            <!-- NAMA -->
            <div class="mb-4">
                <label class="d-block small fw-medium mb-2">
                    Nama Penghuni
                </label>

                <input type="text"
                       id="nama"
                       name="nama"
                       value="{{ old('nama') }}"
                       required
                       class="w-100 bg-surface border border-theme rounded-3 px-3 py-2 text-white form-control"
                       placeholder="Masukkan nama penghuni">

                @error('nama')
                    <p class="text-danger-emphasis small mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="user_id" class="d-block small fw-medium mb-2">
                    Akun login penghuni (opsional)
                </label>

                <select id="user_id" name="user_id"
                        class="w-100 bg-surface border border-theme rounded-3 px-3 py-2 text-white form-select">
                    <option value="">Belum dihubungkan</option>
                    @foreach($akunPenghuni as $akun)
                        <option value="{{ $akun->id }}" {{ old('user_id') == $akun->id ? 'selected' : '' }}>
                            {{ $akun->name }} — {{ $akun->username }} ({{ $akun->email }})
                        </option>
                    @endforeach
                </select>

                <p class="mt-2 small text-body-secondary">
                    Akun yang dipilih akan dapat login setelah data penghuni berstatus aktif.
                </p>

                @error('user_id')
                    <p class="text-danger-emphasis small mt-1">{{ $message }}</p>
                @enderror
            </div>


            <!-- KAMAR -->
            <div class="mb-4">
                <label class="d-block small fw-medium mb-2">
                    Kamar
                </label>

                <select id="id_kamar"
                        name="id_kamar"
                        required
                        class="w-100 bg-surface border border-theme rounded-3 px-3 py-2 text-white form-select">

                    <option value="">
                        Pilih kamar
                    </option>

                    @foreach($kamar as $item)

                        <option value="{{ $item->id }}"
                            {{ old('id_kamar') == $item->id ? 'selected' : '' }}>
                            Kamar {{ $item->nomor_kamar }}
                        </option>

                    @endforeach

                </select>

                @error('id_kamar')
                    <p class="text-danger-emphasis small mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>


            <!-- NO HP -->
            <div class="mb-4">
                <label class="d-block small fw-medium mb-2">
                    Nomor HP
                </label>

                <input type="text"
                       name="no_hp"
                       value="{{ old('no_hp') }}"
                       class="w-100 bg-surface border border-theme rounded-3 px-3 py-2 text-white form-control"
                       placeholder="Contoh: 081234567890">
            </div>


            <!-- ALAMAT -->
            <div class="mb-4">
                <label class="d-block small fw-medium mb-2">
                    Alamat
                </label>

                <textarea name="alamat"
                          rows="3"
                          class="w-100 bg-surface border border-theme rounded-3 px-3 py-2 text-white form-control"
                          placeholder="Masukkan alamat penghuni">{{ old('alamat') }}</textarea>
            </div>


            <!-- TANGGAL MASUK -->
            <div class="mb-4">
                <label class="d-block small fw-medium mb-2">
                    Tanggal Masuk
                </label>

                <input type="date"
                       name="tanggal_masuk"
                       value="{{ old('tanggal_masuk') }}"
                       class="w-100 bg-surface border border-theme rounded-3 px-3 py-2 text-white form-control">
            </div>


            <!-- TANGGAL KELUAR -->
            <div class="mb-4">
                <label class="d-block small fw-medium mb-2">
                    Tanggal Keluar
                </label>

                <input type="date"
                       name="tanggal_keluar"
                       value="{{ old('tanggal_keluar') }}"
                       class="w-100 bg-surface border border-theme rounded-3 px-3 py-2 text-white form-control">
            </div>


            <!-- STATUS -->
            <div class="mb-4">
                <label class="d-block small fw-medium mb-2">
                    Status
                </label>

                <select id="status"
                        name="status"
                        required
                        class="w-100 bg-surface border border-theme rounded-3 px-3 py-2 text-white form-select">

                    <option value="aktif">
                        Aktif
                    </option>

                    <option value="tidak_aktif">
                        Tidak Aktif
                    </option>

                </select>
            </div>


            <!-- TOMBOL -->
            <div class="d-flex gap-3">

                <a href="{{ route('admin.penghuni') }}"
                   class="px-4 py-2 rounded-3 bg-page hover-bg-line">
                    Kembali
                </a>

                <button type="submit"
                        class="px-4 py-2 rounded-3 bg-primary hover-bg-primary text-white">
                    Simpan Penghuni
                </button>

            </div>

        </form>

    </div>

</div>

@endsection