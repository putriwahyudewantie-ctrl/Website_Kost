@extends('admin.layouts.app')

@section('title', 'Pengingat Pembayaran')

@section('page-title', 'Pengingat Pembayaran')

@section('content')

<div class="space-y-6">

    <!-- JUDUL -->
    <div>
        <h1 class="text-2xl font-bold text-white">
            Pengingat Pembayaran
        </h1>
        <p class="mt-2 text-sm text-slate-400">
            Pantau tagihan penghuni berdasarkan tanggal jatuh tempo.
        </p>
    </div>

    <!-- RINGKASAN -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Belum Jatuh Tempo</p>
            <p class="mt-2 text-2xl font-bold text-emerald-400">
                {{ $pembayaran->getCollection()->filter(fn ($item) => $item->tanggal_jatuh_tempo && $item->tanggal_jatuh_tempo->toDateString() > now()->toDateString())->count() }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Jatuh Tempo Hari Ini</p>
            <p class="mt-2 text-2xl font-bold text-amber-400">
                {{ $pembayaran->getCollection()->filter(fn ($item) => $item->tanggal_jatuh_tempo && $item->tanggal_jatuh_tempo->toDateString() === now()->toDateString())->count() }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
            <p class="text-sm text-slate-400">Terlambat</p>
            <p class="mt-2 text-2xl font-bold text-red-400">
                {{ $pembayaran->getCollection()->filter(fn ($item) => $item->tanggal_jatuh_tempo && $item->tanggal_jatuh_tempo->toDateString() < now()->toDateString())->count() }}
            </p>
        </div>

    </div>

    <!-- TABEL -->
    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">

        <div class="border-b border-slate-800 p-5">
            <h2 class="font-semibold text-white">
                Daftar Tagihan Belum Dibayar
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">

                <thead class="bg-slate-800 text-slate-300">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nama Penghuni</th>
                        <th class="px-5 py-4">Kamar</th>
                        <th class="px-5 py-4">Jumlah Tagihan</th>
                        <th class="px-5 py-4">Jatuh Tempo</th>
                        <th class="px-5 py-4">Status Pengingat</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">

                    @forelse ($pembayaran as $item)

                        @php
                            $jatuhTempo = $item->tanggal_jatuh_tempo?->toDateString();
                            $hariIni = now()->toDateString();
                        @endphp

                        <tr class="hover:bg-slate-800/50">

                            <td class="px-5 py-4 text-slate-400">
                                {{ $pembayaran->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-medium text-white">
                                {{ $item->penghuni->nama ?? 'Penghuni tidak ditemukan' }}
                            </td>

                            <td class="px-5 py-4 text-slate-300">
                                {{ $item->penghuni->kamar->nomor_kamar ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-emerald-400">
                                Rp {{ number_format((float) $item->jumlah, 0, ',', '.') }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-300">
                                {{ $item->tanggal_jatuh_tempo?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                @if (!$jatuhTempo || $jatuhTempo > $hariIni)
                                    <span class="rounded-full bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-400">
                                        Belum Jatuh Tempo
                                    </span>
                                @elseif ($jatuhTempo === $hariIni)
                                    <span class="rounded-full bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-400">
                                        Jatuh Tempo Hari Ini
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-500/10 px-3 py-1 text-xs font-semibold text-red-400">
                                        Terlambat
                                    </span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-400">
                                Tidak ada tagihan yang belum dibayar.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        @if ($pembayaran->hasPages())
            <div class="border-t border-slate-800 p-4">
                {{ $pembayaran->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
