@extends('admin.layouts.app')

@section('title', 'Data Penghuni')
@section('page-title', 'Data Penghuni')

@section('content')

<div class="max-w-6xl">

    <!-- HEADER -->
    <div class="flex items-center justify-between mb-6">

        <div>
            <h1 class="text-2xl font-bold">
                 Data Penghuni
            </h1>

            <p class="text-slate-400 mt-1">
                Pantau data penghuni kost.
            </p>
        </div>

        @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.penghuni.create') }}"
               class="px-4 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white">
                + Tambah Penghuni
            </a>
        @endif

    </div>


    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="mb-5 px-4 py-3 rounded-lg bg-emerald-500/20 text-emerald-400">
            {{ session('success') }}
        </div>
    @endif


    <!-- TABEL PENGHUNI -->
    <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-slate-800">
                    <tr>

                        <th class="px-5 py-4 text-sm font-semibold">
                            No
                        </th>

                        <th class="px-5 py-4 text-sm font-semibold">
                            Nama Penghuni
                        </th>

                        <th class="px-5 py-4 text-sm font-semibold">
                            Kamar
                        </th>

                        <th class="px-5 py-4 text-sm font-semibold">
                            No. HP
                        </th>

                        <th class="px-5 py-4 text-sm font-semibold">
                            Tanggal Masuk
                        </th>

                        <th class="px-5 py-4 text-sm font-semibold">
                            Status
                        </th>

                        <th class="px-5 py-4 text-sm font-semibold">
                            Aksi
                        </th>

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

                                @if($item->status == 'aktif')

                                    <span class="px-3 py-1 rounded-full
                                                 bg-emerald-500/20
                                                 text-emerald-400
                                                 text-sm">
                                        Aktif
                                    </span>

                                @else

                                    <span class="px-3 py-1 rounded-full
                                                 bg-slate-500/20
                                                 text-slate-400
                                                 text-sm">
                                        Tidak Aktif
                                    </span>

                                @endif

                            </td>

                            <td class="px-5 py-4">
                                <div class="flex gap-2">

                                    <a href="{{ route('admin.penghuni.show', $item->id) }}"
                                    class="px-3 py-1 rounded-lg bg-blue-500 hover:bg-blue-600 text-white text-sm">
                                        Detail
                                    </a>

                                    @if (auth()->user()->role === 'admin')
                                        <a href="{{ route('admin.penghuni.edit', $item->id) }}"
                                        class="px-3 py-1 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-sm">
                                            Edit
                                        </a>

                                        @if($item->status == 'aktif')
                                            <form action="{{ route('admin.penghuni.nonaktifkan', $item->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin mengarsipkan penghuni ini?')">

                                                @csrf
                                                @method('PUT')

                                                <button type="submit"
                                                        style="padding: 6px 12px; border-radius: 8px; background-color: #ef4444; color: white; border: none; cursor: pointer;">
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

                            <td colspan="7"
                                class="px-5 py-10 text-center text-slate-400">

                                Belum ada data penghuni.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection