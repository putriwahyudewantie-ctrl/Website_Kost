@extends('admin.layouts.app')

@section('title', 'Manajemen Kamar')
@section('page-title', 'Manajemen Kamar')

@section('content')

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold">
                Manajemen Kamar
            </h1>

            <p class="text-slate-400 mt-1">
                Pantau data dan status kamar kost.
            </p>
        </div>

        @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.kamar.create') }}"
                class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-lg transition">
                + Tambah Kamar
            </a>
        @endif

    </div>


    <!-- TABEL KAMAR -->
    <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-slate-800">

                    <tr>
                        <th class="px-5 py-4 text-sm text-slate-300">
                            No
                        </th>

                        <th class="px-5 py-4 text-sm text-slate-300">
                            Nomor Kamar
                        </th>

                        <th class="px-5 py-4 text-sm text-slate-300">
                            Tipe Kamar
                        </th>

                        <th class="px-5 py-4 text-sm text-slate-300">
                            Harga
                        </th>

                        <th class="px-5 py-4 text-sm text-slate-300">
                            Status
                        </th>

                        <th class="px-5 py-4 text-sm text-slate-300">
                            Aksi
                        </th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-800">

                    @forelse ($kamar as $item)

                        <tr data-url="{{ url('/admin/kamar/' . $item->id) }}"
                            class="baris-kamar hover:bg-slate-800/50 transition cursor-pointer">

                            <td class="px-5 py-4">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-5 py-4 font-medium">
                                {{ $item->nomor_kamar }}
                            </td>

                            <td class="px-5 py-4 text-slate-300">
                                {{ $item->tipe_kamar ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-300">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">

                                @if ($item->status === 'terisi')

                                    <span class="px-3 py-1 rounded-full text-xs bg-red-500/20 text-red-400">
                                        Terisi
                                    </span>

                                @else

                                    <span class="px-3 py-1 rounded-full text-xs bg-emerald-500/20 text-emerald-400">
                                        Tersedia
                                    </span>

                                @endif

                            </td>

                            <td class="px-5 py-4">

                                <div class="flex gap-2">

                                    <a href="{{ route('admin.kamar.show', $item->id) }}"
                                        class="px-3 py-1 rounded-lg bg-blue-500 hover:bg-blue-600 text-white text-sm">
                                        Detail
                                    </a>

                                    @if (auth()->user()->role === 'admin')
                                        <a href="{{ route('admin.kamar.edit', $item->id) }}"
                                            class="px-3 py-1 rounded-lg bg-indigo-500 hover:bg-indigo-600 text-white text-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.kamar.destroy', $item->id) }}"
                                            method="POST"
                                            class="inline">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="px-3 py-1 rounded-lg text-white text-sm"
                                                    style="background-color: #ef4444;">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="px-5 py-10 text-center">

                                <p class="text-slate-400">
                                    Belum ada data kamar.
                                </p>

                                <p class="text-sm text-slate-500 mt-1">
                                    Silakan tambahkan data kamar terlebih dahulu.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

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