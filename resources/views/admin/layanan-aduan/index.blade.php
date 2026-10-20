
@extends('admin.layouts.app')

@section('content')
<div class="space-y-6 text-slate-100">

    {{-- Judul halaman --}}
    <div>
        <h1 class="text-2xl font-bold">Layanan Aduan</h1>
        <p class="mt-1 text-sm text-slate-400">
            Pantau laporan kerusakan dan keluhan penghuni kost.
        </p>
    </div>

    {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <div class="rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-400">
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi validasi --}}
    @if ($errors->any())
        <div class="rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-400">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Pencarian dan filter --}}
    <form method="GET"
          action="{{ route('admin.layanan-aduan') }}"
          class="flex flex-col gap-3 rounded-xl border border-slate-700 bg-slate-800 p-4 md:flex-row">

        <input
            type="text"
            name="cari"
            value="{{ request('cari') }}"
            placeholder="Cari nama penghuni atau judul aduan..."
            class="w-full rounded-lg border border-slate-600 bg-slate-900 px-4 py-2 text-sm text-white placeholder-slate-400 focus:border-emerald-500 focus:outline-none"
        >

        <select
            name="status"
            class="rounded-lg border border-slate-600 bg-slate-900 px-4 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none">

            <option value="">Semua Status</option>

            <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>
                Menunggu
            </option>

            <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>
                Diproses
            </option>

            <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>
                Selesai
            </option>
        </select>

        <button
            type="submit"
            class="rounded-lg bg-emerald-600 px-5 py-2 text-sm font-semibold text-white hover:bg-emerald-500">
            Cari
        </button>
    </form>

    {{-- Tabel aduan --}}
    <div class="overflow-hidden rounded-xl border border-slate-700 bg-slate-800">

        <div class="border-b border-slate-700 px-5 py-4">
            <h2 class="font-semibold">Daftar Pengaduan</h2>
            <p class="mt-1 text-xs text-slate-400">
                Total data pada halaman ini: {{ $aduan->count() }} aduan
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-900/70 text-slate-400">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Penghuni</th>
                        <th class="px-5 py-4">Judul Aduan</th>
                        <th class="px-5 py-4">Isi Pengaduan</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Status Aduan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-700">
                    @forelse ($aduan as $item)
                        <tr class="hover:bg-slate-700/40">

                            <td class="whitespace-nowrap px-5 py-4 text-slate-400">
                                {{ $aduan->firstItem() + $loop->index }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-medium">
                                {{ $item->nama_penghuni ?? 'Penghuni tidak ditemukan' }}
                            </td>

                            <td class="min-w-40 px-5 py-4 font-medium">
                                {{ $item->judul }}
                            </td>

                            <td class="min-w-56 px-5 py-4 text-slate-300">
                                {{ \Illuminate\Support\Str::limit($item->isi_pengaduan, 100) }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-400">
                                {{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') : '-' }}
                            </td>

                            <td class="min-w-40 px-5 py-4">
                                @if (auth()->user()->role === 'admin')
                                    <form
                                        action="{{ route('admin.layanan-aduan.update-status', $item->id) }}"
                                        method="POST"
                                        class="flex flex-col gap-2">

                                        @csrf
                                        @method('PATCH')

                                        <select
                                            name="status"
                                            onchange="this.form.requestSubmit()"
                                            aria-label="Ubah status aduan {{ $item->judul }}"
                                            class="w-full rounded-lg border border-slate-600 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none">

                                            <option value="menunggu"
                                                {{ $item->status === 'menunggu' ? 'selected' : '' }}>
                                                Menunggu
                                            </option>

                                            <option value="diproses"
                                                {{ $item->status === 'diproses' ? 'selected' : '' }}>
                                                Diproses
                                            </option>

                                            <option value="selesai"
                                                {{ $item->status === 'selesai' ? 'selected' : '' }}>
                                                Selesai
                                            </option>
                                        </select>
                                    </form>
                                @else
                                    <span class="capitalize">{{ $item->status }}</span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <div class="text-3xl">📭</div>
                                <p class="mt-3 font-medium">
                                    Belum ada pengaduan
                                </p>
                                <p class="mt-1 text-sm text-slate-400">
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
            <div class="border-t border-slate-700 px-5 py-4">
                {{ $aduan->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
