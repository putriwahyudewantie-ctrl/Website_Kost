<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Kost')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-950 text-white">

    <div class="min-h-screen flex">

        <!-- SIDEBAR -->
        <aside class="w-64 bg-slate-900 border-r border-slate-800 p-5">

            <div class="mb-8">
                <h1 class="text-xl font-bold">
                    Kost<span class="text-emerald-400">Ku</span>
                </h1>

                <p class="text-sm text-slate-400 mt-1">
                    {{ auth()->user()->role === 'pemilik' ? 'Panel Pemilik' : 'Panel Admin' }}
                </p>
            </div>

            <!-- MENU -->
            <nav class="space-y-2">

            <!-- DASHBOARD -->
            <a href="{{ route('admin.dashboard') }}"
            class="block px-4 py-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800' : '' }} hover:bg-slate-800">
                Dashboard
            </a>

            <!-- ARSIP PEMBAYARAN -->
            <a href="{{ route('admin.pembayaran.arsip') }}"
                class="block px-4 py-3 rounded-lg {{ request()->routeIs('admin.pembayaran.arsip') ? 'bg-slate-800' : '' }} hover:bg-slate-800">
                    Arsip Pembayaran
                </a>

            <!-- PENGINGAT -->
            <a href="{{ route('admin.pengingat-pembayaran') }}"
                class="block px-4 py-3 rounded-lg {{ request()->routeIs('admin.pengingat-pembayaran') ? 'bg-slate-800' : '' }} hover:bg-slate-800">
                    Pengingat Pembayaran
            </a>

            <!-- WHATSAPP -->
            <a href="{{ route('admin.notifikasi-whatsapp') }}"
                class="block px-4 py-3 rounded-lg {{ request()->routeIs('admin.notifikasi-whatsapp') ? 'bg-slate-800' : '' }} hover:bg-slate-800">
                    Notifikasi WhatsApp
            </a>

            <!-- KAMAR -->
            <a href="{{ url('/admin/kamar') }}"
            class="block px-4 py-3 rounded-lg {{ request()->routeIs('admin.kamar') ? 'bg-slate-800' : '' }} hover:bg-slate-800">
                Manajemen Kamar
            </a>

            <!-- LAPORAN -->
             <a href="{{ route('admin.laporan-keuangan') }}"
                class="block px-4 py-3 rounded-lg {{ request()->routeIs('admin.laporan-keuangan') ? 'bg-slate-800' : '' }} hover:bg-slate-800">
                Laporan Keuangan
            </a>

            <!-- DATA PENGHUNI -->
            <a href="{{ route('admin.penghuni') }}"
                class="block px-4 py-3 rounded-lg {{ request()->routeIs('admin.penghuni') ? 'bg-slate-800' : '' }} hover:bg-slate-800">
                    Data Penghuni
            </a>

            <!-- ARSIP PENGHUNI -->
            <a href="{{ route('admin.penghuni.arsip') }}"
                class="block px-4 py-3 rounded-lg {{ request()->routeIs('admin.penghuni.arsip') ? 'bg-slate-800' : '' }} hover:bg-slate-800">
                    Arsip Penghuni
            </a>

        </nav>
        </aside>


        <!-- CONTENT -->
        <main class="flex-1">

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
            <div class="p-6">

                @yield('content')

            </div>

        </main>

    </div>

</body>
</html>