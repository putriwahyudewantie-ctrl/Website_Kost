@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen bg-slate-950 p-4 text-slate-100 sm:p-6">

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Laporan Keuangan</h1>
        <p class="mt-1 text-sm text-slate-400">
            Ringkasan pemasukan dan transaksi pembayaran kost.
        </p>
    </div>

    {{-- Filter Bulan dan Tahun --}}
    <form action="{{ route('admin.laporan-keuangan') }}" method="GET"
        class="mb-6 flex flex-wrap items-end gap-3 rounded-xl border border-slate-800 bg-slate-900 p-4">

        <div>
            <label for="bulan" class="mb-2 block text-sm text-slate-300">Bulan</label>
            <select name="bulan" id="bulan"
                class="rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-white focus:border-emerald-500 focus:outline-none">

                @foreach ([
                    1 => 'Januari',
                    2 => 'Februari',
                    3 => 'Maret',
                    4 => 'April',
                    5 => 'Mei',
                    6 => 'Juni',
                    7 => 'Juli',
                    8 => 'Agustus',
                    9 => 'September',
                    10 => 'Oktober',
                    11 => 'November',
                    12 => 'Desember'
                ] as $angka => $namaBulan)
                    <option value="{{ $angka }}" @selected((int) $bulan === $angka)>
                        {{ $namaBulan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="tahun" class="mb-2 block text-sm text-slate-300">Tahun</label>
            <select name="tahun" id="tahun"
                class="rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-white focus:border-emerald-500 focus:outline-none">

                @for ($th = now()->year; $th >= now()->year - 5; $th--)
                    <option value="{{ $th }}" @selected((int) $tahun === $th)>
                        {{ $th }}
                    </option>
                @endfor
            </select>
        </div>

        <button type="submit"
            class="rounded-lg bg-emerald-500 px-5 py-2 font-semibold text-slate-950 transition hover:bg-emerald-400">
            Tampilkan
        </button>
    </form>

    {{-- Kartu Ringkasan --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
            <div class="mb-3 flex items-center gap-3">
                <div class="rounded-lg bg-emerald-500/10 p-3 text-emerald-400">
                    <span class="text-xl">💰</span>
                </div>
                <p class="text-sm text-slate-400">Total Pemasukan</p>
            </div>

            <p class="text-2xl font-bold text-emerald-400">
                Rp {{ number_format((float) $totalPemasukan, 0, ',', '.') }}
            </p>

            <p class="mt-2 text-xs text-slate-500">
                Bulan yang dipilih
            </p>
        </div>

        <div class="rounded-xl border border-slate-800 bg-slate-900 p-5">
            <div class="mb-3 flex items-center gap-3">
                <div class="rounded-lg bg-blue-500/10 p-3 text-blue-400">
                    <span class="text-xl">🧾</span>
                </div>
                <p class="text-sm text-slate-400">Jumlah Transaksi</p>
            </div>

            <p class="text-2xl font-bold text-white">
                {{ number_format($jumlahTransaksi, 0, ',', '.') }}
            </p>

            <p class="mt-2 text-xs text-slate-500">
                Pembayaran yang sudah lunas
            </p>
        </div>

    </div>

    {{-- Grafik Pemasukan per Bulan --}}
    <div class="mb-6 rounded-xl border border-slate-800 bg-slate-900 p-5">
        <h2 class="mb-4 text-lg font-semibold text-white">
            Pemasukan per Bulan
        </h2>

        @php
            $namaBulanGrafik = [
                1 => 'Januari',
                2 => 'Februari',
                3 => 'Maret',
                4 => 'April',
                5 => 'Mei',
                6 => 'Juni',
                7 => 'Juli',
                8 => 'Agustus',
                9 => 'September',
                10 => 'Oktober',
                11 => 'November',
                12 => 'Desember'
            ];

            $nilaiTertinggi = max(1, (float) $pemasukanBulanan->max());
        @endphp

        <div class="space-y-4">
            @for ($i = 1; $i <= 12; $i++)
                @php
                    $nilaiBulan = (float) ($pemasukanBulanan[$i] ?? 0);
                    $persentase = ($nilaiBulan / $nilaiTertinggi) * 100;
                    $lebarBar = number_format($persentase, 2, '.', '') . '%';
                @endphp

                <div>
                    <div class="mb-1 flex items-center justify-between gap-3 text-sm">
                        <span class="text-slate-300">
                            {{ $namaBulanGrafik[$i] }}
                        </span>

                        <span class="text-slate-400">
                            Rp {{ number_format($nilaiBulan, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="h-2 overflow-hidden rounded-full bg-slate-800">
                        <div
                            class="h-full rounded-full bg-emerald-500"
                            style="--bar-width: {{ $lebarBar }}; width: var(--bar-width);"
                        ></div>
                    </div>
                </div>
            @endfor
        </div>

        <p class="mt-4 text-xs text-slate-500">
            Grafik menampilkan pemasukan selama tahun {{ $tahun }}.
        </p>
    </div>

    {{-- Tabel Detail Transaksi --}}
    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">

        <div class="border-b border-slate-800 p-5">
            <h2 class="text-lg font-semibold text-white">Detail Transaksi</h2>
            <p class="mt-1 text-sm text-slate-400">
                Daftar pembayaran yang sudah lunas pada periode terpilih.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-slate-800/70 text-xs uppercase text-slate-400">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nama Penghuni</th>
                        <th class="px-5 py-4">Kamar</th>
                        <th class="px-5 py-4">Tanggal Bayar</th>
                        <th class="px-5 py-4">Metode</th>
                        <th class="px-5 py-4 text-right">Jumlah</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">
                    @forelse ($pembayaran as $item)
                        <tr class="transition hover:bg-slate-800/40">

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
                                {{ $item->tanggal_bayar?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="rounded-full bg-slate-800 px-3 py-1 text-xs text-slate-300">
                                    {{ ucfirst($item->metode_pembayaran ?? '-') }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-right font-semibold text-emerald-400">
                                Rp {{ number_format((float) $item->jumlah, 0, ',', '.') }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <div class="mb-2 text-3xl">📊</div>

                                <p class="font-medium text-slate-300">
                                    Belum ada transaksi
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    Tidak ada pembayaran lunas pada bulan dan tahun ini.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if ($pembayaran->hasPages())
            <div class="border-t border-slate-800 p-4">
                {{ $pembayaran->links() }}
            </div>
        @endif

    </div>
</div>
@endsection