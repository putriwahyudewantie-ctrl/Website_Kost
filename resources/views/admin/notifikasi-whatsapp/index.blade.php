@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen bg-[var(--page)] p-4 text-[var(--text)] sm:p-6">

    {{-- Header halaman --}}
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[var(--success-bg)] text-[var(--success-text)] ring-1 ring-[var(--line)]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8A8.5 8.5 0 018.7 3.9a8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/>
                    </svg>
                </div>

                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-[var(--text)] sm:text-3xl">
                        Notifikasi WhatsApp
                    </h1>
                    <p class="mt-1 text-sm text-[var(--muted)]">
                        Pengingat pembayaran untuk penghuni KostKu.
                    </p>
                </div>
            </div>
        </div>

        <div class="inline-flex w-fit items-center gap-2 rounded-full border border-[var(--line)] bg-[var(--surface)] px-4 py-2 text-sm font-medium text-[var(--text)]">
            <span class="h-2 w-2 rounded-full bg-[var(--success-text)]"></span>
            {{ $pembayaran->count() }} Tagihan
        </div>
    </div>

    {{-- Informasi halaman --}}
    <div class="mb-6 flex gap-3 rounded-2xl border border-[var(--line)] bg-[var(--surface)] p-4 sm:p-5">
        <div class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[var(--input)] text-[var(--muted)]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
            </svg>
        </div>

        <div>
            <h2 class="text-sm font-semibold text-[var(--text)]">
                Pengingat tagihan penghuni
            </h2>
            <p class="mt-1 text-sm leading-6 text-[var(--muted)]">
                Pilih tombol WhatsApp untuk membuka percakapan dengan pesan pengingat yang sudah disiapkan.
                Pesan tetap perlu dikirim secara manual.
            </p>
        </div>
    </div>

    {{-- Tabel pembayaran --}}
    <div class="overflow-hidden rounded-2xl border border-[var(--line)] bg-[var(--surface)]">

        <div class="flex flex-col gap-1 border-b border-[var(--line)] px-5 py-4 sm:px-6">
            <h2 class="font-semibold text-[var(--text)]">
                Daftar Tagihan Belum Dibayar
            </h2>
            <p class="text-sm text-[var(--muted)]">
                Informasi penghuni dan jadwal jatuh tempo pembayaran.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">

                <thead class="bg-[var(--input)] text-xs uppercase tracking-wider text-[var(--muted)]">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Nama Penghuni</th>
                        <th class="px-5 py-4 font-semibold">No. Kamar</th>
                        <th class="px-5 py-4 font-semibold">No. HP</th>
                        <th class="px-5 py-4 font-semibold">Jatuh Tempo</th>
                        <th class="px-5 py-4 font-semibold">Jumlah Tagihan</th>
                        <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[var(--line)]">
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

                        <tr class="transition-colors hover:bg-[var(--input)]">

                            <td class="whitespace-nowrap px-5 py-5 text-[var(--muted)]">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-5 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[var(--input)] font-semibold text-[var(--text)] ring-1 ring-[var(--line)]">
                                        {{ strtoupper(substr($nama, 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="font-semibold text-[var(--text)]">
                                            {{ $nama }}
                                        </p>
                                        <p class="mt-1 text-xs text-[var(--muted)]">
                                            Penghuni KostKu
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-5 py-5">
                                <span class="rounded-lg border border-[var(--line)] bg-[var(--input)] px-3 py-1.5 font-medium text-[var(--text)]">
                                    {{ $item->penghuni->kamar->nomor_kamar ?? '-' }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-5 text-[var(--text)]">
                                {{ $item->penghuni->no_hp ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-5">
                                <p class="font-medium text-[var(--text)]">
                                    {{ $jatuhTempo }}
                                </p>

                                @if ($terlambat)
                                    <span class="mt-1 inline-flex rounded-full bg-[var(--danger-bg)] px-2.5 py-1 text-xs font-medium text-[var(--danger-text)]">
                                        Terlambat
                                    </span>
                                @else
                                    <span class="mt-1 inline-flex rounded-full bg-[var(--warning-bg)] px-2.5 py-1 text-xs font-medium text-[var(--warning-text)]">
                                        Belum dibayar
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-5">
                                <span class="font-bold text-[var(--success-text)]">
                                    Rp {{ $jumlah }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-5 text-center">
                                @if ($nomorHP !== '')
                                    <a
                                        href="https://wa.me/{{ $nomorHP }}?text={{ urlencode($pesan) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 font-semibold text-white transition hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:ring-offset-2"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                             viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M20.52 3.48A11.82 11.82 0 0012.08 0C5.52 0 .18 5.34.18 11.9c0 2.1.55 4.15 1.6 5.96L.08 24l6.3-1.65a11.9 11.9 0 005.7 1.45h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.47-8.42zM12.09 21.8a9.87 9.87 0 01-5.03-1.38l-.36-.21-3.74.98 1-3.65-.23-.37a9.84 9.84 0 01-1.51-5.27c0-5.45 4.44-9.89 9.89-9.89a9.82 9.82 0 016.99 2.9 9.82 9.82 0 012.89 6.99c0 5.45-4.44 9.9-9.9 9.9zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.47-.89-.79-1.49-1.77-1.67-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.49 0 1.47 1.07 2.89 1.22 3.09.15.2 2.1 3.2 5.08 4.48.71.31 1.27.5 1.7.64.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.42.25-.7.25-1.3.17-1.42-.07-.13-.27-.2-.57-.35z"/>
                                        </svg>
                                        Kirim Pesan
                                    </a>
                                @else
                                    <span class="inline-flex items-center rounded-xl border border-[var(--danger-bg)] bg-[var(--danger-bg)] px-3 py-2 text-xs font-medium text-[var(--danger-text)]">
                                        Nomor belum tersedia
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[var(--success-bg)] text-[var(--success-text)]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7"
                                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>

                                <h3 class="mt-4 font-semibold text-[var(--text)]">
                                    Semua tagihan sudah tertangani
                                </h3>

                                <p class="mt-2 text-sm text-[var(--muted)]">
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
            <div class="border-t border-[var(--line)] bg-[var(--surface)] px-5 py-4">
                <p class="text-xs text-[var(--muted)]">
                    Menampilkan {{ $pembayaran->count() }} tagihan yang belum dibayar.
                </p>
            </div>
        @endif
    </div>
</div>
@endsection