
@extends('admin.layouts.app')

@section('title', 'Arsip Pembayaran')

@section('page-title', 'Arsip Pembayaran')

@section('content')

<div class="stack-gap-4">

    <!-- JUDUL HALAMAN -->
    <div>
        <h1 class="fs-3 fw-bold text-white">
            Arsip Pembayaran
        </h1>
        <p class="mt-2 small text-body-secondary">
            Riwayat pembayaran penghuni KostKu.
        </p>
    </div>

    <!-- PENCARIAN DAN FILTER -->
    <div class="rounded-4 border border-theme bg-surface p-3">

        <form action="{{ route('admin.pembayaran.arsip') }}"
              method="GET"
              class="d-flex flex-column gap-3 flex-sm-row">

            <input
                type="text"
                name="cari"
                value="{{ request('cari') }}"
                placeholder="Cari nama penghuni atau nomor kamar..."
                class="min-w-0 flex-fill rounded-3 border border-theme bg-page px-3 py-2 text-white placeholder-muted form-control">

            <select
                name="status"
                class="rounded-3 border border-theme bg-page px-3 py-2 text-white form-select">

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
                class="rounded-3 bg-primary px-4 py-2 fw-semibold text-body hover-bg-primary">
                Cari
            </button>

            <a
                href="{{ route('admin.pembayaran.arsip') }}"
                class="rounded-3 border border-theme px-4 py-2 text-center text-body-secondary hover-bg-page">
                Reset
            </a>

        </form>

    </div>

    <!-- TABEL PEMBAYARAN -->
    <div class="overflow-hidden rounded-4 border border-theme bg-surface">

        <div class="overflow-x-auto">

            <table class="w-100 min-w-900 text-start small">

                <thead class="bg-surface text-body-secondary">
                    <tr>
                        <th class="px-4 py-3">No.</th>
                        <th class="px-4 py-3">Nama Penghuni</th>
                        <th class="px-4 py-3">Kamar</th>
                        <th class="px-4 py-3">Periode / Jatuh Tempo</th>
                        <th class="px-4 py-3">Tanggal Bayar</th>
                        <th class="px-4 py-3">Jumlah</th>
                        <th class="px-4 py-3">Metode</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-theme">

                    @forelse ($pembayaran as $item)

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

                            <td class="px-4 py-3 text-body-secondary">
                                {{ $item->tanggal_jatuh_tempo?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td class="px-4 py-3 text-body-secondary">
                                {{ $item->tanggal_bayar?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td class="text-nowrap px-4 py-3 text-success-emphasis">
                                Rp {{ number_format((float) $item->jumlah, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-capitalize text-body-secondary">
                                {{ $item->metode_pembayaran ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                @if ($item->status === 'sudah_bayar')
                                    <span class="rounded-pill bg-success-subtle px-2 py-1 small fw-semibold text-success-emphasis">
                                        Sudah Lunas
                                    </span>
                                @else
                                    <span class="rounded-pill bg-danger-subtle px-2 py-1 small fw-semibold text-danger-emphasis">
                                        Belum Lunas
                                    </span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8"
                                class="px-4 py-5 text-center text-body-secondary">
                                Belum ada data pembayaran yang ditemukan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->
        @if ($pembayaran->hasPages())
            <div class="border-top border-theme p-3">
                {{ $pembayaran->links() }}
            </div>
        @endif

    </div>

    <p class="small text-body-secondary">
        Menampilkan {{ $pembayaran->count() }} dari
        {{ $pembayaran->total() }} data pembayaran.
    </p>

</div>

@endsection
