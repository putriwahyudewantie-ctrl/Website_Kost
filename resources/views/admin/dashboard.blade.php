@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('content')

    <div class="mb-6">
        <h1 class="text-2xl font-bold">
            Selamat Datang, Admin 👋
        </h1>

        <p class="text-slate-400 mt-1">
            Kelola data dan aktivitas kost melalui halaman admin.
        </p>
    </div>


    <!-- STATISTIK -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
            <p class="text-slate-400 text-sm">
                Total Kamar
            </p>

            <h3 class="text-3xl font-bold mt-2">
                {{ $totalKamar }}
            </h3>
        </div>


        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
            <p class="text-slate-400 text-sm">
                Kamar Terisi
            </p>

            <h3 class="text-3xl font-bold mt-2">
                {{ $kamarTerisi }}
            </h3>
        </div>


        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
            <p class="text-slate-400 text-sm">
                Penghuni
            </p>

            <h3 class="text-3xl font-bold mt-2">
                {{ $totalPenghuni }}
            </h3>
        </div>


        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
            <p class="text-slate-400 text-sm">
                Belum Bayar
            </p>

            <h3 class="text-3xl font-bold mt-2">
                {{ $belumBayar }}
            </h3>
        </div>

    </div>


    <!-- MENU UTAMA -->
    <div class="mb-4">
        <h2 class="text-xl font-bold">
            Menu Admin
        </h2>

        <p class="text-slate-400 text-sm">
            Pilih menu untuk mengelola sistem kost.
        </p>
    </div>


    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">


        <!-- ARSIP PEMBAYARAN -->
        <a href="#"
           class="bg-slate-900 border border-slate-800 rounded-xl p-5 hover:border-emerald-400 transition">

            <div class="text-3xl mb-4">
                📁
            </div>

            <h3 class="font-semibold text-lg">
                Arsip Pembayaran
            </h3>

            <p class="text-sm text-slate-400 mt-2">
                Kelola dan lihat riwayat pembayaran penghuni.
            </p>

        </a>


        <!-- PENGINGAT -->
        <a href="#"
           class="bg-slate-900 border border-slate-800 rounded-xl p-5 hover:border-emerald-400 transition">

            <div class="text-3xl mb-4">
                🔔
            </div>

            <h3 class="font-semibold text-lg">
                Pengingat Pembayaran
            </h3>

            <p class="text-sm text-slate-400 mt-2">
                Atur pengingat sebelum jatuh tempo pembayaran.
            </p>

        </a>


        <!-- WHATSAPP -->
        <a href="#"
           class="bg-slate-900 border border-slate-800 rounded-xl p-5 hover:border-emerald-400 transition">

            <div class="text-3xl mb-4">
                💬
            </div>

            <h3 class="font-semibold text-lg">
                Notifikasi WhatsApp
            </h3>

            <p class="text-sm text-slate-400 mt-2">
                Kirim informasi dan pengingat pembayaran kepada penghuni.
            </p>

        </a>


        <!-- KAMAR -->
        <a href="{{ url('/admin/kamar') }}"
            class="bg-slate-900 border border-slate-800 rounded-xl p-5 hover:border-emerald-400 transition">

            <div class="text-3xl mb-4">
                🏠
            </div>

            <h3 class="font-semibold text-lg">
                Manajemen Kamar
            </h3>

            <p class="text-sm text-slate-400 mt-2">
                Kelola status kamar tersedia, terisi, atau kosong.
            </p>

        </a>


        <!-- LAPORAN -->
        <a href="#"
           class="bg-slate-900 border border-slate-800 rounded-xl p-5 hover:border-emerald-400 transition">

            <div class="text-3xl mb-4">
                📊
            </div>

            <h3 class="font-semibold text-lg">
                Laporan Keuangan
            </h3>

            <p class="text-sm text-slate-400 mt-2">
                Lihat laporan pemasukan dan transaksi kost.
            </p>

        </a>

        <!-- ADUAN -->
        <a href="#"
           class="bg-slate-900 border border-slate-800 rounded-xl p-5 hover:border-emerald-400 transition">

            <div class="text-3xl mb-4">
                🛠️
            </div>

            <h3 class="font-semibold text-lg">
                Layanan Aduan
            </h3>

            <p class="text-sm text-slate-400 mt-2">
                Kelola laporan kerusakan dan keluhan penghuni.
            </p>

        </a>


        <!-- ARSIP PENGHUNI -->
        <a href="#"
           class="bg-slate-900 border border-slate-800 rounded-xl p-5 hover:border-emerald-400 transition">

            <div class="text-3xl mb-4">
                📄
            </div>

            <h3 class="font-semibold text-lg">
                Arsip Penghuni
            </h3>

            <p class="text-sm text-slate-400 mt-2">
                Kelola data dan dokumen penghuni kost.
            </p>

        </a>

    </div>

@endsection