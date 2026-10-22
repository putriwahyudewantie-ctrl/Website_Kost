@extends('admin.layouts.app')

@section('title', auth()->user()->role === 'pemilik' ? 'Dashboard Pemilik' : 'Dashboard Admin')
@section('page-title', auth()->user()->role === 'pemilik' ? 'Dashboard Pemilik' : 'Dashboard Admin')

@section('content')

    <!-- HEADER DASHBOARD -->
    <div class="dashboard-welcome-banner relative overflow-hidden bg-gradient-to-br from-slate-900 via-slate-900 to-emerald-950 border border-slate-800 rounded-2xl p-6 md:p-8 mb-8">
        <div class="absolute -right-10 -top-10 w-48 h-48 bg-emerald-400/10 rounded-full blur-3xl"></div>
        <div class="absolute right-20 bottom-0 w-32 h-32 bg-emerald-500/5 rounded-full blur-2xl"></div>
        <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 bg-emerald-400/10 text-emerald-300 border border-emerald-400/20 rounded-full px-3 py-1.5 text-xs font-semibold tracking-wider mb-4">
                    <span class="w-2 h-2 bg-emerald-400 rounded-full"></span>
                    KOSTGO {{ strtoupper(auth()->user()->role) }} PANEL
                </div>

                <h1 class="text-2xl md:text-3xl font-bold text-white tracking-tight">
                    Selamat Datang, {{ auth()->user()->name }}!
                    <span class="inline-block">👋</span>
                </h1>

                <p class="text-sm md:text-base text-slate-400 mt-3 max-w-xl leading-relaxed">
                    Pantau kamar, penghuni, dan pembayaran kost dari satu dashboard yang praktis.
                </p>
            </div>

            <div class="flex items-center gap-4 self-start md:self-auto">
                <div class="hidden sm:block text-right">
                    <p class="text-xs text-slate-500 uppercase tracking-wider">Sistem</p>
                    <p class="text-sm font-semibold text-emerald-300 mt-1">KostKu Management</p>
                </div>

                <div class="dashboard-welcome-icon flex items-center justify-center w-16 h-16 md:w-20 md:h-20 rounded-2xl bg-emerald-400/10 border border-emerald-400/20 shadow-lg shadow-emerald-950/20">
                    <span class="text-4xl md:text-5xl">🏡</span>
                </div>
            </div>
        </div>
    </div>


    <!-- RINGKASAN STATISTIK -->
    <section class="mb-9">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-5">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-400 mb-2">
                    Ikhtisar
                </p>
                <h2 class="text-xl font-bold text-white">Ringkasan Kost</h2>
                <p class="text-sm text-slate-400 mt-1">
                    Gambaran kondisi kost berdasarkan data yang tercatat.
                </p>
            </div>

            <div class="inline-flex items-center gap-2 self-start sm:self-auto bg-slate-900 border border-slate-800 rounded-xl px-3 py-2">
                <span class="text-sm">📋</span>
                <span class="text-xs font-medium text-slate-400">Statistik utama</span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <!-- TOTAL KAMAR -->
            <div class="group relative overflow-hidden bg-slate-900 border border-slate-800 rounded-2xl p-5 hover:border-emerald-400/40 transition duration-300">
                <div class="absolute right-0 top-0 w-24 h-24 bg-emerald-400/5 rounded-full blur-2xl group-hover:bg-emerald-400/10 transition"></div>

                <div class="relative flex items-start justify-between">
                    <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-emerald-400/10 border border-emerald-400/10 text-2xl">
                        🏠
                    </div>
                    <span class="text-xs font-medium text-emerald-300 bg-emerald-400/10 rounded-full px-3 py-1.5">
                        Total
                    </span>
                </div>

                <p class="text-sm text-slate-400 mt-5">Total Kamar</p>
                <h3 class="text-3xl font-bold text-white mt-1 tracking-tight">
                    {{ $totalKamar }}
                </h3>
                <p class="text-xs text-slate-500 mt-2">Kamar yang terdaftar dalam sistem</p>

                <div class="h-1 w-full bg-slate-800 rounded-full mt-5 overflow-hidden">
                    <div class="h-full w-full bg-emerald-400/70 rounded-full"></div>
                </div>
            </div>


            <!-- KAMAR TERISI -->
            <div class="group relative overflow-hidden bg-slate-900 border border-slate-800 rounded-2xl p-5 hover:border-sky-400/40 transition duration-300">
                <div class="absolute right-0 top-0 w-24 h-24 bg-sky-400/5 rounded-full blur-2xl group-hover:bg-sky-400/10 transition"></div>

                <div class="relative flex items-start justify-between">
                    <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-sky-400/10 border border-sky-400/10 text-2xl">
                        🛏️
                    </div>
                    <span class="text-xs font-medium text-sky-300 bg-sky-400/10 rounded-full px-3 py-1.5">
                        Terisi
                    </span>
                </div>

                <p class="text-sm text-slate-400 mt-5">Kamar Terisi</p>
                <h3 class="text-3xl font-bold text-white mt-1 tracking-tight">
                    {{ $kamarTerisi }}
                </h3>
                <p class="text-xs text-slate-500 mt-2">Kamar yang sedang ditempati</p>

                <div class="h-1 w-full bg-slate-800 rounded-full mt-5 overflow-hidden">
                    <div class="h-full bg-sky-400/70 rounded-full"
                         style="width: {{ $totalKamar > 0 ? min(100, max(0, ($kamarTerisi / $totalKamar) * 100)) : 0 }}%;">
                    </div>
                </div>
            </div>


            <!-- TOTAL PENGHUNI -->
            <div class="group relative overflow-hidden bg-slate-900 border border-slate-800 rounded-2xl p-5 hover:border-violet-400/40 transition duration-300">
                <div class="absolute right-0 top-0 w-24 h-24 bg-violet-400/5 rounded-full blur-2xl group-hover:bg-violet-400/10 transition"></div>

                <div class="relative flex items-start justify-between">
                    <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-violet-400/10 border border-violet-400/10 text-2xl">
                        👥
                    </div>
                    <span class="text-xs font-medium text-violet-300 bg-violet-400/10 rounded-full px-3 py-1.5">
                        Penghuni
                    </span>
                </div>

                <p class="text-sm text-slate-400 mt-5">Total Penghuni</p>
                <h3 class="text-3xl font-bold text-white mt-1 tracking-tight">
                    {{ $totalPenghuni }}
                </h3>
                <p class="text-xs text-slate-500 mt-2">Penghuni yang tercatat dalam sistem</p>

                <div class="h-1 w-full bg-slate-800 rounded-full mt-5 overflow-hidden">
                    <div class="h-full w-full bg-violet-400/70 rounded-full"></div>
                </div>
            </div>


            <!-- PEMBAYARAN BELUM LUNAS -->
            <div class="group relative overflow-hidden bg-slate-900 border border-slate-800 rounded-2xl p-5 hover:border-amber-400/40 transition duration-300">
                <div class="absolute right-0 top-0 w-24 h-24 bg-amber-400/5 rounded-full blur-2xl group-hover:bg-amber-400/10 transition"></div>

                <div class="relative flex items-start justify-between">
                    <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-amber-400/10 border border-amber-400/10 text-2xl">
                        💰
                    </div>
                    <span class="text-xs font-medium text-amber-300 bg-amber-400/10 rounded-full px-3 py-1.5">
                        Perhatian
                    </span>
                </div>

                <p class="text-sm text-slate-400 mt-5">Belum Bayar</p>
                <h3 class="text-3xl font-bold text-white mt-1 tracking-tight">
                    {{ $belumBayar }}
                </h3>
                <p class="text-xs text-slate-500 mt-2">Pembayaran yang perlu dipantau</p>

                <div class="h-1 w-full bg-slate-800 rounded-full mt-5 overflow-hidden">
                    <div class="h-full w-full bg-amber-400/70 rounded-full"></div>
                </div>
            </div>

        </div>
    </section>

    @if (auth()->user()->role === 'admin')
        <section class="mb-9 rounded-2xl border border-cyan-400/20 bg-cyan-400/5 p-5 md:p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-cyan-300 mb-2">
                        Koneksi akun penghuni
                    </p>
                    <h2 class="text-lg font-bold text-white">
                        {{ $akunPenghuniBelumTerhubung }} akun menunggu ditautkan
                    </h2>
                    <p class="text-sm text-slate-400 mt-1">
                        Tautkan akun yang sudah mendaftar ke data penghuni aktif agar mereka dapat masuk ke portal.
                    </p>
                </div>

                @if ($akunPenghuniBelumTerhubung > 0)
                    <a href="{{ route('admin.penghuni.create') }}"
                       class="inline-flex shrink-0 items-center justify-center rounded-lg bg-cyan-500 px-4 py-3 font-semibold text-slate-950 hover:bg-cyan-400">
                        Hubungkan akun
                    </a>
                @else
                    <span class="inline-flex shrink-0 items-center rounded-lg border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-sm font-semibold text-emerald-300">
                        Semua akun sudah terhubung
                    </span>
                @endif
            </div>
        </section>
    @endif


    <!-- RINGKASAN KONDISI KOST -->
    <section class="mb-10">
        <div class="mb-5">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-400 mb-2">
                Pantauan
            </p>
            <h2 class="text-xl font-bold text-white">Kondisi Kost Saat Ini</h2>
            <p class="text-sm text-slate-400 mt-1">
                Ringkasan otomatis dari statistik yang tersedia.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <!-- KONDISI KAMAR -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-emerald-400/10 text-xl">
                        🏘️
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-white">Kondisi Kamar</h3>
                        <p class="text-xs text-slate-500">Berdasarkan data kamar</p>
                    </div>
                </div>

                @if ($totalKamar > 0)
                    <p class="text-sm text-slate-300 leading-relaxed">
                        Sebanyak <span class="font-semibold text-emerald-300">{{ $kamarTerisi }}</span>
                        dari <span class="font-semibold text-white">{{ $totalKamar }}</span> kamar tercatat sedang terisi.
                    </p>
                    <p class="text-xs text-slate-500 mt-3">
                        {{ number_format(min(100, max(0, ($kamarTerisi / $totalKamar) * 100)), 1, ',', '.') }}% dari total kamar.
                    </p>
                @else
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Belum ada data kamar yang dapat diringkas.
                    </p>
                @endif
            </div>


            <!-- KONDISI PEMBAYARAN -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-amber-400/10 text-xl">
                        💳
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-white">Kondisi Pembayaran</h3>
                        <p class="text-xs text-slate-500">Berdasarkan data pembayaran</p>
                    </div>
                </div>

                @if ($belumBayar > 0)
                    <p class="text-sm text-slate-300 leading-relaxed">
                        Ada <span class="font-semibold text-amber-300">{{ $belumBayar }}</span>
                        pembayaran yang belum diselesaikan dan perlu dipantau.
                    </p>
                @else
                    <p class="text-sm text-slate-300 leading-relaxed">
                        Tidak ada pembayaran berstatus belum bayar yang tercatat pada ringkasan ini.
                    </p>
                @endif
            </div>


            <!-- KONDISI PENGHUNI -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-violet-400/10 text-xl">
                        👥
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-white">Data Penghuni</h3>
                        <p class="text-xs text-slate-500">Berdasarkan data tercatat</p>
                    </div>
                </div>

                <p class="text-sm text-slate-300 leading-relaxed">
                    Saat ini terdapat <span class="font-semibold text-violet-300">{{ $totalPenghuni }}</span>
                    penghuni yang tercatat dalam sistem.
                </p>
            </div>

        </div>
    </section>


    <!-- MENU PENGELOLAAN -->
    <section class="mb-5">
        <div class="flex items-start gap-3 mb-5">
            <div class="w-1.5 h-12 bg-emerald-400 rounded-full"></div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-400 mb-1">
                    Akses cepat
                </p>
                <h2 class="text-xl font-bold text-white">Menu Pengelolaan</h2>
                <p class="text-sm text-slate-400 mt-1">
                    Pilih menu untuk melanjutkan pengelolaan KostKu.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <!-- ARSIP PEMBAYARAN -->
            <a href="{{ route('admin.pembayaran.arsip') }}"
               class="group flex flex-col bg-slate-900 border border-slate-800 rounded-2xl p-5 hover:border-emerald-400/50 hover:bg-slate-800/70 transition duration-300">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-emerald-400/10 text-2xl group-hover:scale-105 transition">
                        📁
                    </div>
                    <span class="text-slate-600 group-hover:text-emerald-400 transition text-xl">↗</span>
                </div>
                <h3 class="font-semibold text-white mt-5">Arsip Pembayaran</h3>
                <p class="text-sm text-slate-400 mt-2 leading-relaxed">
                    Lihat riwayat pembayaran penghuni.
                </p>
            </a>


            <!-- PENGINGAT PEMBAYARAN -->
            <a href="{{ route('admin.pengingat-pembayaran') }}"
               class="group flex flex-col bg-slate-900 border border-slate-800 rounded-2xl p-5 hover:border-amber-400/50 hover:bg-slate-800/70 transition duration-300">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-amber-400/10 text-2xl group-hover:scale-105 transition">
                        🔔
                    </div>
                    <span class="text-slate-600 group-hover:text-amber-400 transition text-xl">↗</span>
                </div>
                <h3 class="font-semibold text-white mt-5">Pengingat Pembayaran</h3>
                <p class="text-sm text-slate-400 mt-2 leading-relaxed">
                    Pantau tagihan dan status jatuh tempo pembayaran.
                </p>
            </a>


            <!-- NOTIFIKASI WHATSAPP -->
            @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.notifikasi-whatsapp') }}"
               class="group flex flex-col bg-slate-900 border border-slate-800 rounded-2xl p-5 hover:border-green-400/50 hover:bg-slate-800/70 transition duration-300">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-green-400/10 text-2xl group-hover:scale-105 transition">
                        💬
                    </div>
                    <span class="text-slate-600 group-hover:text-green-400 transition text-xl">↗</span>
                </div>
                <h3 class="font-semibold text-white mt-5">Notifikasi WhatsApp</h3>
                <p class="text-sm text-slate-400 mt-2 leading-relaxed">
                    Kelola informasi dan pengingat untuk penghuni.
                </p>
            </a>
            @endif


            <!-- MANAJEMEN KAMAR -->
            <a href="{{ route('admin.kamar') }}"
               class="group flex flex-col bg-slate-900 border border-slate-800 rounded-2xl p-5 hover:border-sky-400/50 hover:bg-slate-800/70 transition duration-300">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-sky-400/10 text-2xl group-hover:scale-105 transition">
                        🏠
                    </div>
                    <span class="text-slate-600 group-hover:text-sky-400 transition text-xl">↗</span>
                </div>
                <h3 class="font-semibold text-white mt-5">Manajemen Kamar</h3>
                <p class="text-sm text-slate-400 mt-2 leading-relaxed">
                    Pantau data kamar dan status ketersediaannya.
                </p>
            </a>


            <!-- LAPORAN KEUANGAN -->
            <a href="{{ route('admin.laporan-keuangan') }}"
               class="group flex flex-col bg-slate-900 border border-slate-800 rounded-2xl p-5 hover:border-violet-400/50 hover:bg-slate-800/70 transition duration-300">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-violet-400/10 text-2xl group-hover:scale-105 transition">
                        📊
                    </div>
                    <span class="text-slate-600 group-hover:text-violet-400 transition text-xl">↗</span>
                </div>
                <h3 class="font-semibold text-white mt-5">Laporan Keuangan</h3>
                <p class="text-sm text-slate-400 mt-2 leading-relaxed">
                    Lihat ringkasan pemasukan dan transaksi kost.
                </p>
            </a>


            <!-- LAYANAN ADUAN -->
            <a href="{{ route('admin.layanan-aduan') }}"
               class="group flex flex-col bg-slate-900 border border-slate-800 rounded-2xl p-5 hover:border-orange-400/50 hover:bg-slate-800/70 transition duration-300">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-orange-400/10 text-2xl group-hover:scale-105 transition">
                        🛠️
                    </div>
                    <span class="text-slate-600 group-hover:text-orange-400 transition text-xl">↗</span>
                </div>
                <h3 class="font-semibold text-white mt-5">Layanan Aduan</h3>
                <p class="text-sm text-slate-400 mt-2 leading-relaxed">
                    Pantau laporan kerusakan dan keluhan penghuni.
                </p>
            </a>


            <!-- DATA PENGHUNI -->
            <a href="{{ route('admin.penghuni') }}"
               class="group flex flex-col bg-slate-900 border border-slate-800 rounded-2xl p-5 hover:border-cyan-400/50 hover:bg-slate-800/70 transition duration-300">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-cyan-400/10 text-2xl group-hover:scale-105 transition">
                        👥
                    </div>
                    <span class="text-slate-600 group-hover:text-cyan-400 transition text-xl">↗</span>
                </div>
                <h3 class="font-semibold text-white mt-5">Data Penghuni</h3>
                <p class="text-sm text-slate-400 mt-2 leading-relaxed">
                    Lihat data penghuni kost.
                </p>
            </a>


            <!-- ARSIP PENGHUNI -->
            <a href="{{ route('admin.penghuni.arsip') }}"
               class="group flex flex-col bg-slate-900 border border-slate-800 rounded-2xl p-5 hover:border-pink-400/50 hover:bg-slate-800/70 transition duration-300">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-pink-400/10 text-2xl group-hover:scale-105 transition">
                        📄
                    </div>
                    <span class="text-slate-600 group-hover:text-pink-400 transition text-xl">↗</span>
                </div>
                <h3 class="font-semibold text-white mt-5">Arsip Penghuni</h3>
                <p class="text-sm text-slate-400 mt-2 leading-relaxed">
                    Lihat data penghuni yang sudah tidak aktif.
                </p>
            </a>

        </div>
    </section>

@endsection