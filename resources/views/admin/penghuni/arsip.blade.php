
@extends('admin.layouts.app')

@section('title', 'Arsip Penghuni')
@section('page-title', 'Arsip Penghuni')

@section('content')

<div class="max-w-6xl">

    <!-- HEADER -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold">
                Arsip Penghuni
            </h1>

            <p class="text-slate-400 mt-1">
                Riwayat penghuni yang sudah keluar dari kost.
            </p>
        </div>
    </div>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="mb-5 px-4 py-3 rounded-lg bg-emerald-500/20 text-emerald-400">
            {{ session('success') }}
        </div>
    @endif

    <!-- TABEL ARSIP -->
    <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">

                <thead class="bg-slate-800">
                    <tr>
                        <th class="px-5 py-4 text-sm font-semibold">No</th>
                        <th class="px-5 py-4 text-sm font-semibold">Nama Penghuni</th>
                        <th class="px-5 py-4 text-sm font-semibold">Kamar Terakhir</th>
                        <th class="px-5 py-4 text-sm font-semibold">No. HP</th>
                        <th class="px-5 py-4 text-sm font-semibold">Tanggal Masuk</th>
                        <th class="px-5 py-4 text-sm font-semibold">Tanggal Keluar</th>
                        <th class="px-5 py-4 text-sm font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">

                    @forelse($penghuni as $item)
                        <tr class="hover:bg-slate-800/50 transition">

                            <td class="px-5 py-4">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-5 py-4 font-medium">
                                {{ $item->nama }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $item->kamar->nomor_kamar ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $item->no_hp ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $item->tanggal_masuk
                                    ? \Carbon\Carbon::parse($item->tanggal_masuk)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $item->tanggal_keluar
                                    ? \Carbon\Carbon::parse($item->tanggal_keluar)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <a href="{{ route('admin.penghuni.show', $item->id) }}"
                                   style="display: inline-block; padding: 6px 12px; border-radius: 8px; background-color: #3b82f6; color: white;">
                                    Detail
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"
                                class="px-5 py-10 text-center text-slate-400">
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
