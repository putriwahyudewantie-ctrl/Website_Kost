
@extends('admin.layouts.app')

@section('content')
<div class="stack-gap-4 text-body">

    {{-- Judul halaman --}}
    <div>
        <h1 class="fs-3 fw-bold">Layanan Aduan</h1>
        <p class="mt-1 small text-body-secondary">
            Pantau laporan kerusakan dan keluhan penghuni kost.
        </p>
    </div>

    {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <div class="rounded-3 border border-success-subtle bg-success-subtle px-3 py-2 small text-success-emphasis">
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi validasi --}}
    @if ($errors->any())
        <div class="rounded-3 border border-danger-subtle bg-danger-subtle px-3 py-2 small text-danger-emphasis">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Pencarian dan filter --}}
    <form method="GET"
          action="{{ route('admin.layanan-aduan') }}"
          class="d-flex flex-column gap-3 rounded-4 border border-theme bg-surface p-3 flex-md-row">

        <input
            type="text"
            name="cari"
            value="{{ request('cari') }}"
            placeholder="Cari nama penghuni atau judul aduan..."
            class="w-100 rounded-3 border border-theme bg-surface px-3 py-2 small text-white placeholder-muted form-control"
        >

        <select
            name="status"
            class="status-select {{ request('status') ? 'status-' . request('status') : '' }} rounded-3 border border-theme bg-surface px-3 py-2 small text-white form-select"
            onchange="this.classList.remove('status-menunggu', 'status-diproses', 'status-selesai'); if (this.value) this.classList.add('status-' + this.value)">

            <option value="">Semua Status</option>

            <option class="status-menunggu" value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>
                Menunggu
            </option>

            <option class="status-diproses" value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>
                Diproses
            </option>

            <option class="status-selesai" value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>
                Selesai
            </option>
        </select>

        <button
            type="submit"
            class="rounded-3 bg-primary px-4 py-2 small fw-semibold text-white hover-bg-primary">
            Cari
        </button>
    </form>

    {{-- Tabel aduan --}}
    <div class="overflow-hidden rounded-4 border border-theme bg-surface">

        <div class="border-bottom border-theme px-4 py-3">
            <h2 class="fw-semibold">Daftar Pengaduan</h2>
            <p class="mt-1 small text-body-secondary">
                Total data pada halaman ini: {{ $aduan->count() }} aduan
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-100 text-start small">
                <thead class="bg-surface text-body-secondary">
                    <tr>
                        <th class="px-4 py-3">No.</th>
                        <th class="px-4 py-3">Penghuni</th>
                        <th class="px-4 py-3">Judul Aduan</th>
                        <th class="px-4 py-3">Isi Pengaduan</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Status Aduan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-theme">
                    @forelse ($aduan as $item)
                        <tr class="hover-bg-page">

                            <td class="text-nowrap px-4 py-3 text-body-secondary">
                                {{ $aduan->firstItem() + $loop->index }}
                            </td>

                            <td class="text-nowrap px-4 py-3 fw-medium">
                                {{ $item->nama_penghuni ?? 'Penghuni tidak ditemukan' }}
                            </td>

                            <td class="min-w-40 px-4 py-3 fw-medium">
                                {{ $item->judul }}
                            </td>

                            <td class="min-w-56 px-4 py-3 text-body-secondary">
                                {{ \Illuminate\Support\Str::limit($item->isi_pengaduan, 100) }}
                            </td>

                            <td class="text-nowrap px-4 py-3 text-body-secondary">
                                {{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') : '-' }}
                            </td>

                            <td class="min-w-40 px-4 py-3">
                                @if (auth()->user()->role === 'admin')
                                    <form
                                        action="{{ route('admin.layanan-aduan.update-status', $item->id) }}"
                                        method="POST"
                                        class="d-flex flex-column gap-2">

                                        @csrf
                                        @method('PATCH')

                                        <select
                                            name="status"
                                            onchange="this.classList.remove('status-menunggu', 'status-diproses', 'status-selesai'); this.classList.add('status-' + this.value); this.form.requestSubmit()"
                                            aria-label="Ubah status aduan {{ $item->judul }}"
                                            class="status-select status-{{ $item->status }} w-100 rounded-3 border border-theme bg-surface px-2 py-2 small text-white form-select">

                                            <option class="status-menunggu" value="menunggu"
                                                {{ $item->status === 'menunggu' ? 'selected' : '' }}>
                                                Menunggu
                                            </option>

                                            <option class="status-diproses" value="diproses"
                                                {{ $item->status === 'diproses' ? 'selected' : '' }}>
                                                Diproses
                                            </option>

                                            <option class="status-selesai" value="selesai"
                                                {{ $item->status === 'selesai' ? 'selected' : '' }}>
                                                Selesai
                                            </option>
                                        </select>
                                    </form>
                                @else
                                    <span class="text-capitalize">{{ $item->status }}</span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-5 text-center">
                                <div class="fs-2">📭</div>
                                <p class="mt-2 fw-medium">
                                    Belum ada pengaduan
                                </p>
                                <p class="mt-1 small text-body-secondary">
                                    Data pengaduan akan muncul di sini.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($aduan->hasPages())
            <div class="border-top border-theme px-4 py-3">
                {{ $aduan->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
