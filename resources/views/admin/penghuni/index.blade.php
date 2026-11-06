@extends('admin.layouts.app')

@section('title', 'Data Penghuni')
@section('page-title', 'Data Penghuni')

@section('content')

@push('styles')
    @vite('resources/css/admin/penghuni/index.css')
@endpush

<div class="penghuni-page">

    {{-- NOTIFIKASI BERHASIL --}}
    @if(session('success'))
        <div class="alert-penghuni mb-4" role="status">
            <span aria-hidden="true">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- PENCARIAN DAN TOMBOL TAMBAH --}}
    <div class="penghuni-card p-3 p-sm-4 mb-4">
        <form action="{{ route('admin.penghuni') }}"
              method="GET"
              class="d-flex flex-column flex-sm-row align-items-sm-end gap-3">

            <div class="flex-fill min-w-0">
                <label for="search"
                       class="d-block small fw-semibold mb-2"
                       style="color: var(--text);">
                    Cari Penghuni
                </label>

                <input
                    type="text"
                    name="search"
                    id="search"
                    value="{{ request('search') }}"
                    placeholder="Nama, nomor kamar, atau nomor HP..."
                    class="input-penghuni form-control"
                >
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">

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
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-4 mb-2">

        <div class="small" style="color: var(--muted);">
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
              class="d-flex flex-wrap align-items-center gap-2">

            @if(request('search'))
                <input type="hidden"
                       name="search"
                       value="{{ request('search') }}">
            @endif

            <label for="per_page"
                   class="small"
                   style="color: var(--muted);">
                Tampilkan
            </label>

            <select name="per_page"
                    id="per_page"
                    class="select-penghuni form-select"
                    onchange="this.form.submit()">

                @foreach([5, 6, 10, 25, 50] as $jumlah)
                    <option value="{{ $jumlah }}"
                        {{ (int) request('per_page', 10) === $jumlah ? 'selected' : '' }}>
                        {{ $jumlah }}
                    </option>
                @endforeach

            </select>

            <span class="small" style="color: var(--muted);">
                data
            </span>
        </form>
    </div>

    {{-- TABEL PENGHUNI --}}
    <div class="tabel-penghuni">
        <div class="overflow-x-auto">
            <table class="w-100 text-start">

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
                                <div class="aksi-penghuni d-flex flex-nowrap align-items-center gap-1">

                                    <a href="{{ route('admin.penghuni.show', $item->id) }}"
                                       class="crud-icon-button view"
                                       aria-label="Lihat detail penghuni {{ $item->nama }}"
                                       title="Lihat detail">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"/>
                                            <circle cx="12" cy="12" r="2.5"/>
                                        </svg>
                                    </a>

                                    @if(auth()->user()->role === 'admin')
                                        <a href="{{ route('admin.penghuni.edit', $item->id) }}"
                                           class="crud-icon-button edit"
                                           aria-label="Edit penghuni {{ $item->nama }}"
                                           title="Edit">
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="m14 5 5 5"/>
                                                <path d="M4 20 5.2 15.3 16.7 3.8a2.1 2.1 0 0 1 3 3L8.2 18.3 4 20Z"/>
                                            </svg>
                                        </a>

                                        @if($item->status === 'aktif')
                                            <form
                                                action="{{ route('admin.penghuni.nonaktifkan', $item->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin mengarsipkan penghuni ini?')">

                                                @csrf
                                                @method('PUT')

                                                <button type="submit"
                                                        class="crud-icon-button archive"
                                                        aria-label="Arsipkan penghuni {{ $item->nama }}"
                                                        title="Arsipkan">
                                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                                        <path d="M4 7h16v13H4z"/>
                                                        <path d="M3 4h18v3H3z"/>
                                                        <path d="M10 11h4"/>
                                                    </svg>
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

                                    <p class="fw-semibold fs-6"
                                       style="color: #52644E;">
                                        @if(request('search'))
                                            Penghuni tidak ditemukan.
                                        @else
                                            Belum ada data penghuni.
                                        @endif
                                    </p>

                                    <p class="small mt-2">
                                        @if(request('search'))
                                            Coba gunakan nama, nomor kamar, atau nomor HP yang berbeda.
                                        @else
                                            Data penghuni aktif akan muncul di sini.
                                        @endif
                                    </p>

                                    @if(request('search'))
                                        <a href="{{ route('admin.penghuni', ['per_page' => request('per_page', 10)]) }}"
                                           class="btn-penghuni btn-reset mt-2">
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