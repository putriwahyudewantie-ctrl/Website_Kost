@extends('admin.layouts.app')

@section('title', 'Tambah Penghuni')
@section('page-title', 'Tambah Penghuni')

@section('content')

<div class="max-w-4xl">

    <!-- HEADER -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold">
            Tambah Penghuni
        </h1>

        <p class="text-slate-400 mt-1">
            Tambahkan data penghuni baru.
        </p>
    </div>


    <!-- FORM -->
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">

        <form action="{{ route('admin.penghuni.store') }}" method="POST">

            @csrf

            <!-- NAMA -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Nama Penghuni
                </label>

                <input type="text"
                       name="nama"
                       value="{{ old('nama') }}"
                       class="w-full bg-slate-800 border border-slate-700
                              rounded-lg px-4 py-3 text-white
                              focus:outline-none focus:border-emerald-500"
                       placeholder="Masukkan nama penghuni">

                @error('nama')
                    <p class="text-red-400 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="mb-5">
                <label for="user_id" class="block text-sm font-medium mb-2">
                    Akun login penghuni (opsional)
                </label>

                <select id="user_id" name="user_id"
                        class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-emerald-500">
                    <option value="">Belum dihubungkan</option>
                    @foreach($akunPenghuni as $akun)
                        <option value="{{ $akun->id }}" {{ old('user_id') == $akun->id ? 'selected' : '' }}>
                            {{ $akun->name }} — {{ $akun->username }} ({{ $akun->email }})
                        </option>
                    @endforeach
                </select>

                <p class="mt-2 text-xs text-slate-400">
                    Akun yang dipilih akan dapat login setelah data penghuni berstatus aktif.
                </p>

                @error('user_id')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>


            <!-- KAMAR -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Kamar
                </label>

                <select name="id_kamar"
                        class="w-full bg-slate-800 border border-slate-700
                               rounded-lg px-4 py-3 text-white
                               focus:outline-none focus:border-emerald-500">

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
                    <p class="text-red-400 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>


            <!-- NO HP -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Nomor HP
                </label>

                <input type="text"
                       name="no_hp"
                       value="{{ old('no_hp') }}"
                       class="w-full bg-slate-800 border border-slate-700
                              rounded-lg px-4 py-3 text-white
                              focus:outline-none focus:border-emerald-500"
                       placeholder="Contoh: 081234567890">
            </div>


            <!-- ALAMAT -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Alamat
                </label>

                <textarea name="alamat"
                          rows="3"
                          class="w-full bg-slate-800 border border-slate-700
                                 rounded-lg px-4 py-3 text-white
                                 focus:outline-none focus:border-emerald-500"
                          placeholder="Masukkan alamat penghuni">{{ old('alamat') }}</textarea>
            </div>


            <!-- TANGGAL MASUK -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Tanggal Masuk
                </label>

                <input type="date"
                       name="tanggal_masuk"
                       value="{{ old('tanggal_masuk') }}"
                       class="w-full bg-slate-800 border border-slate-700
                              rounded-lg px-4 py-3 text-white
                              focus:outline-none focus:border-emerald-500">
            </div>


            <!-- TANGGAL KELUAR -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Tanggal Keluar
                </label>

                <input type="date"
                       name="tanggal_keluar"
                       value="{{ old('tanggal_keluar') }}"
                       class="w-full bg-slate-800 border border-slate-700
                              rounded-lg px-4 py-3 text-white
                              focus:outline-none focus:border-emerald-500">
            </div>


            <!-- STATUS -->
            <div class="mb-6">
                <label class="block text-sm font-medium mb-2">
                    Status
                </label>

                <select name="status"
                        class="w-full bg-slate-800 border border-slate-700
                               rounded-lg px-4 py-3 text-white
                               focus:outline-none focus:border-emerald-500">

                    <option value="aktif">
                        Aktif
                    </option>

                    <option value="tidak_aktif">
                        Tidak Aktif
                    </option>

                </select>
            </div>


            <!-- TOMBOL -->
            <div class="flex gap-3">

                <a href="{{ route('admin.penghuni') }}"
                   class="px-5 py-3 rounded-lg bg-slate-700 hover:bg-slate-600">
                    Kembali
                </a>

                <button type="submit"
                        class="px-5 py-3 rounded-lg bg-emerald-500
                               hover:bg-emerald-600 text-white">
                    Simpan Penghuni
                </button>

            </div>

        </form>

    </div>

</div>

@endsection