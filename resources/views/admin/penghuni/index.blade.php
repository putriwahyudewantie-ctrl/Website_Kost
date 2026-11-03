@extends('admin.layouts.app')

@section('title', 'Data Penghuni')
@section('page-title', 'Data Penghuni')

@section('content')

<style>
    /* AREA UTAMA */
    .penghuni-page {
        max-width: 1200px;
        margin: 0 auto;
        color: #4F5F4B;
    }

    .penghuni-card {
        background: var(--surface, #FFFFFF);
        border: 1px solid #DCE6D9;
        border-radius: 16px;
    }

    /* TOMBOL */
    .btn-penghuni {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 13px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.4;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        transition: background-color .2s ease,
                    border-color .2s ease,
                    transform .2s ease,
                    box-shadow .2s ease;
    }

    .btn-penghuni:hover {
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(65, 85, 60, .08);
    }

    .btn-penghuni:focus-visible {
        outline: 3px solid #B9CCB2;
        outline-offset: 2px;
    }

    /* TAMBAH */
    .btn-tambah {
        background: #E1EBDD;
        color: #496448;
        border-color: #C9DCC4;
    }

    .btn-tambah:hover {
        background: #D2E3CD;
    }

    /* CARI DAN DETAIL */
    .btn-cari,
    .btn-detail {
        background: #E8EFE4;
        color: #526D4E;
        border-color: #D2E0CC;
    }

    .btn-cari:hover,
    .btn-detail:hover {
        background: #DCE8D6;
    }

    /* EDIT */
    .btn-edit {
        background: #F4F0DF;
        color: #807044;
        border-color: #E7E0C5;
    }

    .btn-edit:hover {
        background: #ECE6CE;
    }

    /* ARSIP */
    .btn-arsip {
        background: #F5E8E5;
        color: #9B625B;
        border-color: #EBD3CE;
    }

    .btn-arsip:hover {
        background: #EEDBD6;
    }

    /* RESET */
    .btn-reset {
        background: #F2F3ED;
        color: #687264;
        border-color: #DFE3D8;
    }

    .btn-reset:hover {
        background: #E7EAE0;
    }

    /* INPUT PENCARIAN */
    .input-penghuni {
        width: 100%;
        min-width: 0;
        padding: 11px 14px;
        border: 1px solid #DCE6D9;
        border-radius: 9px;
        background: #FCFDFB;
        color: #4F5F4B;
        outline: none;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .input-penghuni::placeholder {
        color: #929D8C;
        opacity: 1;
    }

    .input-penghuni:focus {
        border-color: #8FA889;
        box-shadow: 0 0 0 3px rgba(143, 168, 137, .20);
    }

    /* SELECT JUMLAH DATA */
    .select-penghuni {
        min-width: 76px;
        padding: 9px 30px 9px 12px;
        border: 1px solid #DCE6D9;
        border-radius: 9px;
        background: #FCFDFB;
        color: #52644E;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        outline: none;
    }

    .select-penghuni:focus {
        border-color: #8FA889;
        box-shadow: 0 0 0 3px rgba(143, 168, 137, .20);
    }

    /* NOTIFIKASI */
    .alert-penghuni {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 16px;
        border: 1px solid #D4E5CE;
        border-radius: 11px;
        background: #F0F7ED;
        color: #52734F;
    }

    /* TABEL */
    .tabel-penghuni {
        background: #FFFFFF;
        border: 1px solid #DCE6D9;
        border-radius: 16px;
        overflow: hidden;
    }

    .tabel-penghuni table {
        border-collapse: separate;
        border-spacing: 0;
    }

    /* HEADER TABEL: SAGE GREEN */
    .tabel-penghuni thead tr {
        background: #E5EDE1;
        color: #50664F;
    }

    .tabel-penghuni thead th {
        padding: 16px 18px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .035em;
        text-transform: uppercase;
        white-space: nowrap;
        border-bottom: 1px solid #D4E0D0;
    }

    /* BARIS TABEL */
    .tabel-penghuni tbody tr {
        background: #FFFFFF;
        transition: background-color .2s ease;
    }

    .tabel-penghuni tbody tr:not(:last-child) td {
        border-bottom: 1px solid #EDF1EA;
    }

    .tabel-penghuni tbody tr:hover {
        background: #F5F8F2;
    }

    .tabel-penghuni tbody td {
        padding: 16px 18px;
        vertical-align: middle;
    }

    /* NOMOR URUT */
    .nomor-penghuni {
        display: inline-flex;
        width: 30px;
        height: 30px;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #EDF2E9;
        color: #60765B;
        font-size: 12px;
        font-weight: 700;
    }

    /* NAMA */
    .nama-penghuni {
        color: #455642;
        font-size: 13px;
        font-weight: 650;
    }

    /* KAMAR */
    .kamar-penghuni {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 10px;
        border: 1px solid #E0D8EB;
        border-radius: 8px;
        background: #F0EDF5;
        color: #78668E;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* NOMOR HP DAN TANGGAL */
    .hp-penghuni,
    .tanggal-penghuni {
        color: #777F70;
        font-size: 13px;
        white-space: nowrap;
    }

    /* STATUS */
    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 11px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .badge-aktif {
        background: #E5F0E0;
        color: #4F754B;
        border: 1px solid #CFE2C8;
    }

    .badge-nonaktif {
        background: #F0F0EC;
        color: #777A70;
        border: 1px solid #E0E1D9;
    }

    /* AKSI */
    .aksi-penghuni {
        min-width: 190px;
    }

    /* DATA KOSONG */
    .kosong-penghuni {
        padding: 48px 20px;
        text-align: center;
        color: #879181;
    }

    .kosong-penghuni .ikon-kosong {
        display: inline-flex;
        width: 58px;
        height: 58px;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
        border-radius: 16px;
        background: #EAF1E5;
        color: #789272;
        font-size: 27px;
    }

    /* PAGINATION */
    .pagination-penghuni {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 17px 18px;
        border-top: 1px solid #DCE6D9;
        background: #FCFDFB;
    }

    .pagination-info {
        color: #7B8575;
        font-size: 13px;
        line-height: 1.6;
    }

    .pagination-info strong {
        color: #52644E;
    }

    .pagination-links {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 5px;
    }

    .page-link-penghuni {
        display: inline-flex;
        min-width: 36px;
        min-height: 36px;
        align-items: center;
        justify-content: center;
        padding: 0 10px;
        border: 1px solid #DCE6D9;
        border-radius: 9px;
        background: #FFFFFF;
        color: #60705B;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: background-color .2s ease,
                    border-color .2s ease;
    }

    .page-link-penghuni:hover {
        background: #EDF3E9;
        border-color: #C9DCC4;
        color: #496448;
    }

    .page-link-penghuni.aktif {
        background: #8FA889;
        border-color: #8FA889;
        color: #FFFFFF;
    }

    .page-link-penghuni.disabled {
        background: #F5F6F2;
        color: #B9BFB3;
        border-color: #E6E9E1;
        cursor: not-allowed;
        pointer-events: none;
    }

    /* RESPONSIF */
    @media (max-width: 640px) {
        .btn-penghuni {
            padding: 9px 11px;
        }

        .tabel-penghuni thead th,
        .tabel-penghuni tbody td {
            padding: 13px 14px;
        }

        .aksi-penghuni {
            min-width: 190px;
        }

        .pagination-penghuni {
            align-items: flex-start;
            flex-direction: column;
        }

        .pagination-links {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .btn-penghuni,
        .tabel-penghuni tbody tr,
        .input-penghuni,
        .page-link-penghuni {
            transition: none;
        }

        .btn-penghuni:hover {
            transform: none;
        }
    }
</style>

<div class="penghuni-page">

    {{-- NOTIFIKASI BERHASIL --}}
    @if(session('success'))
        <div class="alert-penghuni mb-5" role="status">
            <span aria-hidden="true">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- PENCARIAN DAN TOMBOL TAMBAH --}}
    <div class="penghuni-card p-4 sm:p-5 mb-5">
        <form action="{{ route('admin.penghuni') }}"
              method="GET"
              class="flex flex-col sm:flex-row sm:items-end gap-3">

            <div class="flex-1 min-w-0">
                <label for="search"
                       class="block text-sm font-semibold mb-2"
                       style="color: var(--text);">
                    Cari Penghuni
                </label>

                <input
                    type="text"
                    name="search"
                    id="search"
                    value="{{ request('search') }}"
                    placeholder="Nama, nomor kamar, atau nomor HP..."
                    class="input-penghuni"
                >
            </div>

            <div class="flex flex-wrap items-center gap-2">

                <button type="submit" class="btn-penghuni btn-cari">
                    <span aria-hidden="true">⌕</span>
                    Cari
                </button>

                @if(request('search'))
                    <a href="{{ route('admin.penghuni', ['per_page' => request('per_page', 10)]) }}"
                       class="btn-penghuni btn-reset">
                        Reset
                    </a>
                @endif

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.penghuni.create') }}"
                       class="btn-penghuni btn-tambah">
                        <span aria-hidden="true">＋</span>
                        Tambah Penghuni
                    </a>
                @endif

            </div>
        </form>
    </div>

    {{-- INFORMASI HASIL DAN PILIHAN JUMLAH DATA --}}
    <div class="flex flex-wrap items-center justify-between gap-4 mb-3">

        <div class="text-sm" style="color: var(--muted);">
            @if(request('search'))
                Hasil pencarian untuk
                <strong style="color: var(--text);">
                    "{{ request('search') }}"
                </strong>
            @else
                Daftar seluruh penghuni aktif.
            @endif
        </div>

        <form action="{{ route('admin.penghuni') }}"
              method="GET"
              class="flex flex-wrap items-center gap-2">

            @if(request('search'))
                <input type="hidden"
                       name="search"
                       value="{{ request('search') }}">
            @endif

            <label for="per_page"
                   class="text-sm"
                   style="color: var(--muted);">
                Tampilkan
            </label>

            <select name="per_page"
                    id="per_page"
                    class="select-penghuni"
                    onchange="this.form.submit()">

                @foreach([5, 6, 10, 25, 50] as $jumlah)
                    <option value="{{ $jumlah }}"
                        {{ (int) request('per_page', 10) === $jumlah ? 'selected' : '' }}>
                        {{ $jumlah }}
                    </option>
                @endforeach

            </select>

            <span class="text-sm" style="color: var(--muted);">
                data
            </span>
        </form>
    </div>

    {{-- TABEL PENGHUNI --}}
    <div class="tabel-penghuni">
        <div class="overflow-x-auto">
            <table class="w-full text-left">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Penghuni</th>
                        <th>Kamar</th>
                        <th>No. HP</th>
                        <th>Tanggal Masuk</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($penghuni as $item)
                        <tr>
                            {{-- NOMOR URUT --}}
                            <td>
                                <span class="nomor-penghuni">
                                    {{ $penghuni->firstItem() + $loop->index }}
                                </span>
                            </td>

                            {{-- NAMA --}}
                            <td>
                                <span class="nama-penghuni">
                                    {{ $item->nama }}
                                </span>
                            </td>

                            {{-- KAMAR --}}
                            <td>
                                <span class="kamar-penghuni">
                                    {{ $item->kamar->nomor_kamar ?? '-' }}
                                </span>
                            </td>

                            {{-- NOMOR HP --}}
                            <td>
                                <span class="hp-penghuni">
                                    {{ $item->no_hp ?? '-' }}
                                </span>
                            </td>

                            {{-- TANGGAL MASUK --}}
                            <td>
                                <span class="tanggal-penghuni">
                                    {{ $item->tanggal_masuk
                                        ? \Carbon\Carbon::parse($item->tanggal_masuk)->format('d-m-Y')
                                        : '-' }}
                                </span>
                            </td>

                            {{-- STATUS --}}
                            <td>
                                @if($item->status === 'aktif')
                                    <span class="badge-status badge-aktif">
                                        <span aria-hidden="true">●</span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge-status badge-nonaktif">
                                        <span aria-hidden="true">●</span>
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td>
                                <div class="aksi-penghuni flex flex-wrap items-center gap-2">

                                    <a href="{{ route('admin.penghuni.show', $item->id) }}"
                                       class="btn-penghuni btn-detail">
                                        Detail
                                    </a>

                                    @if(auth()->user()->role === 'admin')
                                        <a href="{{ route('admin.penghuni.edit', $item->id) }}"
                                           class="btn-penghuni btn-edit">
                                            Edit
                                        </a>

                                        @if($item->status === 'aktif')
                                            <form
                                                action="{{ route('admin.penghuni.nonaktifkan', $item->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin mengarsipkan penghuni ini?')">

                                                @csrf
                                                @method('PUT')

                                                <button type="submit"
                                                        class="btn-penghuni btn-arsip">
                                                    Arsipkan
                                                </button>
                                            </form>
                                        @endif
                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="kosong-penghuni">

                                    <div class="ikon-kosong" aria-hidden="true">
                                        @if(request('search'))
                                            ⌕
                                        @else
                                            ♙
                                        @endif
                                    </div>

                                    <p class="font-semibold text-base"
                                       style="color: #52644E;">
                                        @if(request('search'))
                                            Penghuni tidak ditemukan.
                                        @else
                                            Belum ada data penghuni.
                                        @endif
                                    </p>

                                    <p class="text-sm mt-2">
                                        @if(request('search'))
                                            Coba gunakan nama, nomor kamar, atau nomor HP yang berbeda.
                                        @else
                                            Data penghuni aktif akan muncul di sini.
                                        @endif
                                    </p>

                                    @if(request('search'))
                                        <a href="{{ route('admin.penghuni', ['per_page' => request('per_page', 10)]) }}"
                                           class="btn-penghuni btn-reset mt-4">
                                            Hapus Pencarian
                                        </a>
                                    @endif

                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- INFORMASI DAN NAVIGASI HALAMAN --}}
        @if($penghuni->total() > 0)
            <div class="pagination-penghuni">

                <div class="pagination-info">
                    Menampilkan
                    <strong>{{ $penghuni->firstItem() }}</strong>
                    sampai
                    <strong>{{ $penghuni->lastItem() }}</strong>
                    dari
                    <strong>{{ $penghuni->total() }}</strong>
                    data penghuni
                </div>

                @if($penghuni->hasPages())
                    <nav class="pagination-links"
                         aria-label="Navigasi halaman penghuni">

                        {{-- SEBELUMNYA --}}
                        @if($penghuni->onFirstPage())
                            <span class="page-link-penghuni disabled">
                                &laquo; Sebelumnya
                            </span>
                        @else
                            <a href="{{ $penghuni->previousPageUrl() }}"
                               class="page-link-penghuni">
                                &laquo; Sebelumnya
                            </a>
                        @endif

                        {{-- NOMOR HALAMAN --}}
                        @foreach($penghuni->getUrlRange(
                            max(1, $penghuni->currentPage() - 2),
                            min($penghuni->lastPage(), $penghuni->currentPage() + 2)
                        ) as $halaman => $url)

                            @if($halaman == $penghuni->currentPage())
                                <span class="page-link-penghuni aktif"
                                      aria-current="page">
                                    {{ $halaman }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                   class="page-link-penghuni">
                                    {{ $halaman }}
                                </a>
                            @endif

                        @endforeach

                        {{-- SELANJUTNYA --}}
                        @if($penghuni->hasMorePages())
                            <a href="{{ $penghuni->nextPageUrl() }}"
                               class="page-link-penghuni">
                                Selanjutnya &raquo;
                            </a>
                        @else
                            <span class="page-link-penghuni disabled">
                                Selanjutnya &raquo;
                            </span>
                        @endif

                    </nav>
                @endif

            </div>
        @endif

    </div>

</div>

@endsection