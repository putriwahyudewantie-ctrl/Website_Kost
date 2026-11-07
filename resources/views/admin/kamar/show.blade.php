@extends('admin.layouts.app')

@section('title', 'Detail Kamar')
@section('page-title', 'Detail Kamar')

@section('content')

@php
    $tipeKamar = strtolower((string) $kamar->tipe_kamar);
    $fotoTipeKamar = str_contains($tipeKamar, 'premium')
        ? asset('assets/Kamar_Premium.png')
        : (str_contains($tipeKamar, 'eksklusif')
            ? asset('assets/Kamar_Eksklusif.png')
            : asset('assets/Kamar_Standar.png'));
    $fotoGaleri = collect([$fotoTipeKamar])
        ->concat($kamar->fotoKamar->map(fn ($foto) => asset('storage/' . $foto->foto)))
        ->concat([
            str_contains($tipeKamar, 'premium')
                ? asset('assets/KM_Premium.png')
                : (str_contains($tipeKamar, 'eksklusif')
                    ? asset('assets/KM_Eksklusif.png')
                    : asset('assets/KM_Standar.png')),

            str_contains($tipeKamar, 'premium')
                ? asset('assets/Dapur_Kost_Premium.png')
                : (str_contains($tipeKamar, 'eksklusif')
                    ? asset('assets/Dapur_Kost_Eksklusif.png')
                    : asset('assets/Dapur_Kost_Standar.png')),
        ])
        ->unique()
        ->values();
@endphp

<div class="max-w-6xl">

    <!-- HEADER -->
    <div class="mb-4">
        <h1 class="fs-3 fw-bold">
            Detail Kamar {{ $kamar->nomor_kamar }}
        </h1>

        <p class="text-body-secondary mt-1">
            Informasi lengkap mengenai kamar.
        </p>
    </div>


    <!-- FOTO + DATA KAMAR -->
    <div class="d-grid grid-template-1 grid-template-lg-2 gap-4 align-items-start">

        <!-- GALERI FOTO -->
        <div class="bg-surface border border-theme rounded-4 p-3">

            <!-- FOTO UTAMA -->
            <div class="position-relative w-100">

                <img id="fotoUtama"
                    src="{{ $fotoGaleri[0] }}"
                    data-foto="{{ $fotoGaleri->join('|') }}"
                    alt="Foto kamar {{ $kamar->nomor_kamar }} tipe {{ $kamar->tipe_kamar }}"
                    draggable="false"
                    class="w-100 rounded-3 select-none"
                    style="display: block; height: auto; max-height: 500px; object-fit: contain; touch-action: pan-y;">

                @if ($fotoGaleri->count() > 1)
                    <button type="button"
                        onclick="fotoSebelumnya()"
                        aria-label="Tampilkan foto sebelumnya"
                        title="Foto sebelumnya"
                        style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); z-index: 20;"
                        class="bg-black-80 hover-bg-dark text-white size-12 rounded-pill d-flex align-items-center justify-content-center fs-2 fw-bold shadow">
                        ‹
                    </button>

                    <button type="button"
                        onclick="fotoBerikutnya()"
                        aria-label="Tampilkan foto berikutnya"
                        title="Foto berikutnya"
                        style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); z-index: 20;"
                        class="bg-black-80 hover-bg-dark text-white size-12 rounded-pill d-flex align-items-center justify-content-center fs-2 fw-bold shadow">
                        ›
                    </button>
                @endif

            </div>

            @if ($fotoGaleri->count() > 1)
                <div id="indikatorFoto" class="d-flex justify-content-center gap-2 mt-2"></div>
            @endif

        </div>


        <!-- DATA KAMAR -->
        <div class="bg-surface border border-theme rounded-4 p-4">

            <h2 class="fs-4 fw-semibold mb-4">
                Data Kamar
            </h2>

            <div class="stack-gap-3">

                <div>
                    <p class="small text-body-secondary">
                        Nomor Kamar
                    </p>
                    <p class="fs-5 fw-medium">
                        {{ $kamar->nomor_kamar }}
                    </p>
                </div>

                <div>
                    <p class="small text-body-secondary">
                        Tipe Kamar
                    </p>
                    <p class="fs-5 fw-medium">
                        {{ $kamar->tipe_kamar }}
                    </p>
                </div>

                <div>
                    <p class="small text-body-secondary">
                        Harga
                    </p>
                    <p class="fs-5 fw-medium text-success-emphasis">
                        Rp {{ number_format($kamar->harga, 0, ',', '.') }}
                    </p>
                </div>

                <div>
                    <p class="small text-body-secondary">
                        Status
                    </p>

                    @if($kamar->status == 'terisi')
                        <span class="d-inline-block px-2 py-1 rounded-pill bg-danger-subtle text-danger-emphasis small">
                            Terisi
                        </span>
                    @elseif($kamar->status == 'perbaikan')
                        <span class="d-inline-block px-2 py-1 rounded-pill small"
                              style="background: var(--warning-bg); color: var(--warning-text);">
                            Perbaikan
                        </span>
                    @else
                        <span class="d-inline-block px-2 py-1 rounded-pill bg-success-subtle text-success-emphasis small">
                            Tersedia
                        </span>
                    @endif

                </div>

            </div>

        </div>

    </div>


    <!-- KETERANGAN -->
    <div class="bg-surface border border-theme rounded-4 p-4 mt-4">

        <h2 class="fs-4 fw-semibold mb-2">
            Keterangan
        </h2>

        <p class="text-body-secondary lh-relaxed">
            {{ $kamar->keterangan ?: 'Tidak ada keterangan untuk kamar ini.' }}
        </p>

    </div>


    <!-- TOMBOL -->
    <div class="d-flex gap-3 mt-4">

        <a href="{{ route('admin.kamar') }}"
           class="px-4 py-2 rounded-3 bg-page hover-bg-line">
            Kembali
        </a>

        @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.kamar.edit', $kamar->id) }}"
               class="px-4 py-2 rounded-3 bg-primary hover-bg-primary text-white">
                Edit Kamar
            </a>
        @endif

    </div>

</div>


@if($fotoGaleri->count() > 1)

<script>
    const fotoUtama = document.getElementById('fotoUtama');

    const foto = fotoUtama.dataset.foto.split('|');

    let indexFoto = 0;

    const indikatorFoto = document.getElementById('indikatorFoto');


    function tampilkanFoto() {

        fotoUtama.src = foto[indexFoto];

        indikatorFoto.innerHTML = '';

        foto.forEach((item, index) => {

            const titik = document.createElement('button');

            titik.type = 'button';

            titik.className =
                'size-2_5 rounded-pill ' +
                (index === indexFoto
                    ? 'bg-primary'
                    : 'bg-line');
            titik.setAttribute('aria-label', 'Tampilkan foto kamar ' + (index + 1));
            titik.setAttribute('aria-current', index === indexFoto ? 'true' : 'false');

            titik.onclick = function () {
                indexFoto = index;
                tampilkanFoto();
            };

            indikatorFoto.appendChild(titik);
        });
    }


    function fotoBerikutnya() {

        indexFoto++;

        if (indexFoto >= foto.length) {
            indexFoto = 0;
        }

        tampilkanFoto();
    }


    function fotoSebelumnya() {

        indexFoto--;

        if (indexFoto < 0) {
            indexFoto = foto.length - 1;
        }

        tampilkanFoto();
    }


    // ==============================
    // GESER FOTO DENGAN MOUSE / TOUCH
    // ==============================

    let posisiAwal = 0;
    let sedangGeser = false;


    fotoUtama.addEventListener('pointerdown', function(event) {

        sedangGeser = true;
        posisiAwal = event.clientX;

        fotoUtama.style.cursor = 'grabbing';

        fotoUtama.setPointerCapture(event.pointerId);

    });


    fotoUtama.addEventListener('pointerup', function(event) {

        if (!sedangGeser) {
            return;
        }

        sedangGeser = false;

        fotoUtama.style.cursor = 'grab';

        const posisiAkhir = event.clientX;
        const jarakGeser = posisiAkhir - posisiAwal;


        // Geser ke kiri
        if (jarakGeser < -50) {

            fotoBerikutnya();

        }


        // Geser ke kanan
        if (jarakGeser > 50) {

            fotoSebelumnya();

        }

    });


    fotoUtama.addEventListener('pointercancel', function() {

        sedangGeser = false;
        fotoUtama.style.cursor = 'grab';

    });


    tampilkanFoto();

</script>

@endif

@endsection