@extends('admin.layouts.app')

@section('title', 'Edit Penghuni')
@section('page-title', 'Edit Penghuni')

@section('content')

<div class="max-w-4xl">

    <div class="mb-6">
        <h1 class="text-2xl font-bold">
            Edit Penghuni
        </h1>

        <p class="text-slate-400 mt-1">
            Ubah data penghuni kost.
        </p>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">

        <form action="{{ route('admin.penghuni.update', $penghuni->id) }}" method="POST">

            @csrf
            @method('PUT')

            <!-- Nama -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Nama Penghuni
                </label>

                <input type="text"
                       name="nama"
                       value="{{ old('nama', $penghuni->nama) }}"
                       required
                       class="w-full px-4 py-3 rounded-lg bg-slate-800 border border-slate-700 text-white focus:outline-none focus:border-emerald-500">
            </div>

            <div class="mb-5">
                <label for="user_id" class="block text-sm font-medium mb-2">
                    Akun login penghuni (opsional)
                </label>

                <select id="user_id" name="user_id"
                        class="w-full px-4 py-3 rounded-lg bg-slate-800 border border-slate-700 text-white focus:outline-none focus:border-emerald-500">
                    <option value="">Belum dihubungkan</option>
                    @foreach($akunPenghuni as $akun)
                        <option value="{{ $akun->id }}"
                            {{ (string) old('user_id', $penghuni->user_id) === (string) $akun->id ? 'selected' : '' }}>
                            {{ $akun->name }} — {{ $akun->username }} ({{ $akun->email }})
                        </option>
                    @endforeach
                </select>

                <p class="mt-2 text-xs text-slate-400">
                    Penghuni harus berstatus aktif agar akun dapat login.
                </p>

                @error('user_id')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kamar -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Kamar
                </label>

                <select name="id_kamar"
                        required
                        class="w-full px-4 py-3 rounded-lg bg-slate-800 border border-slate-700 text-white focus:outline-none focus:border-emerald-500">

                    @foreach($kamar as $item)
                        <option value="{{ $item->id }}"
                            {{ old('id_kamar', $penghuni->id_kamar) == $item->id ? 'selected' : '' }}>
                            Kamar {{ $item->nomor_kamar }}
                        </option>
                    @endforeach

                </select>
            </div>

            <!-- No HP -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    No. HP
                </label>

                <input type="text"
                       name="no_hp"
                       value="{{ old('no_hp', $penghuni->no_hp) }}"
                       class="w-full px-4 py-3 rounded-lg bg-slate-800 border border-slate-700 text-white focus:outline-none focus:border-emerald-500">
            </div>

            <!-- Alamat -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Alamat
                </label>

                <textarea name="alamat"
                          rows="4"
                          class="w-full px-4 py-3 rounded-lg bg-slate-800 border border-slate-700 text-white focus:outline-none focus:border-emerald-500">{{ old('alamat', $penghuni->alamat) }}</textarea>
            </div>

            <!-- Tanggal Masuk -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Tanggal Masuk
                    </label>

                    <input type="date"
                           name="tanggal_masuk"
                           value="{{ old('tanggal_masuk', $penghuni->tanggal_masuk) }}"
                           class="w-full px-4 py-3 rounded-lg bg-slate-800 border border-slate-700 text-white focus:outline-none focus:border-emerald-500">
                </div>

                <!-- Tanggal Keluar -->
                <div>
                    <label class="block text-sm font-medium mb-2">
                        Tanggal Keluar
                    </label>

                    <input type="date"
                           name="tanggal_keluar"
                           value="{{ old('tanggal_keluar', $penghuni->tanggal_keluar) }}"
                           class="w-full px-4 py-3 rounded-lg bg-slate-800 border border-slate-700 text-white focus:outline-none focus:border-emerald-500">
                </div>

            </div>

            <!-- Status -->
            <div class="mb-6">
                <label class="block text-sm font-medium mb-2">
                    Status
                </label>

                <select name="status"
                        required
                        class="w-full px-4 py-3 rounded-lg bg-slate-800 border border-slate-700 text-white focus:outline-none focus:border-emerald-500">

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
            <div class="flex gap-3">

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