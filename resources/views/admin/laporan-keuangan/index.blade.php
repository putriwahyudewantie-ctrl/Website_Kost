@extends('admin.layouts.app')

@section('content')
<div class="min-vh-100 bg-page p-3 text-body p-sm-4">

    {{-- Header --}}
    <div class="mb-4">
        <h1 class="fs-3 fw-bold text-body">Laporan Keuangan</h1>
        <p class="mt-1 small text-body-secondary">
            Ringkasan pemasukan dan transaksi pembayaran kost.
        </p>
    </div>

    {{-- Filter Bulan dan Tahun --}}
    <form action="{{ route('admin.laporan-keuangan') }}" method="GET"
        class="mb-4 d-flex flex-wrap align-items-end gap-3 rounded-4 border border-theme bg-surface p-3">

        <div>
            <label for="bulan" class="mb-2 d-block small text-body-secondary">Bulan</label>
            <select name="bulan" id="bulan"
                class="rounded-3 border border-theme bg-input px-2 py-2 text-body form-select">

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
            <label for="tahun" class="mb-2 d-block small text-body-secondary">Tahun</label>
            <select name="tahun" id="tahun"
                class="rounded-3 border border-theme bg-input px-2 py-2 text-body form-select">

                @for ($th = now()->year; $th >= now()->year - 5; $th--)
                    <option value="{{ $th }}" @selected((int) $tahun === $th)>
                        {{ $th }}
                    </option>
                @endfor
            </select>
        </div>

        <button type="submit"
            class="rounded-3 bg-primary px-4 py-2 fw-semibold text-page transition hover-bg-primary">
            Tampilkan
        </button>
    </form>

    {{-- Kartu Ringkasan --}}
    <div class="mb-4 d-grid grid-template-1 gap-4 grid-template-sm-2">

        {{-- Total Pemasukan --}}
        <div class="rounded-4 border border-theme bg-surface p-4">
            <div class="mb-2 d-flex align-items-center gap-3">
                <div class="rounded-3 p-2"
                    style="background: var(--success-bg); color: var(--success-text);">
                    <span class="fs-4">💰</span>
                </div>
                <p class="small text-body-secondary">Total Pemasukan</p>
            </div>

            <p class="fs-3 fw-bold" style="color: var(--success-text);">
                Rp {{ number_format((float) $totalPemasukan, 0, ',', '.') }}
            </p>

            <p class="mt-2 small text-body-secondary">
                Bulan yang dipilih
            </p>
        </div>

        {{-- Jumlah Transaksi --}}
        <div class="rounded-4 border border-theme bg-surface p-4">
            <div class="mb-2 d-flex align-items-center gap-3">
                <div class="rounded-3 bg-input p-2 text-body">
                    <span class="fs-4">🧾</span>
                </div>
                <p class="small text-body-secondary">Jumlah Transaksi</p>
            </div>

            <p class="fs-3 fw-bold text-body">
                {{ number_format($jumlahTransaksi, 0, ',', '.') }}
            </p>

            <p class="mt-2 small text-body-secondary">
                Pembayaran yang sudah lunas
            </p>
        </div>

    </div>

    {{-- Grafik Pemasukan per Bulan --}}
    <div class="mb-4 rounded-4 border border-theme bg-surface p-4">

        <div class="mb-4">
            <h2 class="fs-5 fw-semibold text-body">
                Pemasukan per Bulan
            </h2>
            <p class="mt-1 small text-body-secondary">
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
        <div class="w-100 overflow-x-auto">
            <div class="d-flex height-72 min-w-600 gap-3 border-bottom border-theme px-2 gap-sm-3">

                @for ($i = 1; $i <= 12; $i++)
                    @php
                        $nilaiBulan = (float) ($pemasukanBulanan[$i] ?? 0);
                        $persentase = ($nilaiBulan / $nilaiTertinggi) * 100;
                    @endphp

                    <div class="d-flex min-w-0 flex-fill flex-column align-items-center justify-content-end">

                        {{-- Nilai Pemasukan --}}
                        <span class="mb-2 text-nowrap small fw-medium text-body-secondary">
                            @if ($nilaiBulan > 0)
                                Rp {{ number_format($nilaiBulan, 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </span>

                        {{-- Batang Grafik --}}
                        <div class="d-flex height-48 w-100 align-items-end justify-content-center">
                            <div
                                class="w-100 max-w-10 rounded-top transition"
                                style="
                                    height: {{ $nilaiBulan > 0 ? max(4, $persentase) : 0 }}%;
                                    background: var(--success-text);
                                    opacity: 0.9;
                                "
                                title="{{ $namaBulanGrafik[$i] }}: Rp {{ number_format($nilaiBulan, 0, ',', '.') }}"
                            ></div>
                        </div>

                        {{-- Nama Bulan --}}
                        <span class="mt-2 text-nowrap small text-body-secondary">
                            {{ substr($namaBulanGrafik[$i], 0, 3) }}
                        </span>

                    </div>
                @endfor

            </div>
        </div>

        <div class="mt-2 d-flex align-items-center gap-2 small text-body-secondary">
            <span
                class="d-inline-block size-3 rounded-1"
                style="background: var(--success-text);"
            ></span>
            Total pemasukan per bulan
        </div>

    </div>

    {{-- Tabel Detail Transaksi --}}
    <div class="overflow-hidden rounded-4 border border-theme bg-surface">

        <div class="border-bottom border-theme p-4">
            <h2 class="fs-5 fw-semibold text-body">
                Detail Transaksi
            </h2>
            <p class="mt-1 small text-body-secondary">
                Daftar pembayaran yang sudah lunas pada periode terpilih.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-100 text-start small">

                <thead class="small text-uppercase text-body-secondary"
                    style="background: var(--input);">
                    <tr>
                        <th class="px-4 py-3">No.</th>
                        <th class="px-4 py-3">Nama Penghuni</th>
                        <th class="px-4 py-3">Kamar</th>
                        <th class="px-4 py-3">Tanggal Bayar</th>
                        <th class="px-4 py-3">Metode</th>
                        <th class="px-4 py-3 text-end">Jumlah</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-theme">
                    @forelse ($pembayaran as $item)
                        <tr class="transition hover-bg-input">

                            <td class="px-4 py-3 text-body-secondary">
                                {{ $pembayaran->firstItem() + $loop->index }}
                            </td>

                            <td class="px-4 py-3 fw-medium text-body">
                                {{ $item->penghuni->nama ?? 'Penghuni tidak ditemukan' }}
                            </td>

                            <td class="px-4 py-3 text-body">
                                {{ $item->penghuni->kamar->nomor_kamar ?? '-' }}
                            </td>

                            <td class="px-4 py-3 text-body">
                                {{ $item->tanggal_bayar?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                <span
                                    class="rounded-pill px-2 py-1 small"
                                    style="background: var(--input); color: var(--text);"
                                >
                                    {{ ucfirst($item->metode_pembayaran ?? '-') }}
                                </span>
                            </td>

                            <td class="px-4 py-3 text-end fw-semibold"
                                style="color: var(--success-text);">
                                Rp {{ number_format((float) $item->jumlah, 0, ',', '.') }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-5 text-center">
                                <div class="mb-2 fs-2">📊</div>

                                <p class="fw-medium text-body">
                                    Belum ada transaksi
                                </p>

                                <p class="mt-1 small text-body-secondary">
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
            <div class="border-top border-theme p-3">
                {{ $pembayaran->links() }}
            </div>
        @endif

    </div>
</div>
@endsection