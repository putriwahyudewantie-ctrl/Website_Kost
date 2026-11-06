@extends('admin.layouts.app')

@section('title', 'Detail Penghuni')
@section('page-title', 'Detail Penghuni')

@section('content')

<div class="max-w-5xl">

    <!-- HEADER -->
    <div class="mb-4">
        <h1 class="fs-3 fw-bold">
            Detail Penghuni
        </h1>

        <p class="text-body-secondary mt-1">
            Informasi lengkap mengenai penghuni.
        </p>
    </div>


    <!-- DATA PENGHUNI -->
    <div class="bg-surface border border-theme rounded-4 p-4">

        <h2 class="fs-4 fw-semibold mb-4">
            Data Penghuni
        </h2>

        <div class="d-grid grid-template-1 grid-template-md-2 gap-4">

            <!-- NAMA -->
            <div>
                <p class="small text-body-secondary">
                    Nama Penghuni
                </p>

                <p class="fs-5 fw-medium mt-1">
                    {{ $penghuni->nama }}
                </p>
            </div>


            <!-- KAMAR -->
            <div>
                <p class="small text-body-secondary">
                    Nomor Kamar
                </p>

                <p class="fs-5 fw-medium mt-1">
                    {{ $penghuni->kamar->nomor_kamar ?? '-' }}
                </p>
            </div>


            <!-- NO HP -->
            <div>
                <p class="small text-body-secondary">
                    Nomor HP
                </p>

                <p class="fs-5 fw-medium mt-1">
                    {{ $penghuni->no_hp ?? '-' }}
                </p>
            </div>


            <!-- TANGGAL MASUK -->
            <div>
                <p class="small text-body-secondary">
                    Tanggal Masuk
                </p>

                <p class="fs-5 fw-medium mt-1">
                    {{ $penghuni->tanggal_masuk
                        ? \Carbon\Carbon::parse($penghuni->tanggal_masuk)->format('d-m-Y')
                        : '-' }}
                </p>
            </div>


            <!-- TANGGAL KELUAR -->
            <div>
                <p class="small text-body-secondary">
                    Tanggal Keluar
                </p>

                <p class="fs-5 fw-medium mt-1">
                    {{ $penghuni->tanggal_keluar
                        ? \Carbon\Carbon::parse($penghuni->tanggal_keluar)->format('d-m-Y')
                        : '-' }}
                </p>
            </div>


            <!-- STATUS -->
            <div>
                <p class="small text-body-secondary">
                    Status
                </p>

                <div class="mt-1">

                    @if($penghuni->status == 'aktif')

                        <span class="d-inline-block px-2 py-1 rounded-pill bg-success-subtle text-success-emphasis small">
                            Aktif
                        </span>

                    @else

                        <span class="d-inline-block px-2 py-1 rounded-pill bg-line-subtle text-body-secondary small">
                            Tidak Aktif
                        </span>

                    @endif

                </div>
            </div>

        </div>


        <!-- ALAMAT -->
        <div class="mt-4">

            <p class="small text-body-secondary">
                Alamat
            </p>

            <p class="fs-5 mt-1 text-body">
                {{ $penghuni->alamat ?: 'Tidak ada alamat.' }}
            </p>

        </div>

    </div>


    <!-- TOMBOL -->
    <div class="d-flex gap-3 mt-4">

        <a href="{{ route('admin.penghuni') }}"
        style="display: inline-block; padding: 12px 20px; border-radius: 8px; background-color: #334155; color: white;">
            Kembali
        </a>

    </div>

</div>

@endsection