@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen bg-[var(--page)] p-4 text-[var(--text)] sm:p-6">

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-[var(--text)]">Laporan Keuangan</h1>
        <p class="mt-1 text-sm text-[var(--muted)]">
            Ringkasan pemasukan dan transaksi pembayaran kost.
        </p>
    </div>

    {{-- Filter Bulan dan Tahun --}}
    <form action="{{ route('admin.laporan-keuangan') }}" method="GET"
        class="mb-6 flex flex-wrap items-end gap-3 rounded-xl border border-[var(--line)] bg-[var(--surface)] p-4">

        <div>
            <label for="bulan" class="mb-2 block text-sm text-[var(--muted)]">Bulan</label>
            <select name="bulan" id="bulan"
                class="rounded-lg border border-[var(--line)] bg-[var(--input)] px-3 py-2 text-[var(--text)] focus:border-[var(--accent)] focus:outline-none">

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
            <label for="tahun" class="mb-2 block text-sm text-[var(--muted)]">Tahun</label>
            <select name="tahun" id="tahun"
                class="rounded-lg border border-[var(--line)] bg-[var(--input)] px-3 py-2 text-[var(--text)] focus:border-[var(--accent)] focus:outline-none">

                @for ($th = now()->year; $th >= now()->year - 5; $th--)
                    <option value="{{ $th }}" @selected((int) $tahun === $th)>
                        {{ $th }}
                    </option>
                @endfor
            </select>
        </div>

        <button type="submit"
            class="rounded-lg bg-[var(--accent)] px-5 py-2 font-semibold text-[var(--page)] transition hover:bg-[var(--accent-hover)]">
            Tampilkan
        </button>
    </form>

    {{-- Kartu Ringkasan --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">

        {{-- Total Pemasukan --}}
        <div class="rounded-xl border border-[var(--line)] bg-[var(--surface)] p-5">
            <div class="mb-3 flex items-center gap-3">
                <div class="rounded-lg p-3"
                    style="background: var(--success-bg); color: var(--success-text);">
                    <span class="text-xl">💰</span>
                </div>
                <p class="text-sm text-[var(--muted)]">Total Pemasukan</p>
            </div>

            <p class="text-2xl font-bold" style="color: var(--success-text);">
                Rp {{ number_format((float) $totalPemasukan, 0, ',', '.') }}
            </p>

            <p class="mt-2 text-xs text-[var(--muted)]">
                Bulan yang dipilih
            </p>
        </div>

        {{-- Jumlah Transaksi --}}
        <div class="rounded-xl border border-[var(--line)] bg-[var(--surface)] p-5">
            <div class="mb-3 flex items-center gap-3">
                <div class="rounded-lg bg-[var(--input)] p-3 text-[var(--text)]">
                    <span class="text-xl">🧾</span>
                </div>
                <p class="text-sm text-[var(--muted)]">Jumlah Transaksi</p>
            </div>

            <p class="text-2xl font-bold text-[var(--text)]">
                {{ number_format($jumlahTransaksi, 0, ',', '.') }}
            </p>

            <p class="mt-2 text-xs text-[var(--muted)]">
                Pembayaran yang sudah lunas
            </p>
        </div>

    </div>

    {{-- Grafik Pemasukan per Bulan --}}
    <div class="mb-6 rounded-xl border border-[var(--line)] bg-[var(--surface)] p-5">

        <div class="mb-5">
            <h2 class="text-lg font-semibold text-[var(--text)]">
                Pemasukan per Bulan
            </h2>
            <p class="mt-1 text-sm text-[var(--muted)]">
                Grafik pemasukan selama tahun {{ $tahun }}.
            </p>
        </div>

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

        {{-- Area Grafik --}}
        <div class="w-full overflow-x-auto">
            <div class="flex h-72 min-w-[600px] gap-3 border-b border-[var(--line)] px-2 sm:gap-5">

                @for ($i = 1; $i <= 12; $i++)
                    @php
                        $nilaiBulan = (float) ($pemasukanBulanan[$i] ?? 0);
                        $persentase = ($nilaiBulan / $nilaiTertinggi) * 100;
                    @endphp

                    <div class="flex min-w-0 flex-1 flex-col items-center justify-end">

                        {{-- Nilai Pemasukan --}}
                        <span class="mb-2 whitespace-nowrap text-xs font-medium text-[var(--muted)]">
                            @if ($nilaiBulan > 0)
                                Rp {{ number_format($nilaiBulan, 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </span>

                        {{-- Batang Grafik --}}
                        <div class="flex h-48 w-full items-end justify-center">
                            <div
                                class="w-full max-w-10 rounded-t-md transition-all duration-300"
                                style="
                                    height: {{ $nilaiBulan > 0 ? max(4, $persentase) : 0 }}%;
                                    background: var(--success-text);
                                    opacity: 0.9;
                                "
                                title="{{ $namaBulanGrafik[$i] }}: Rp {{ number_format($nilaiBulan, 0, ',', '.') }}"
                            ></div>
                        </div>

                        {{-- Nama Bulan --}}
                        <span class="mt-3 whitespace-nowrap text-xs text-[var(--muted)]">
                            {{ substr($namaBulanGrafik[$i], 0, 3) }}
                        </span>

                    </div>
                @endfor

            </div>
        </div>

        <div class="mt-4 flex items-center gap-2 text-xs text-[var(--muted)]">
            <span
                class="inline-block h-3 w-3 rounded-sm"
                style="background: var(--success-text);"
            ></span>
            Total pemasukan per bulan
        </div>

    </div>

    {{-- Tabel Detail Transaksi --}}
    <div class="overflow-hidden rounded-xl border border-[var(--line)] bg-[var(--surface)]">

        <div class="border-b border-[var(--line)] p-5">
            <h2 class="text-lg font-semibold text-[var(--text)]">
                Detail Transaksi
            </h2>
            <p class="mt-1 text-sm text-[var(--muted)]">
                Daftar pembayaran yang sudah lunas pada periode terpilih.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="text-xs uppercase text-[var(--muted)]"
                    style="background: var(--input);">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nama Penghuni</th>
                        <th class="px-5 py-4">Kamar</th>
                        <th class="px-5 py-4">Tanggal Bayar</th>
                        <th class="px-5 py-4">Metode</th>
                        <th class="px-5 py-4 text-right">Jumlah</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[var(--line)]">
                    @forelse ($pembayaran as $item)
                        <tr class="transition hover:bg-[var(--input)]">

                            <td class="px-5 py-4 text-[var(--muted)]">
                                {{ $pembayaran->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-medium text-[var(--text)]">
                                {{ $item->penghuni->nama ?? 'Penghuni tidak ditemukan' }}
                            </td>

                            <td class="px-5 py-4 text-[var(--text)]">
                                {{ $item->penghuni->kamar->nomor_kamar ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-[var(--text)]">
                                {{ $item->tanggal_bayar?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <span
                                    class="rounded-full px-3 py-1 text-xs"
                                    style="background: var(--input); color: var(--text);"
                                >
                                    {{ ucfirst($item->metode_pembayaran ?? '-') }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-right font-semibold"
                                style="color: var(--success-text);">
                                Rp {{ number_format((float) $item->jumlah, 0, ',', '.') }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <div class="mb-2 text-3xl">📊</div>

                                <p class="font-medium text-[var(--text)]">
                                    Belum ada transaksi
                                </p>

                                <p class="mt-1 text-sm text-[var(--muted)]">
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
            <div class="border-t border-[var(--line)] p-4">
                {{ $pembayaran->links() }}
            </div>
        @endif

    </div>
</div>
@endsection