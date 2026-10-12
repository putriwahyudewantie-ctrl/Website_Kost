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

            <!-- NOMOR KAMAR -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Nomor Kamar
                </label>

                <input type="text"
                       name="nomor_kamar"
                       value="{{ $kamar->nomor_kamar }}"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-emerald-400">
            </div>

            <!-- TIPE KAMAR -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Tipe Kamar
                </label>

                <input type="text"
                       name="tipe_kamar"
                       value="{{ $kamar->tipe_kamar }}"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-emerald-400">
            </div>

            <!-- HARGA -->
            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Harga
                </label>

                <input type="number"
                       name="harga"
                       value="{{ $kamar->harga }}"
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

                </select>
            </div>

            <!-- KETERANGAN -->
            <div class="mb-6">
                <label class="block text-sm font-medium mb-2">
                    Keterangan
                </label>

                <textarea name="keterangan"
                          rows="4"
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

@endsection