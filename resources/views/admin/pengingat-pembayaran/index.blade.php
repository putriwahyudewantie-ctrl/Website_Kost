@extends('admin.layouts.app')

@section('title', 'Pengingat Pembayaran')

@section('page-title', 'Pengingat Pembayaran')

@section('content')

<div class="stack-gap-4">

    <!-- JUDUL -->
    <div>
        <h1 class="fs-3 fw-bold text-white">
            Pengingat Pembayaran
        </h1>
        <p class="mt-2 small text-body-secondary">
            Pantau tagihan penghuni berdasarkan tanggal jatuh tempo.
        </p>
    </div>

    <!-- RINGKASAN -->
    <div class="d-grid grid-template-1 gap-4 grid-template-sm-3">

        <div class="rounded-4 border border-theme bg-surface p-4">
            <p class="small text-body-secondary">Belum Jatuh Tempo</p>
            <p class="mt-2 fs-3 fw-bold text-success-emphasis">
                {{ $pembayaran->getCollection()->filter(fn ($item) => $item->tanggal_jatuh_tempo && $item->tanggal_jatuh_tempo->toDateString() > now()->toDateString())->count() }}
            </p>
        </div>

        <div class="rounded-4 border border-theme bg-surface p-4">
            <p class="small text-body-secondary">Jatuh Tempo Hari Ini</p>
            <p class="mt-2 fs-3 fw-bold text-warning-emphasis">
                {{ $pembayaran->getCollection()->filter(fn ($item) => $item->tanggal_jatuh_tempo && $item->tanggal_jatuh_tempo->toDateString() === now()->toDateString())->count() }}
            </p>
        </div>

        <div class="rounded-4 border border-theme bg-surface p-4">
            <p class="small text-body-secondary">Terlambat</p>
            <p class="mt-2 fs-3 fw-bold text-danger-emphasis">
                {{ $pembayaran->getCollection()->filter(fn ($item) => $item->tanggal_jatuh_tempo && $item->tanggal_jatuh_tempo->toDateString() < now()->toDateString())->count() }}
            </p>
        </div>

    </div>

    <!-- TABEL -->
    <div class="overflow-hidden rounded-4 border border-theme bg-surface">

        <div class="border-bottom border-theme p-4">
            <h2 class="fw-semibold text-white">
                Daftar Tagihan Belum Dibayar
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-100 min-w-850 text-start small">

                <thead class="bg-surface text-body-secondary">
                    <tr>
                        <th class="px-4 py-3">No.</th>
                        <th class="px-4 py-3">Nama Penghuni</th>
                        <th class="px-4 py-3">Kamar</th>
                        <th class="px-4 py-3">Jumlah Tagihan</th>
                        <th class="px-4 py-3">Jatuh Tempo</th>
                        <th class="px-4 py-3">Status Pengingat</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-theme">

                    @forelse ($pembayaran as $item)

                        @php
                            $jatuhTempo = $item->tanggal_jatuh_tempo?->toDateString();
                            $hariIni = now()->toDateString();
                        @endphp

                        <tr class="hover-bg-page">

                            <td class="px-4 py-3 text-body-secondary">
                                {{ $pembayaran->firstItem() + $loop->index }}
                            </td>

                            <td class="px-4 py-3 fw-medium text-white">
                                {{ $item->penghuni->nama ?? 'Penghuni tidak ditemukan' }}
                            </td>

                            <td class="px-4 py-3 text-body-secondary">
                                {{ $item->penghuni->kamar->nomor_kamar ?? '-' }}
                            </td>

                            <td class="text-nowrap px-4 py-3 text-success-emphasis">
                                Rp {{ number_format((float) $item->jumlah, 0, ',', '.') }}
                            </td>

                            <td class="text-nowrap px-4 py-3 text-body-secondary">
                                {{ $item->tanggal_jatuh_tempo?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                @if (!$jatuhTempo || $jatuhTempo > $hariIni)
                                    <span class="rounded-pill bg-success-subtle px-2 py-1 small fw-semibold text-success-emphasis">
                                        Belum Jatuh Tempo
                                    </span>
                                @elseif ($jatuhTempo === $hariIni)
                                    <span class="rounded-pill bg-warning-subtle px-2 py-1 small fw-semibold text-warning-emphasis">
                                        Jatuh Tempo Hari Ini
                                    </span>
                                @else
                                    <span class="rounded-pill bg-danger-subtle px-2 py-1 small fw-semibold text-danger-emphasis">
                                        Terlambat
                                    </span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-4 py-5 text-center text-body-secondary">
                                Tidak ada tagihan yang belum dibayar.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        @if ($pembayaran->hasPages())
            <div class="border-top border-theme p-3">
                {{ $pembayaran->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
