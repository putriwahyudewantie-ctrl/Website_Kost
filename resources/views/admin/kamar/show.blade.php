@extends('admin.layouts.app')

@section('title', 'Detail Kamar')
@section('page-title', 'Detail Kamar')

@section('content')

<div class="max-w-6xl">

    <!-- HEADER -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold">
            Detail Kamar {{ $kamar->nomor_kamar }}
        </h1>

        <p class="text-slate-400 mt-1">
            Informasi lengkap mengenai kamar.
        </p>
    </div>


    <!-- FOTO + DATA KAMAR -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">

        <!-- GALERI FOTO -->
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-4">

            @if($kamar->fotoKamar->count() > 0)

                <!-- FOTO UTAMA -->
                <div class="relative w-full">

                    <img id="fotoUtama"
                        src="{{ asset('storage/' . $kamar->fotoKamar[0]->foto) }}"
                        data-foto="{{ $kamar->fotoKamar->pluck('foto')->join('|') }}"
                        draggable="false"
                        class="w-full h-80 object-cover rounded-lg select-none"
                        style="touch-action: pan-y;">

                    <!-- TOMBOL KIRI -->
<button type="button"
        onclick="fotoSebelumnya()"
        style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); z-index: 20;"
        class="bg-black/80 hover:bg-black text-white
               w-12 h-12 rounded-full
               flex items-center justify-center
               text-3xl font-bold shadow-lg">
    ‹
</button>

<!-- TOMBOL KANAN -->
<button type="button"
        onclick="fotoBerikutnya()"
        style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); z-index: 20;"
        class="bg-black/80 hover:bg-black text-white
               w-12 h-12 rounded-full
               flex items-center justify-center
               text-3xl font-bold shadow-lg">
    ›
</button>

                </div>


                <!-- INDICATOR -->
                <div id="indikatorFoto"
                     class="flex justify-center gap-2 mt-4">
                </div>

            @else

                <div class="w-full h-80 bg-slate-800 rounded-lg flex items-center justify-center text-slate-400">
                    Belum ada foto kamar
                </div>

            @endif

        </div>


        <!-- DATA KAMAR -->
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">

            <h2 class="text-xl font-semibold mb-5">
                Data Kamar
            </h2>

            <div class="space-y-4">

                <div>
                    <p class="text-sm text-slate-400">
                        Nomor Kamar
                    </p>
                    <p class="text-lg font-medium">
                        {{ $kamar->nomor_kamar }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">
                        Tipe Kamar
                    </p>
                    <p class="text-lg font-medium">
                        {{ $kamar->tipe_kamar }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">
                        Harga
                    </p>
                    <p class="text-lg font-medium text-emerald-400">
                        Rp {{ number_format($kamar->harga, 0, ',', '.') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">
                        Status
                    </p>

                    @if($kamar->status == 'terisi')
                        <span class="inline-block px-3 py-1 rounded-full bg-red-500/20 text-red-400 text-sm">
                            Terisi
                        </span>
                    @else
                        <span class="inline-block px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-400 text-sm">
                            Tersedia
                        </span>
                    @endif

                </div>

            </div>

        </div>

    </div>


    <!-- KETERANGAN -->
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 mt-6">

        <h2 class="text-xl font-semibold mb-3">
            Keterangan
        </h2>

        <p class="text-slate-300 leading-relaxed">
            {{ $kamar->keterangan ?: 'Tidak ada keterangan untuk kamar ini.' }}
        </p>

    </div>


    <!-- TOMBOL -->
    <div class="flex gap-3 mt-6">

        <a href="{{ route('admin.kamar') }}"
           class="px-5 py-3 rounded-lg bg-slate-700 hover:bg-slate-600">
            Kembali
        </a>

        @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.kamar.edit', $kamar->id) }}"
               class="px-5 py-3 rounded-lg bg-blue-500 hover:bg-blue-600 text-white">
                Edit Kamar
            </a>
        @endif

    </div>

</div>


@if($kamar->fotoKamar->count() > 0)

<script>
    const fotoUtama = document.getElementById('fotoUtama');

    const foto = fotoUtama.dataset.foto
        .split('|')
        .map(function(path) {
            return '/storage/' + path;
        });

    let indexFoto = 0;

    const indikatorFoto = document.getElementById('indikatorFoto');


    function tampilkanFoto() {

        fotoUtama.src = foto[indexFoto];

        indikatorFoto.innerHTML = '';

        foto.forEach((item, index) => {

            const titik = document.createElement('button');

            titik.type = 'button';

            titik.className =
                'w-2.5 h-2.5 rounded-full ' +
                (index === indexFoto
                    ? 'bg-emerald-400'
                    : 'bg-slate-600');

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