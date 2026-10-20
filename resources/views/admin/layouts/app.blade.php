<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Kost')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-950 text-white">

        <!-- LAYOUT UTAMA -->
    <div style="min-height: 100vh;">

        <!-- SIDEBAR -->
        <aside style="
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 256px;
            box-sizing: border-box;
            background-color: #0f172a;
            border-right: 1px solid #1e293b;
            padding: 20px;
            overflow-y: auto;
            z-index: 1000;
        ">

            <!-- LOGO -->
            <div class="mb-8">
                <h1 class="text-xl font-bold">
                    Kost<span class="text-emerald-400">Ku</span>
                </h1>

                <p class="text-sm text-slate-400 mt-1">
                    {{ auth()->user()->role === 'pemilik' ? 'Panel Pemilik' : 'Panel Admin' }}
                </p>
            </div>

            <!-- MENU -->

<!-- MENU SIDEBAR -->
<nav class="space-y-2">

    <!-- DASHBOARD -->
    <a href="{{ auth()->user()->role === 'pemilik' ? route('owner.dashboard') : route('admin.dashboard') }}"
       class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.dashboard', 'owner.dashboard') ? 'bg-slate-800' : '' }} hover:bg-slate-800">
        <span>🏠</span>
        <span>Dashboard</span>
    </a>

    <!-- ARSIP PEMBAYARAN -->
    <a href="{{ route('admin.pembayaran.arsip') }}"
       class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.pembayaran.arsip') ? 'bg-slate-800' : '' }} hover:bg-slate-800">
        <span>📁</span>
        <span>Arsip Pembayaran</span>
    </a>

    <!-- PENGINGAT PEMBAYARAN -->
    <a href="{{ route('admin.pengingat-pembayaran') }}"
       class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.pengingat-pembayaran') ? 'bg-slate-800' : '' }} hover:bg-slate-800">
        <span>🔔</span>
        <span>Pengingat Pembayaran</span>
    </a>

    @if (auth()->user()->role === 'admin')
        <!-- NOTIFIKASI WHATSAPP -->
        <a href="{{ route('admin.notifikasi-whatsapp') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.notifikasi-whatsapp') ? 'bg-slate-800' : '' }} hover:bg-slate-800">
            <span>💬</span>
            <span>Notifikasi WhatsApp</span>
        </a>
    @endif

    <!-- MANAJEMEN KAMAR -->
    <a href="{{ url('/admin/kamar') }}"
       class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.kamar') ? 'bg-slate-800' : '' }} hover:bg-slate-800">
        <span>🛠️</span>
        <span>Manajemen Kamar</span>
    </a>

    <!-- LAPORAN KEUANGAN -->
    <a href="{{ route('admin.laporan-keuangan') }}"
       class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.laporan-keuangan') ? 'bg-slate-800' : '' }} hover:bg-slate-800">
        <span>📊</span>
        <span>Laporan Keuangan</span>
    </a>

    <!-- LAYANAN ADUAN -->
    <a href="{{ route('admin.layanan-aduan') }}"
       class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.layanan-aduan') ? 'bg-slate-800' : '' }} hover:bg-slate-800">
        <span>🛠️</span>
        <span>Layanan Aduan</span>
    </a>

    <!-- DATA PENGHUNI -->
    <a href="{{ route('admin.penghuni') }}"
       class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.penghuni') ? 'bg-slate-800' : '' }} hover:bg-slate-800">
        <span>👥</span>
        <span>Data Penghuni</span>
    </a>

    <!-- ARSIP PENGHUNI -->
    <a href="{{ route('admin.penghuni.arsip') }}"
       class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.penghuni.arsip') ? 'bg-slate-800' : '' }} hover:bg-slate-800">
        <span>📄</span>
        <span>Arsip Penghuni</span>
    </a>

</nav>
        </aside>


        <!-- AREA KONTEN -->
        <div style="
            margin-left: 256px;
            min-height: 100vh;
            min-width: 0;
        ">

            <!-- TOPBAR -->
            <header class="h-16 border-b border-slate-800 bg-slate-900 px-6 flex items-center justify-between">

                <h2 class="font-semibold">
                    @yield('page-title', 'Dashboard')
                </h2>

                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <div class="text-sm font-medium text-white">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-slate-400">{{ ucfirst(auth()->user()->role) }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg border border-slate-700 px-3 py-2 text-xs font-semibold text-slate-200 hover:bg-slate-800">
                            Keluar / ganti akun
                        </button>
                    </form>
                </div>

            </header>

            <!-- PAGE CONTENT -->
            <main class="p-6 min-w-0">

                @yield('content')

            </main>

        </div>

    </div>

</body>
</html>