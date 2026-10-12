@extends('admin.layouts.app')

@section('title', 'Detail Penghuni')
@section('page-title', 'Detail Penghuni')

@section('content')

<div class="max-w-5xl">

    <!-- HEADER -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold">
            Detail Penghuni
        </h1>

        <p class="text-slate-400 mt-1">
            Informasi lengkap mengenai penghuni.
        </p>
    </div>


    <!-- DATA PENGHUNI -->
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">

        <h2 class="text-xl font-semibold mb-6">
            Data Penghuni
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- NAMA -->
            <div>
                <p class="text-sm text-slate-400">
                    Nama Penghuni
                </p>

                <p class="text-lg font-medium mt-1">
                    {{ $penghuni->nama }}
                </p>
            </div>


            <!-- KAMAR -->
            <div>
                <p class="text-sm text-slate-400">
                    Nomor Kamar
                </p>

                <p class="text-lg font-medium mt-1">
                    {{ $penghuni->kamar->nomor_kamar ?? '-' }}
                </p>
            </div>


            <!-- NO HP -->
            <div>
                <p class="text-sm text-slate-400">
                    Nomor HP
                </p>

                <p class="text-lg font-medium mt-1">
                    {{ $penghuni->no_hp ?? '-' }}
                </p>
            </div>


            <!-- TANGGAL MASUK -->
            <div>
                <p class="text-sm text-slate-400">
                    Tanggal Masuk
                </p>

                <p class="text-lg font-medium mt-1">
                    {{ $penghuni->tanggal_masuk
                        ? \Carbon\Carbon::parse($penghuni->tanggal_masuk)->format('d-m-Y')
                        : '-' }}
                </p>
            </div>


            <!-- TANGGAL KELUAR -->
            <div>
                <p class="text-sm text-slate-400">
                    Tanggal Keluar
                </p>

                <p class="text-lg font-medium mt-1">
                    {{ $penghuni->tanggal_keluar
                        ? \Carbon\Carbon::parse($penghuni->tanggal_keluar)->format('d-m-Y')
                        : '-' }}
                </p>
            </div>


            <!-- STATUS -->
            <div>
                <p class="text-sm text-slate-400">
                    Status
                </p>

                <div class="mt-1">

                    @if($penghuni->status == 'aktif')

                        <span class="inline-block px-3 py-1 rounded-full
                                     bg-emerald-500/20
                                     text-emerald-400 text-sm">
                            Aktif
                        </span>

                    @else

                        <span class="inline-block px-3 py-1 rounded-full
                                     bg-slate-500/20
                                     text-slate-400 text-sm">
                            Tidak Aktif
                        </span>

                    @endif

                </div>
            </div>

        </div>


        <!-- ALAMAT -->
        <div class="mt-6">

            <p class="text-sm text-slate-400">
                Alamat
            </p>

            <p class="text-lg mt-1 text-slate-200">
                {{ $penghuni->alamat ?: 'Tidak ada alamat.' }}
            </p>

        </div>

    </div>


    <!-- TOMBOL -->
    <div class="flex gap-3 mt-6">

        <a href="{{ route('admin.penghuni') }}"
        style="display: inline-block; padding: 12px 20px; border-radius: 8px; background-color: #334155; color: white;">
            Kembali
        </a>

    </div>

</div>

@endsection