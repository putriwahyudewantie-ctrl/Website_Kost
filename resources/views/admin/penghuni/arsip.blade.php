
@extends('admin.layouts.app')

@section('title', 'Arsip Penghuni')
@section('page-title', 'Arsip Penghuni')

@section('content')

<div class="max-w-6xl">

    <!-- HEADER -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fs-3 fw-bold">
                Arsip Penghuni
            </h1>

            <p class="text-body-secondary mt-1">
                Riwayat penghuni yang sudah keluar dari kost.
            </p>
        </div>
    </div>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="mb-4 px-3 py-2 rounded-3 bg-success-subtle text-success-emphasis">
            {{ session('success') }}
        </div>
    @endif

    <!-- TABEL ARSIP -->
    <div class="bg-surface border border-theme rounded-4 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-100 text-start">

                <thead class="bg-surface">
                    <tr>
                        <th class="px-4 py-3 small fw-semibold">No</th>
                        <th class="px-4 py-3 small fw-semibold">Nama Penghuni</th>
                        <th class="px-4 py-3 small fw-semibold">Kamar Terakhir</th>
                        <th class="px-4 py-3 small fw-semibold">No. HP</th>
                        <th class="px-4 py-3 small fw-semibold">Tanggal Masuk</th>
                        <th class="px-4 py-3 small fw-semibold">Tanggal Keluar</th>
                        <th class="px-4 py-3 small fw-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-theme">

                    @forelse($penghuni as $item)
                        <tr class="hover-bg-page transition">

                            <td class="px-4 py-3">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-4 py-3 fw-medium">
                                {{ $item->nama }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->kamar->nomor_kamar ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->no_hp ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->tanggal_masuk
                                    ? \Carbon\Carbon::parse($item->tanggal_masuk)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->tanggal_keluar
                                    ? \Carbon\Carbon::parse($item->tanggal_keluar)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td class="px-4 py-3">
                                <a href="{{ route('admin.penghuni.show', $item->id) }}"
                                   class="crud-icon-button view"
                                   aria-label="Lihat detail penghuni {{ $item->nama }}"
                                   title="Lihat detail">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"/>
                                        <circle cx="12" cy="12" r="2.5"/>
                                    </svg>
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"
                                class="px-4 py-5 text-center text-body-secondary">
                                Belum ada penghuni yang diarsipkan.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
