@extends('admin.layouts.app')

@section('title', 'Manajemen Kamar')
@section('page-title', 'Manajemen Kamar')

@section('content')

    <!-- HEADER -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-4 mb-4">

        <div>
            <h1 class="fs-3 fw-bold">
                Manajemen Kamar
            </h1>

            <p class="text-body-secondary mt-1">
                Pantau data dan status kamar kost.
            </p>
        </div>

        @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.kamar.create') }}"
                class="bg-primary hover-bg-primary text-white px-3 py-2 rounded-3 transition">
                + Tambah Kamar
            </a>
        @endif

    </div>

    @if (session('success'))
        <div class="mb-4 rounded-4 border border-success-subtle bg-success-subtle px-3 py-2 small text-success-emphasis" role="status">
            {{ session('success') }}
        </div>
    @endif

    @error('kamar')
        <div class="mb-4 rounded-4 border border-danger-subtle bg-danger-subtle px-3 py-2 small text-danger-emphasis" role="alert">
            {{ $message }}
        </div>
    @enderror

    <form method="GET"
          action="{{ route('admin.kamar') }}"
          class="mb-4 d-flex flex-column gap-3 rounded-4 border border-theme bg-surface p-3 flex-md-row">
        <input
            type="search"
            name="q"
            value="{{ request('q') }}"
            placeholder="Cari nomor kamar, tipe, atau nama penghuni..."
            aria-label="Cari kamar"
            class="w-100 rounded-3 border border-theme bg-surface px-3 py-2 small text-white placeholder-muted form-control"
        >

        <select
            name="status"
            aria-label="Filter status kamar"
            class="rounded-3 border border-theme bg-surface px-3 py-2 small text-white form-select">
            <option value="">Semua Status</option>
            <option value="tersedia" {{ request('status') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
            <option value="terisi" {{ request('status') === 'terisi' ? 'selected' : '' }}>Terisi</option>
            <option value="perbaikan" {{ request('status') === 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
        </select>

        <button type="submit"
                class="rounded-3 bg-primary px-4 py-2 small fw-semibold text-white hover-bg-primary">
            Cari
        </button>

        @if (request()->filled('q') || request()->filled('status'))
            <a href="{{ route('admin.kamar') }}"
               class="rounded-3 border border-theme px-4 py-2 text-center small text-body-secondary hover-bg-page">
                Reset
            </a>
        @endif
    </form>

    <!-- TABEL KAMAR -->
    <div class="bg-surface border border-theme rounded-4 overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-100 text-start">

                <thead class="bg-surface">

                    <tr>
                        <th class="px-4 py-3 small text-body-secondary">
                            No
                        </th>

                        <th class="px-4 py-3 small text-body-secondary">
                            Nomor Kamar
                        </th>

                        <th class="px-4 py-3 small text-body-secondary">
                            Tipe Kamar
                        </th>

                        <th class="px-4 py-3 small text-body-secondary">
                            Harga
                        </th>

                        <th class="px-4 py-3 small text-body-secondary">
                            Status
                        </th>

                        <th class="px-4 py-3 small text-body-secondary">
                            Aksi
                        </th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-theme">

                    @forelse ($kamar as $item)

                        <tr data-url="{{ url('/admin/kamar/' . $item->id) }}"
                            class="baris-kamar hover-bg-page transition cursor-pointer">

                            <td class="px-4 py-3">
                                {{ $kamar->firstItem() + $loop->index }}
                            </td>

                            <td class="px-4 py-3 fw-medium">
                                {{ $item->nomor_kamar }}
                            </td>

                            <td class="px-4 py-3 text-body-secondary">
                                {{ $item->tipe_kamar ?? '-' }}
                            </td>

                            <td class="px-4 py-3 text-body-secondary">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3">

                                @if ($item->status === 'terisi')

                                    <span class="px-2 py-1 rounded-pill small bg-danger-subtle text-danger-emphasis">
                                        Terisi
                                    </span>

                                @elseif ($item->status === 'perbaikan')

                                    <span class="px-2 py-1 rounded-pill small"
                                          style="background: var(--warning-bg); color: var(--warning-text);">
                                        Perbaikan
                                    </span>

                                @else

                                    <span class="px-2 py-1 rounded-pill small bg-success-subtle text-success-emphasis">
                                        Tersedia
                                    </span>

                                @endif

                            </td>

                            <td class="px-4 py-3">

                                <div class="d-flex align-items-center gap-1">

                                    <a href="{{ route('admin.kamar.show', $item->id) }}"
                                        class="crud-icon-button view"
                                        aria-label="Lihat detail kamar {{ $item->nomor_kamar }}"
                                        title="Lihat detail">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"/>
                                            <circle cx="12" cy="12" r="2.5"/>
                                        </svg>
                                    </a>

                                    @if (auth()->user()->role === 'admin')
                                        <a href="{{ route('admin.kamar.edit', $item->id) }}"
                                            class="crud-icon-button edit"
                                            aria-label="Edit kamar {{ $item->nomor_kamar }}"
                                            title="Edit">
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="m14 5 5 5"/>
                                                <path d="M4 20 5.2 15.3 16.7 3.8a2.1 2.1 0 0 1 3 3L8.2 18.3 4 20Z"/>
                                            </svg>
                                        </a>

                                        @if ($item->penghuni_count === 0)
                                            <form action="{{ route('admin.kamar.destroy', $item->id) }}"
                                                method="POST"
                                                class="inline"
                                                onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="crud-icon-button delete"
                                                        aria-label="Hapus kamar {{ $item->nomor_kamar }}"
                                                        title="Hapus">
                                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                                        <path d="M4 7h16"/>
                                                        <path d="m6 7 1 13h10l1-13"/>
                                                        <path d="M9 7V4h6v3"/>
                                                        <path d="M10 11v5M14 11v5"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        @else
                                            <span class="px-2 py-2 small text-body-secondary"
                                                  title="Kamar masih terhubung dengan penghuni">
                                                Sedang dipakai
                                            </span>
                                        @endif
                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="px-4 py-5 text-center">

                                <p class="text-body-secondary">
                                    @if (request()->filled('q') || request()->filled('status'))
                                        Tidak ada kamar yang cocok dengan pencarian atau filter.
                                    @else
                                        Belum ada data kamar.
                                    @endif
                                </p>

                                @unless (request()->filled('q') || request()->filled('status'))
                                    <p class="small text-body-secondary mt-1">
                                        Silakan tambahkan data kamar terlebih dahulu.
                                    </p>
                                @endunless

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="mt-2">
        {{ $kamar->links() }}
    </div>

    <script>
        document.querySelectorAll('.baris-kamar').forEach(function(baris) {
            baris.addEventListener('click', function(event) {

                if (event.target.closest('a, button, form')) {
                    return;
                }

                window.location.href = baris.dataset.url;
            });
        });
    </script>

@endsection