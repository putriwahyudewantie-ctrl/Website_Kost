@extends('admin.layouts.app')

@section('content')
<div class="min-vh-100 bg-page p-3 text-body p-sm-4">

    {{-- Header halaman --}}
    <div class="mb-5 d-flex flex-column gap-4 flex-sm-row align-items-sm-center justify-content-sm-between">
        <div>
            <div class="mb-2 d-flex align-items-center gap-3">
                <div class="d-flex size-12 align-items-center justify-content-center rounded-4 bg-success-subtle text-success-emphasis border-theme">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-6" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8A8.5 8.5 0 018.7 3.9a8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/>
                    </svg>
                </div>

                <div>
                    <h1 class="fs-3 fw-bold letter-spacing-tight text-body fs-sm-2">
                        Notifikasi WhatsApp
                    </h1>
                    <p class="mt-1 small text-body-secondary">
                        Pengingat pembayaran untuk penghuni KostKu.
                    </p>
                </div>
            </div>
        </div>

        <div class="d-inline-flex w-fit align-items-center gap-2 rounded-pill border border-theme bg-surface px-3 py-2 small fw-medium text-body">
            <span class="size-2 rounded-pill bg-success-emphasis"></span>
            {{ $pembayaran->count() }} Tagihan
        </div>
    </div>

    {{-- Informasi halaman --}}
    <div class="mb-4 d-flex gap-3 rounded-4 border border-theme bg-surface p-3 p-sm-4">
        <div class="mt-1 d-flex size-9 flex-shrink-0 align-items-center justify-content-center rounded-4 bg-input text-body-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
            </svg>
        </div>

        <div>
            <h2 class="small fw-semibold text-body">
                Pengingat tagihan penghuni
            </h2>
            <p class="mt-1 small lh-base text-body-secondary">
                Pilih tombol WhatsApp untuk membuka percakapan dengan pesan pengingat yang sudah disiapkan.
                Pesan tetap perlu dikirim secara manual.
            </p>
        </div>
    </div>

    {{-- Tabel pembayaran --}}
    <div class="overflow-hidden rounded-4 border border-theme bg-surface">

        <div class="d-flex flex-column gap-1 border-bottom border-theme px-4 py-3 px-sm-4">
            <h2 class="fw-semibold text-body">
                Daftar Tagihan Belum Dibayar
            </h2>
            <p class="small text-body-secondary">
                Informasi penghuni dan jadwal jatuh tempo pembayaran.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-100 min-w-900 text-start small">

                <thead class="bg-input small text-uppercase letter-spacing-wide text-body-secondary">
                    <tr>
                        <th class="px-4 py-3 fw-semibold">No.</th>
                        <th class="px-4 py-3 fw-semibold">Nama Penghuni</th>
                        <th class="px-4 py-3 fw-semibold">No. Kamar</th>
                        <th class="px-4 py-3 fw-semibold">No. HP</th>
                        <th class="px-4 py-3 fw-semibold">Jatuh Tempo</th>
                        <th class="px-4 py-3 fw-semibold">Jumlah Tagihan</th>
                        <th class="px-4 py-3 text-center fw-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-theme">
                    @forelse ($pembayaran as $item)
                        @php
                            $nomorHP = preg_replace(
                                '/\D/',
                                '',
                                $item->penghuni->no_hp ?? ''
                            );

                            if (str_starts_with($nomorHP, '0')) {
                                $nomorHP = '62' . substr($nomorHP, 1);
                            }

                            $nama = $item->penghuni->nama ?? 'Penghuni';

                            $jatuhTempo = \Carbon\Carbon::parse(
                                $item->tanggal_jatuh_tempo
                            )->format('d-m-Y');

                            $terlambat = \Carbon\Carbon::parse(
                                $item->tanggal_jatuh_tempo
                            )->startOfDay()->isPast();

                            $jumlah = number_format(
                                (float) $item->jumlah,
                                0,
                                ',',
                                '.'
                            );

                            $pesan = "Halo {$nama}, kami dari KostKu ingin mengingatkan bahwa tagihan kost Anda sebesar Rp {$jumlah} jatuh tempo pada {$jatuhTempo}. Mohon segera melakukan pembayaran. Jika sudah membayar, silakan abaikan pesan ini. Terima kasih.";
                        @endphp

                        <tr class="transition hover-bg-input">

                            <td class="text-nowrap px-4 py-4 text-body-secondary">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-4 py-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="d-flex size-10 flex-shrink-0 align-items-center justify-content-center rounded-4 bg-input fw-semibold text-body border border-theme">
                                        {{ strtoupper(substr($nama, 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="fw-semibold text-body">
                                            {{ $nama }}
                                        </p>
                                        <p class="mt-1 small text-body-secondary">
                                            Penghuni KostKu
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="text-nowrap px-4 py-4">
                                <span class="rounded-3 border border-theme bg-input px-2 py-1 fw-medium text-body">
                                    {{ $item->penghuni->kamar->nomor_kamar ?? '-' }}
                                </span>
                            </td>

                            <td class="text-nowrap px-4 py-4 text-body">
                                {{ $item->penghuni->no_hp ?? '-' }}
                            </td>

                            <td class="text-nowrap px-4 py-4">
                                <p class="fw-medium text-body">
                                    {{ $jatuhTempo }}
                                </p>

                                @if ($terlambat)
                                    <span class="mt-1 d-inline-flex rounded-pill bg-danger-subtle px-2 py-1 small fw-medium text-danger-emphasis">
                                        Terlambat
                                    </span>
                                @else
                                    <span class="mt-1 d-inline-flex rounded-pill bg-warning-subtle px-2 py-1 small fw-medium text-warning-emphasis">
                                        Belum dibayar
                                    </span>
                                @endif
                            </td>

                            <td class="text-nowrap px-4 py-4">
                                <span class="fw-bold text-success-emphasis">
                                    Rp {{ $jumlah }}
                                </span>
                            </td>

                            <td class="text-nowrap px-4 py-4 text-center">
                                @if ($nomorHP !== '')
                                    <a
                                        href="https://wa.me/{{ $nomorHP }}?text={{ urlencode($pesan) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="d-inline-flex align-items-center justify-content-center gap-2 rounded-4 bg-primary px-3 py-2 fw-semibold text-white transition hover-bg-primary"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="size-4"
                                             viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M20.52 3.48A11.82 11.82 0 0012.08 0C5.52 0 .18 5.34.18 11.9c0 2.1.55 4.15 1.6 5.96L.08 24l6.3-1.65a11.9 11.9 0 005.7 1.45h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.47-8.42zM12.09 21.8a9.87 9.87 0 01-5.03-1.38l-.36-.21-3.74.98 1-3.65-.23-.37a9.84 9.84 0 01-1.51-5.27c0-5.45 4.44-9.89 9.89-9.89a9.82 9.82 0 016.99 2.9 9.82 9.82 0 012.89 6.99c0 5.45-4.44 9.9-9.9 9.9zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.47-.89-.79-1.49-1.77-1.67-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.49 0 1.47 1.07 2.89 1.22 3.09.15.2 2.1 3.2 5.08 4.48.71.31 1.27.5 1.7.64.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.42.25-.7.25-1.3.17-1.42-.07-.13-.27-.2-.57-.35z"/>
                                        </svg>
                                        Kirim Pesan
                                    </a>
                                @else
                                    <span class="d-inline-flex align-items-center rounded-4 border border-danger-subtle bg-danger-subtle px-2 py-2 small fw-medium text-danger-emphasis">
                                        Nomor belum tersedia
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-5 text-center">
                                <div class="mx-auto d-flex size-14 align-items-center justify-content-center rounded-4 bg-success-subtle text-success-emphasis">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="size-7"
                                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>

                                <h3 class="mt-2 fw-semibold text-body">
                                    Semua tagihan sudah tertangani
                                </h3>

                                <p class="mt-2 small text-body-secondary">
                                    Saat ini tidak ada tagihan yang perlu diingatkan.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Footer tabel --}}
        @if ($pembayaran->count() > 0)
            <div class="border-top border-theme bg-surface px-4 py-3">
                <p class="small text-body-secondary">
                    Menampilkan {{ $pembayaran->count() }} tagihan yang belum dibayar.
                </p>
            </div>
        @endif
    </div>
</div>
@endsection