
@extends('admin.layouts.app')

@section('title', 'Arsip Pembayaran')

@section('page-title', 'Arsip Pembayaran')

@section('content')

<div class="space-y-6">

    <!-- JUDUL HALAMAN -->
    <div>
        <h1 class="text-2xl font-bold text-white">
            Arsip Pembayaran
        </h1>
        <p class="mt-2 text-sm text-slate-400">
            Riwayat pembayaran penghuni KostKu.
        </p>
    </div>

    <!-- PENCARIAN DAN FILTER -->
    <div class="rounded-xl border border-slate-800 bg-slate-900 p-4">

        <form action="{{ route('admin.pembayaran.arsip') }}"
              method="GET"
              class="flex flex-col gap-3 sm:flex-row">

            <input
                type="text"
                name="cari"
                value="{{ request('cari') }}"
                placeholder="Cari nama penghuni atau nomor kamar..."
                class="min-w-0 flex-1 rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none">

            <select
                name="status"
                class="rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white focus:border-emerald-500 focus:outline-none">

                <option value="">Semua Status</option>

                <option value="sudah_bayar"
                    {{ request('status') === 'sudah_bayar' ? 'selected' : '' }}>
                    Sudah Lunas
                </option>

                <option value="belum_bayar"
                    {{ request('status') === 'belum_bayar' ? 'selected' : '' }}>
                    Belum Lunas
                </option>

            </select>

            <button
                type="submit"
                class="rounded-lg bg-emerald-500 px-5 py-3 font-semibold text-slate-950 hover:bg-emerald-400">
                Cari
            </button>

            <a
                href="{{ route('admin.pembayaran.arsip') }}"
                class="rounded-lg border border-slate-700 px-5 py-3 text-center text-slate-300 hover:bg-slate-800">
                Reset
            </a>

        </form>

    </div>

    <!-- TABEL PEMBAYARAN -->
    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[900px] text-left text-sm">

                <thead class="bg-slate-800 text-slate-300">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nama Penghuni</th>
                        <th class="px-5 py-4">Kamar</th>
                        <th class="px-5 py-4">Periode / Jatuh Tempo</th>
                        <th class="px-5 py-4">Tanggal Bayar</th>
                        <th class="px-5 py-4">Jumlah</th>
                        <th class="px-5 py-4">Metode</th>
                        <th class="px-5 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">

                    @forelse ($pembayaran as $item)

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

                            <td class="px-5 py-4 text-slate-300">
                                {{ $item->tanggal_jatuh_tempo?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-300">
                                {{ $item->tanggal_bayar?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-emerald-400">
                                Rp {{ number_format((float) $item->jumlah, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 capitalize text-slate-300">
                                {{ $item->metode_pembayaran ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($item->status === 'sudah_bayar')
                                    <span class="rounded-full bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-400">
                                        Sudah Lunas
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-500/10 px-3 py-1 text-xs font-semibold text-red-400">
                                        Belum Lunas
                                    </span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8"
                                class="px-5 py-10 text-center text-slate-400">
                                Belum ada data pembayaran yang ditemukan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->
        @if ($pembayaran->hasPages())
            <div class="border-t border-slate-800 p-4">
                {{ $pembayaran->links() }}
            </div>
        @endif

    </div>

    <p class="text-sm text-slate-400">
        Menampilkan {{ $pembayaran->count() }} dari
        {{ $pembayaran->total() }} data pembayaran.
    </p>

</div>

@endsection
