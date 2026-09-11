<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>KostGo — Aplikasi Kasir & Manajemen Kost Terlengkap di Indonesia</title>
  <meta name="description" content="KostGo: Software kasir kos-kosan, sistem manajemen kamar, monitoring okupansi, kalkulator listrik & air, notifikasi WhatsApp otomatis, dan laporan keuangan. Gratis, mudah, dan modern.">
  <meta name="keywords" content="aplikasi kost, software kasir kost, aplikasi manajemen kos-kosan, sistem kasir kost online, pembukuan kosan, tagihan kos otomatis, aplikasi kontrakan">
  <meta name="author" content="Tim Pengembang KostGo - Tugas UAS Kelompok">

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            brand: {
              50: '#eef2ff',
              100: '#e0e7ff',
              200: '#c7d2fe',
              300: '#a5b4fc',
              400: '#818cf8',
              500: '#6366f1',
              600: '#4f46e5',
              700: '#4338ca',
              800: '#3730a3',
              900: '#312e81',
              950: '#1e1b4b',
            }
          }
        }
      }
    }
  </script>

  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- Custom CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="bg-slate-50 text-slate-800 dark:bg-slate-950 dark:text-slate-100 transition-colors duration-200 antialiased selection:bg-indigo-500 selection:text-white">

  <!-- 1. TOP ANNOUNCEMENT BANNER -->
  <div class="bg-gradient-to-r from-indigo-700 via-purple-700 to-pink-600 text-white text-xs sm:text-sm py-2 px-4 text-center font-medium relative z-50">
    <div class="max-w-7xl mx-auto flex items-center justify-center gap-2">
      <span class="bg-white/20 px-2 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider">Tugas UAS</span>
      <span>🎉 Prototipe Web Manajemen & Kasir Kost Modern (KostGo) — Siap Demo!</span>
      <a href="{{ route('dashboard') }}" class="underline font-semibold hover:text-indigo-200 transition-colors ml-1 inline-flex items-center gap-1">
        Buka Demo Kasir <i data-lucide="arrow-right" class="w-3.5 h-3.5 inline"></i>
      </a>
    </div>
  </div>

  <!-- 2. NAVBAR (Glassmorphism & Fixed) -->
  <header class="sticky top-0 z-40 glass-nav transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
      <!-- Logo -->
      <a href="{{ route('landing') }}" class="flex items-center gap-3 group">
        <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-indigo-600 to-purple-600 flex items-center justify-center text-white shadow-lg shadow-indigo-500/25 group-hover:scale-105 transition-transform">
          <i data-lucide="home" class="w-6 h-6"></i>
        </div>
        <div>
          <div class="flex items-center gap-1.5">
            <span class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">Kost<span class="text-indigo-600 dark:text-indigo-400">Go</span></span>
            <span class="text-[10px] uppercase font-bold tracking-wider px-1.5 py-0.5 rounded bg-indigo-100 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">PRO</span>
          </div>
          <p class="text-[10px] text-slate-400 dark:text-slate-500 font-medium tracking-tight">Sistem Kasir & Kost Modern</p>
        </div>
      </a>

      <!-- Desktop Nav Links -->
      <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-600 dark:text-slate-300">
        <a href="#features" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Fitur</a>
        <a href="#how-it-works" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Cara Kerja</a>
        <a href="#pricing" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Harga</a>
        <a href="#testimonials" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Testimoni</a>
        <a href="#faq" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">FAQ</a>
        <a href="#team-uas" class="text-indigo-600 dark:text-indigo-400 hover:underline flex items-center gap-1">
          <i data-lucide="graduation-cap" class="w-4 h-4"></i> Tim UAS
        </a>
      </nav>

      <!-- Action Buttons & Dark Mode -->
      <div class="flex items-center gap-3">
        <!-- Dark Mode Toggle Button -->
        <button class="theme-toggle-btn p-2.5 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300 transition-colors" title="Toggle Tema Gelap/Terang">
          <i data-lucide="moon" class="w-4 h-4 hidden dark:block"></i>
          <i data-lucide="sun" class="w-4 h-4 block dark:hidden"></i>
        </button>

        <!-- CTA to Dashboard Demo -->
        <a href="{{ route('dashboard') }}" class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm shadow-md shadow-indigo-500/20 hover:shadow-indigo-500/30 transition-all">
          <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
          <span>Buka Aplikasi Kasir</span>
        </a>

        <!-- Mobile Menu Toggle Button -->
        <button id="mobile-menu-btn" class="md:hidden p-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200">
          <i data-lucide="menu" class="w-5 h-5"></i>
        </button>
      </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-menu" class="hidden md:hidden border-t border-slate-200 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md px-6 py-5 space-y-4">
      <a href="#features" class="mobile-nav-link block text-sm font-semibold text-slate-700 dark:text-slate-300">Fitur Lengkap</a>
      <a href="#how-it-works" class="mobile-nav-link block text-sm font-semibold text-slate-700 dark:text-slate-300">Cara Kerja</a>
      <a href="#pricing" class="mobile-nav-link block text-sm font-semibold text-slate-700 dark:text-slate-300">Paket Harga</a>
      <a href="#testimonials" class="mobile-nav-link block text-sm font-semibold text-slate-700 dark:text-slate-300">Testimoni Pengelola</a>
      <a href="#faq" class="mobile-nav-link block text-sm font-semibold text-slate-700 dark:text-slate-300">Tanya Jawab (FAQ)</a>
      <a href="#team-uas" class="mobile-nav-link block text-sm font-semibold text-indigo-600">Info Tim Proyek UAS</a>
      <div class="pt-2">
        <a href="{{ route('dashboard') }}" class="w-full flex items-center justify-center gap-2 py-3 rounded-xl bg-indigo-600 text-white font-semibold text-sm">
          <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Buka Aplikasi Kasir Kost
        </a>
      </div>
    </div>
  </header>

  <main>
    <!-- 3. HERO SECTION -->
    <section class="relative pt-12 pb-20 overflow-hidden">
      <!-- Background Ambient Glows -->
      <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[400px] bg-gradient-to-tr from-indigo-500/20 to-pink-500/20 rounded-full blur-3xl pointer-events-none -z-10"></div>
      
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Top Pill Badge -->
        <div class="flex justify-center mb-6">
          <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-indigo-200 dark:border-indigo-800/60 bg-indigo-50/80 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-300 text-xs sm:text-sm font-semibold shadow-sm">
            <span class="flex h-2 w-2 rounded-full bg-indigo-600 animate-ping"></span>
            <span>Platform Manajemen & Kasir Kost #1 di Indonesia</span>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-indigo-400"></i>
          </div>
        </div>

        <!-- Main Headline & Subtitle -->
        <div class="text-center max-w-3xl mx-auto mb-10">
          <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-slate-900 dark:text-white leading-[1.15]">
            Kelola Bisnis Kost Lebih Rapi, <br class="hidden sm:block">
            <span class="gradient-text">Tagihan Lancar Tanpa Ribet Nagih</span>
          </h1>
          <p class="mt-6 text-base sm:text-lg text-slate-600 dark:text-slate-300 leading-relaxed">
            Software kasir dan manajemen kos-kosan terlengkap. Pantau status kamar real-time, buat tagihan bulanan + meteran listrik otomatis, cetak kuitansi QRIS, dan kirim pengingat WhatsApp tanpa simpan nomor.
          </p>

          <!-- Dual CTA Buttons -->
          <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('dashboard') }}" class="w-full sm:w-auto px-8 py-4 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-base shadow-xl shadow-indigo-600/25 hover:shadow-indigo-600/35 transition-all flex items-center justify-center gap-2 group">
              <i data-lucide="rocket" class="w-5 h-5 group-hover:-translate-y-0.5 transition-transform"></i>
              <span>Coba Demo Kasir (UAS)</span>
            </a>
            <a href="#features" class="w-full sm:w-auto px-8 py-4 rounded-2xl border border-slate-300 dark:border-slate-700 hover:bg-white dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 font-bold text-base transition-all flex items-center justify-center gap-2">
              <i data-lucide="compass" class="w-5 h-5 text-indigo-500"></i>
              <span>Jelajahi Fitur</span>
            </a>
          </div>

          <!-- Micro Trust Badges -->
          <div class="mt-6 flex flex-wrap items-center justify-center gap-6 text-xs text-slate-500 dark:text-slate-400">
            <div class="flex items-center gap-1.5">
              <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500"></i>
              <span>Gratis untuk s/d 5 kamar</span>
            </div>
            <div class="flex items-center gap-1.5">
              <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500"></i>
              <span>Tanpa install aplikasi</span>
            </div>
            <div class="flex items-center gap-1.5">
              <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500"></i>
              <span>Export PDF & Laporan Excel</span>
            </div>
          </div>
        </div>

        <!-- HERO SHOWCASE: INTERACTIVE TABBED DEMO (Mirrored from ResikGo Hero Mockup) -->
        <div class="mt-12 max-w-5xl mx-auto">
          <!-- Tab Buttons Switcher -->
          <div class="flex items-center justify-center p-1.5 bg-slate-200/80 dark:bg-slate-800/80 rounded-2xl max-w-xl mx-auto mb-6 backdrop-blur-sm">
            <button data-hero-tab="panel-rooms" class="flex-1 py-2 px-3 rounded-xl text-xs sm:text-sm font-semibold transition-all bg-white dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 shadow-sm flex items-center justify-center gap-1.5">
              <i data-lucide="bed" class="w-4 h-4"></i>
              <span>Status Kamar</span>
            </button>
            <button data-hero-tab="panel-billing" class="flex-1 py-2 px-3 rounded-xl text-xs sm:text-sm font-semibold transition-all text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white flex items-center justify-center gap-1.5">
              <i data-lucide="receipt" class="w-4 h-4"></i>
              <span>Kasir & Kwitansi</span>
            </button>
            <button data-hero-tab="panel-whatsapp" class="flex-1 py-2 px-3 rounded-xl text-xs sm:text-sm font-semibold transition-all text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white flex items-center justify-center gap-1.5">
              <i data-lucide="message-circle" class="w-4 h-4"></i>
              <span>Notifikasi WA</span>
            </button>
            <button data-hero-tab="panel-finance" class="flex-1 py-2 px-3 rounded-xl text-xs sm:text-sm font-semibold transition-all text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white flex items-center justify-center gap-1.5">
              <i data-lucide="trending-up" class="w-4 h-4"></i>
              <span>Laporan Finansial</span>
            </button>
          </div>

          <!-- Hero Display Card Frame -->
          <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-2xl p-4 sm:p-6 lg:p-8 relative overflow-hidden">
            <!-- Window Topbar Dots -->
            <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100 dark:border-slate-800">
              <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-rose-500"></span>
                <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                <span class="text-xs font-mono text-slate-400 ml-2">kostgo.app/dashboard</span>
              </div>
              <div class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400 font-medium">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                <span>Live System Connected</span>
              </div>
            </div>

            <!-- Panel 1: Status Kamar -->
            <div id="panel-rooms" data-hero-panel class="block">
              <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
                <div class="p-4 rounded-2xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800/50">
                  <div class="flex justify-between items-center mb-2">
                    <span class="text-xs font-bold text-emerald-800 dark:text-emerald-300">Kamar 101</span>
                    <span class="text-[10px] bg-emerald-500 text-white font-bold px-2 py-0.5 rounded-full">Lunas</span>
                  </div>
                  <p class="text-sm font-semibold text-slate-800 dark:text-slate-200 truncate">Dimas Pratama</p>
                  <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Rp 1.500.000 / bln</p>
                  <div class="mt-3 flex items-center justify-between text-[11px] text-emerald-700 dark:text-emerald-400 border-t border-emerald-200/60 dark:border-emerald-800/60 pt-2">
                    <span>Listrik: 34 kWh</span>
                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                  </div>
                </div>

                <div class="p-4 rounded-2xl bg-amber-50/70 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/50">
                  <div class="flex justify-between items-center mb-2">
                    <span class="text-xs font-bold text-amber-800 dark:text-amber-300">Kamar 102</span>
                    <span class="text-[10px] bg-amber-500 text-white font-bold px-2 py-0.5 rounded-full">H-2 Jatuh Tempo</span>
                  </div>
                  <p class="text-sm font-semibold text-slate-800 dark:text-slate-200 truncate">Rizky Ramadhan</p>
                  <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Rp 1.200.000 / bln</p>
                  <div class="mt-3 flex items-center justify-between text-[11px] text-amber-700 dark:text-amber-400 border-t border-amber-200/60 dark:border-amber-800/60 pt-2">
                    <span>Pengingat WA Terkirim</span>
                    <i data-lucide="message-square" class="w-3.5 h-3.5"></i>
                  </div>
                </div>

                <div class="p-4 rounded-2xl bg-blue-50/70 dark:bg-blue-950/30 border border-blue-200 dark:border-blue-800/50">
                  <div class="flex justify-between items-center mb-2">
                    <span class="text-xs font-bold text-blue-800 dark:text-blue-300">Kamar 103</span>
                    <span class="text-[10px] bg-blue-500 text-white font-bold px-2 py-0.5 rounded-full">Kosong</span>
                  </div>
                  <p class="text-sm font-semibold text-slate-500 italic">Siap Huni</p>
                  <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Rp 1.800.000 (VIP)</p>
                  <div class="mt-3 flex items-center justify-between text-[11px] text-blue-700 dark:text-blue-400 border-t border-blue-200/60 dark:border-blue-800/60 pt-2">
                    <span>AC + Water Heater</span>
                    <i data-lucide="key" class="w-3.5 h-3.5"></i>
                  </div>
                </div>

                <div class="p-4 rounded-2xl bg-rose-50/70 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-800/50">
                  <div class="flex justify-between items-center mb-2">
                    <span class="text-xs font-bold text-rose-800 dark:text-rose-300">Kamar 104</span>
                    <span class="text-[10px] bg-rose-500 text-white font-bold px-2 py-0.5 rounded-full">Menunggak</span>
                  </div>
                  <p class="text-sm font-semibold text-slate-800 dark:text-slate-200 truncate">Anisa Wijaya</p>
                  <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Rp 1.500.000 / bln</p>
                  <div class="mt-3 flex items-center justify-between text-[11px] text-rose-700 dark:text-rose-400 border-t border-rose-200/60 dark:border-rose-800/60 pt-2">
                    <span>Telat 4 Hari</span>
                    <i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i>
                  </div>
                </div>
              </div>
            </div>

            <!-- Panel 2: Kasir & Kwitansi -->
            <div id="panel-billing" data-hero-panel class="hidden">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
                <div class="space-y-3 p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700">
                  <div class="flex justify-between text-xs">
                    <span class="text-slate-500">Nomor Transaksi:</span>
                    <span class="font-mono font-bold text-slate-800 dark:text-slate-200">#TRX-2026-0901</span>
                  </div>
                  <div class="flex justify-between text-xs">
                    <span class="text-slate-500">Penyewa / Kamar:</span>
                    <span class="font-bold text-indigo-600 dark:text-indigo-400">Dimas Pratama (Kamar 101)</span>
                  </div>
                  <div class="flex justify-between text-xs">
                    <span class="text-slate-500">Sewa Bulanan:</span>
                    <span class="font-medium text-slate-800 dark:text-slate-200">Rp 1.500.000</span>
                  </div>
                  <div class="flex justify-between text-xs">
                    <span class="text-slate-500">Listrik (34 kWh x Rp 1.500):</span>
                    <span class="font-medium text-slate-800 dark:text-slate-200">Rp 51.000</span>
                  </div>
                  <div class="pt-2 border-t border-slate-200 dark:border-slate-700 flex justify-between items-center text-sm font-bold">
                    <span>Total Pembayaran:</span>
                    <span class="text-base text-emerald-600 dark:text-emerald-400">Rp 1.551.000</span>
                  </div>
                </div>

                <div class="p-4 rounded-2xl bg-indigo-50/50 dark:bg-indigo-950/30 border border-indigo-200 dark:border-indigo-800/50 flex flex-col items-center text-center justify-center">
                  <div class="w-12 h-12 rounded-2xl bg-indigo-600 text-white flex items-center justify-center mb-3">
                    <i data-lucide="qr-code" class="w-6 h-6"></i>
                  </div>
                  <h4 class="font-bold text-sm text-slate-900 dark:text-white">Dukungan QRIS & Transfer Bank</h4>
                  <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-xs">
                    Penghuni bisa scan QRIS langsung di meja kasir penjaga atau via tautan WhatsApp. Kwitansi otomatis tercetak atau tersimpan PDF.
                  </p>
                </div>
              </div>
            </div>

            <!-- Panel 3: Notifikasi WhatsApp -->
            <div id="panel-whatsapp" data-hero-panel class="hidden">
              <div class="max-w-md mx-auto p-4 rounded-2xl bg-emerald-50/70 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-left">
                <div class="flex items-center gap-2 mb-3 pb-2 border-b border-emerald-200 dark:border-emerald-800/60">
                  <div class="w-8 h-8 rounded-full bg-emerald-500 text-white flex items-center justify-center font-bold text-xs">
                    KG
                  </div>
                  <div>
                    <h5 class="text-xs font-bold text-slate-900 dark:text-white">KostGo Bot WhatsApp</h5>
                    <p class="text-[10px] text-emerald-600 dark:text-emerald-400 font-medium">Terverifikasi Otomatis</p>
                  </div>
                </div>
                <div class="p-3 bg-white dark:bg-slate-900 rounded-xl text-xs leading-relaxed text-slate-800 dark:text-slate-200 font-mono shadow-sm">
                  Halo Kak *Dimas Pratama*, tagihan sewa *Kamar 101* periode September 2026 sebesar *Rp 1.551.000* telah terbit.<br><br>
                  • Sewa: Rp 1.500.000<br>
                  • Listrik (34 kWh): Rp 51.000<br>
                  • Jatuh tempo: 15 September 2026<br><br>
                  Klik link untuk bayar via QRIS & download kuitansi: <span class="text-indigo-600 underline">https://kostgo.app/pay/k101</span>
                </div>
              </div>
            </div>

            <!-- Panel 4: Laporan Finansial -->
            <div id="panel-finance" data-hero-panel class="hidden">
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-center">
                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700">
                  <span class="text-xs text-slate-400">Total Pemasukan Bulan Ini</span>
                  <p class="text-xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-1">Rp 18.500.000</p>
                  <span class="text-[10px] text-emerald-700 bg-emerald-100 dark:bg-emerald-950 px-2 py-0.5 rounded-full font-semibold mt-2 inline-block">↑ 14% vs bulan lalu</span>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700">
                  <span class="text-xs text-slate-400">Tingkat Okupansi Kamar</span>
                  <p class="text-xl font-extrabold text-indigo-600 dark:text-indigo-400 mt-1">87.5%</p>
                  <span class="text-[10px] text-indigo-700 bg-indigo-100 dark:bg-indigo-950 px-2 py-0.5 rounded-full font-semibold mt-2 inline-block">14 dari 16 Kamar</span>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700">
                  <span class="text-xs text-slate-400">Biaya Operasional (WiFi/Air)</span>
                  <p class="text-xl font-extrabold text-slate-700 dark:text-slate-300 mt-1">Rp 2.100.000</p>
                  <span class="text-[10px] text-slate-500 bg-slate-200 dark:bg-slate-700 px-2 py-0.5 rounded-full font-semibold mt-2 inline-block">Terkontrol Baik</span>
                </div>
              </div>
            </div>

            <!-- Showcase Bottom Action Link -->
            <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
              <span class="text-slate-500">Tertarik mencoba langsung prototipe aplikasi kasir ini?</span>
              <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 text-indigo-600 dark:text-indigo-400 font-bold hover:underline">
                <span>Buka Versi Mini-Dashboard Interaktif</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 4. KEY METRICS COUNTER BAR (Mirrored from ResikGo's Rme) -->
    <section class="py-12 border-y border-slate-200 dark:border-slate-800/80 bg-white/50 dark:bg-slate-900/50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
          <div class="p-4">
            <div class="w-10 h-10 mx-auto mb-3 rounded-xl bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
              <i data-lucide="home" class="w-5 h-5"></i>
            </div>
            <h3 class="text-3xl font-extrabold text-slate-900 dark:text-white">1.500+</h3>
            <p class="text-xs sm:text-sm font-medium text-slate-500 dark:text-slate-400 mt-1">Kamar Aktif Dikelola</p>
          </div>

          <div class="p-4">
            <div class="w-10 h-10 mx-auto mb-3 rounded-xl bg-purple-50 dark:bg-purple-950 text-purple-600 dark:text-purple-400 flex items-center justify-center">
              <i data-lucide="credit-card" class="w-5 h-5"></i>
            </div>
            <h3 class="text-3xl font-extrabold text-slate-900 dark:text-white">Rp 4,8 M</h3>
            <p class="text-xs sm:text-sm font-medium text-slate-500 dark:text-slate-400 mt-1">Tagihan Diproses / Bulan</p>
          </div>

          <div class="p-4">
            <div class="w-10 h-10 mx-auto mb-3 rounded-xl bg-emerald-50 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
              <i data-lucide="shield-check" class="w-5 h-5"></i>
            </div>
            <h3 class="text-3xl font-extrabold text-slate-900 dark:text-white">99.2%</h3>
            <p class="text-xs sm:text-sm font-medium text-slate-500 dark:text-slate-400 mt-1">Pembayaran Tepat Waktu</p>
          </div>

          <div class="p-4">
            <div class="w-10 h-10 mx-auto mb-3 rounded-xl bg-amber-50 dark:bg-amber-950 text-amber-600 dark:text-amber-400 flex items-center justify-center">
              <i data-lucide="star" class="w-5 h-5 fill-amber-500 text-amber-500"></i>
            </div>
            <h3 class="text-3xl font-extrabold text-slate-900 dark:text-white">4.9 / 5</h3>
            <p class="text-xs sm:text-sm font-medium text-slate-500 dark:text-slate-400 mt-1">Rating Kepuasan Juragan</p>
          </div>
        </div>
      </div>
    </section>

    <!-- 5. CORE 9 FEATURES GRID (Mirrored from ResikGo's Pme) -->
    <section id="features" class="py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
          <span class="text-xs font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-950/60 px-3 py-1 rounded-full">Fitur Unggulan</span>
          <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white mt-3">
            Semua yang Dibutuhkan untuk Mengelola Kos Lebih Profesional
          </h2>
          <p class="text-slate-600 dark:text-slate-300 mt-3 text-sm sm:text-base">
            Dirancang khusus menjawab kerepotan pemilik kost: dari penagihan, hitung meteran, komplain fasilitas, hingga rekap keuangan bulanan.
          </p>
        </div>

        <!-- 9 Grid Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <!-- Card 1 -->
          <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all group">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500 to-cyan-500 text-white flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
              <i data-lucide="calculator" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">POS Kasir & Kuitansi Sewa</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              Catat uang masuk kilat, hitung deposit & sewa otomatis, cetak invoice atau kuitansi digital resmi ber-QR Code untuk penghuni.
            </p>
          </div>

          <!-- Card 2 -->
          <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all group">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-500 to-yellow-500 text-white flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
              <i data-lucide="zap" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Kalkulator Meteran Listrik & Air</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              Tinggal masukkan angka meteran baru, sistem langsung menghitung pemakaian kWh dan otomatis menambahkannya ke nota tagihan sewa.
            </p>
          </div>

          <!-- Card 3 -->
          <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all group">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-500 text-white flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
              <i data-lucide="message-circle" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Notifikasi WhatsApp Otomatis</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              Penghuni mendapat pengingat tagihan H-3, saat jatuh tempo, serta konfirmasi pembayaran lunas langsung ke nomor WhatsApp mereka.
            </p>
          </div>

          <!-- Card 4 -->
          <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all group">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-500 text-white flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
              <i data-lucide="layout-grid" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Manajemen Kamar & Okupansi</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              Pantau status kamar secara visual per lantai (Terisi, Kosong, Booking, Perbaikan). Ketahui kamar mana yang segera kosong.
            </p>
          </div>

          <!-- Card 5 -->
          <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all group">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-violet-500 to-purple-500 text-white flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
              <i data-lucide="pie-chart" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Laporan Keuangan & Laba Bersih</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              Dashboard omzet sewa, biaya perbaikan, biaya sampah & internet. Dilengkapi rekap laba bersih yang bisa diexport ke PDF dan Excel.
            </p>
          </div>

          <!-- Card 6 -->
          <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all group">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-rose-500 to-pink-500 text-white flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
              <i data-lucide="smartphone" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Portal Penghuni Mandiri (PWA)</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              Anak kos dapat membuka web dari HP untuk cek rincian tagihan, bayar via QRIS, dan mengunduh bukti sewa tanpa perlu telepon pemilik.
            </p>
          </div>

          <!-- Card 7 -->
          <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all group">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-orange-500 to-red-500 text-white flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
              <i data-lucide="wrench" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Tiket Komplain & Maintenance</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              Kelola laporan kerusakan fasilitas (AC kurang dingin, genteng bocor, wifi mati). Tugaskan staf teknisi dengan status pengerjaan transparan.
            </p>
          </div>

          <!-- Card 8 -->
          <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all group">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-teal-500 to-cyan-500 text-white flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
              <i data-lucide="file-text" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Arsip KTP & Kontrak Digital</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              Simpan foto KTP penghuni, nomor kontak darurat orang tua/wali, serta surat perjanjian tata tertib sewa kost secara aman di cloud.
            </p>
          </div>

          <!-- Card 9 -->
          <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all group">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-cyan-500 to-blue-600 text-white flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
              <i data-lucide="building" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Multi-Cabang & Hak Akses Staf</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              Punya beberapa properti kos? Kelola semua cabang dalam 1 akun dengan hak akses terpisah untuk pemilik utama, kasir, dan penjaga kos.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- 6. 4-STEP WORKFLOW SECTION (Mirrored from ResikGo's tj) -->
    <section id="how-it-works" class="py-20 bg-slate-100/70 dark:bg-slate-900/40 border-y border-slate-200 dark:border-slate-800">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
          <span class="text-xs font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-950/60 px-3 py-1 rounded-full">Cara Kerja</span>
          <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white mt-3">
            Mulai Digitalisasi Kost Hanya dalam 4 Langkah
          </h2>
          <p class="text-slate-600 dark:text-slate-300 mt-2 text-sm sm:text-base">
            Tanpa perlu instalasi software rumit, siap digunakan dalam 5 menit.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative">
          <!-- Step 1 -->
          <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm relative">
            <span class="text-4xl font-black text-indigo-100 dark:text-indigo-950 absolute top-4 right-4">01</span>
            <div class="w-10 h-10 rounded-2xl bg-indigo-600 text-white flex items-center justify-center mb-4 font-bold text-sm">
              <i data-lucide="home" class="w-5 h-5"></i>
            </div>
            <h4 class="font-bold text-base text-slate-900 dark:text-white mb-2">Daftarkan Kost</h4>
            <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
              Buat akun, masukkan nama kos, jumlah lantai, dan daftar tipe kamar serta tarif sewa bulanan Anda.
            </p>
          </div>

          <!-- Step 2 -->
          <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm relative">
            <span class="text-4xl font-black text-indigo-100 dark:text-indigo-950 absolute top-4 right-4">02</span>
            <div class="w-10 h-10 rounded-2xl bg-indigo-600 text-white flex items-center justify-center mb-4 font-bold text-sm">
              <i data-lucide="user-plus" class="w-5 h-5"></i>
            </div>
            <h4 class="font-bold text-base text-slate-900 dark:text-white mb-2">Isi Data Penghuni</h4>
            <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
              Masukkan nama penghuni, nomor WhatsApp aktif, dan tanggal jatuh tempo sewa tiap kamar.
            </p>
          </div>

          <!-- Step 3 -->
          <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm relative">
            <span class="text-4xl font-black text-indigo-100 dark:text-indigo-950 absolute top-4 right-4">03</span>
            <div class="w-10 h-10 rounded-2xl bg-indigo-600 text-white flex items-center justify-center mb-4 font-bold text-sm">
              <i data-lucide="send" class="w-5 h-5"></i>
            </div>
            <h4 class="font-bold text-base text-slate-900 dark:text-white mb-2">Tagihan & WA Otomatis</h4>
            <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
              Sistem mengirim rincian tagihan sewa + meteran listrik dan link QRIS langsung ke WhatsApp penghuni.
            </p>
          </div>

          <!-- Step 4 -->
          <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm relative">
            <span class="text-4xl font-black text-indigo-100 dark:text-indigo-950 absolute top-4 right-4">04</span>
            <div class="w-10 h-10 rounded-2xl bg-indigo-600 text-white flex items-center justify-center mb-4 font-bold text-sm">
              <i data-lucide="trending-up" class="w-5 h-5"></i>
            </div>
            <h4 class="font-bold text-base text-slate-900 dark:text-white mb-2">Pantau Cuan & Santai</h4>
            <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
              Terima notifikasi konfirmasi bayar, cetak kuitansi, dan pantau grafik keuntungan bersih tanpa repot buku kas.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- 7. PRICING PLANS SECTION (Mirrored from ResikGo's Fme) -->
    <section id="pricing" class="py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
          <span class="text-xs font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-950/60 px-3 py-1 rounded-full">Paket Langganan</span>
          <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white mt-3">
            Pilihan Paket Terjangkau untuk Semua Skala Kost
          </h2>
          <p class="text-slate-600 dark:text-slate-300 mt-2 text-sm sm:text-base">
            Mulai dari paket gratis selamanya untuk pemilik kos pemula hingga skala coliving ratusan kamar.
          </p>

          <!-- Monthly / Annual Toggle -->
          <div class="mt-8 flex items-center justify-center gap-3">
            <span class="text-sm font-semibold text-slate-700 dark:text-slate-300">Bulanan</span>
            <button id="billing-toggle" class="relative w-14 h-8 rounded-full bg-slate-300 dark:bg-slate-700 transition-colors p-1 cursor-pointer" title="Ubah Periode Tagihan">
              <div id="billing-toggle-circle" class="w-6 h-6 rounded-full bg-white shadow-md transform transition-transform"></div>
            </button>
            <span class="text-sm font-semibold text-slate-700 dark:text-slate-300 flex items-center gap-1.5">
              Tahunan
              <span class="text-[10px] font-extrabold bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300 px-2 py-0.5 rounded-full uppercase">Hemat 20%</span>
            </span>
          </div>
        </div>

        <!-- Pricing Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
          <!-- Plan 1: Free -->
          <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-4">
                <span class="font-bold text-slate-900 dark:text-white text-lg">Free</span>
                <span class="text-xs px-2.5 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 font-semibold">Pemula</span>
              </div>
              <p class="text-xs text-slate-500 dark:text-slate-400 mb-6">Cocok untuk pemilik kontrakan atau kos kecil.</p>
              
              <div class="mb-6">
                <span class="text-3xl font-extrabold text-slate-900 dark:text-white" data-price-monthly="Rp 0" data-price-annual="Rp 0">Rp 0</span>
                <span class="text-xs text-slate-400 block price-period">selamanya</span>
              </div>

              <ul class="space-y-3 text-xs text-slate-600 dark:text-slate-300 mb-6">
                <li class="flex items-center gap-2">
                  <i data-lucide="check" class="w-4 h-4 text-emerald-500"></i>
                  <span>Maksimal <strong>5 Kamar</strong></span>
                </li>
                <li class="flex items-center gap-2">
                  <i data-lucide="check" class="w-4 h-4 text-emerald-500"></i>
                  <span>1 Akun Pengelola</span>
                </li>
                <li class="flex items-center gap-2">
                  <i data-lucide="check" class="w-4 h-4 text-emerald-500"></i>
                  <span>POS Kasir Pembayaran Dasar</span>
                </li>
                <li class="flex items-center gap-2">
                  <i data-lucide="check" class="w-4 h-4 text-emerald-500"></i>
                  <span>Cetak Kuitansi Standar</span>
                </li>
                <li class="flex items-center gap-2">
                  <i data-lucide="check" class="w-4 h-4 text-emerald-500"></i>
                  <span>Laporan Pembukuan Bulanan</span>
                </li>
              </ul>
            </div>

            <a href="{{ route('dashboard') }}" class="w-full py-3 rounded-xl border border-slate-300 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-800 dark:text-white font-bold text-xs text-center transition-colors">
              Mulai Gratis
            </a>
          </div>

          <!-- Plan 2: Starter -->
          <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-4">
                <span class="font-bold text-slate-900 dark:text-white text-lg">Starter</span>
                <span class="text-xs px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-300 font-semibold">Tumbuh</span>
              </div>
              <p class="text-xs text-slate-500 dark:text-slate-400 mb-6">Untuk kost berkembang dengan penjaga kost.</p>
              
              <div class="mb-6">
                <span class="text-3xl font-extrabold text-slate-900 dark:text-white" data-price-monthly="Rp 49.000" data-price-annual="Rp 39.000">Rp 49.000</span>
                <span class="text-xs text-slate-400 block price-period">/ bulan</span>
              </div>

              <ul class="space-y-3 text-xs text-slate-600 dark:text-slate-300 mb-6">
                <li class="flex items-center gap-2">
                  <i data-lucide="check" class="w-4 h-4 text-emerald-500"></i>
                  <span>Hingga <strong>20 Kamar</strong></span>
                </li>
                <li class="flex items-center gap-2">
                  <i data-lucide="check" class="w-4 h-4 text-emerald-500"></i>
                  <span>3 Akun (Owner & Penjaga)</span>
                </li>
                <li class="flex items-center gap-2">
                  <i data-lucide="check" class="w-4 h-4 text-emerald-500"></i>
                  <span>Kalkulator Meteran Listrik/Air</span>
                </li>
                <li class="flex items-center gap-2">
                  <i data-lucide="check" class="w-4 h-4 text-emerald-500"></i>
                  <span>Invoice PDF & Kuitansi QRIS</span>
                </li>
                <li class="flex items-center gap-2">
                  <i data-lucide="check" class="w-4 h-4 text-emerald-500"></i>
                  <span>Pengingat WhatsApp Standar</span>
                </li>
              </ul>
            </div>

            <a href="{{ route('dashboard') }}" class="w-full py-3 rounded-xl bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 text-white font-bold text-xs text-center transition-colors">
              Coba 14 Hari Gratis
            </a>
          </div>

          <!-- Plan 3: Pro (Highlighted) -->
          <div class="bg-gradient-to-b from-indigo-50/50 to-white dark:from-indigo-950/20 dark:to-slate-900 rounded-3xl p-6 border-2 border-indigo-600 shadow-xl relative flex flex-col justify-between">
            <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-indigo-600 text-white text-[11px] font-extrabold uppercase tracking-wider px-3 py-0.5 rounded-full shadow-md">
              🔥 Paling Populer
            </span>

            <div>
              <div class="flex items-center justify-between mb-4">
                <span class="font-bold text-slate-900 dark:text-white text-lg">Juragan Pro</span>
                <span class="text-xs px-2.5 py-0.5 rounded-full bg-indigo-100 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300 font-semibold">Rekomendasi</span>
              </div>
              <p class="text-xs text-slate-500 dark:text-slate-400 mb-6">Otomasi penuh tanpa ribet manual.</p>
              
              <div class="mb-6">
                <span class="text-3xl font-extrabold text-indigo-600 dark:text-indigo-400" data-price-monthly="Rp 129.000" data-price-annual="Rp 99.000">Rp 129.000</span>
                <span class="text-xs text-slate-400 block price-period">/ bulan</span>
              </div>

              <ul class="space-y-3 text-xs text-slate-600 dark:text-slate-300 mb-6">
                <li class="flex items-center gap-2">
                  <i data-lucide="check" class="w-4 h-4 text-indigo-600"></i>
                  <span><strong>Kamar Tak Terbatas</strong></span>
                </li>
                <li class="flex items-center gap-2">
                  <i data-lucide="check" class="w-4 h-4 text-indigo-600"></i>
                  <span>Multi-Cabang (s/d 3 Kos)</span>
                </li>
                <li class="flex items-center gap-2">
                  <i data-lucide="check" class="w-4 h-4 text-indigo-600"></i>
                  <span>WhatsApp Gateway Otomatis</span>
                </li>
                <li class="flex items-center gap-2">
                  <i data-lucide="check" class="w-4 h-4 text-indigo-600"></i>
                  <span>Portal Penghuni Mandiri (PWA)</span>
                </li>
                <li class="flex items-center gap-2">
                  <i data-lucide="check" class="w-4 h-4 text-indigo-600"></i>
                  <span>Manajemen Tiket Komplain</span>
                </li>
                <li class="flex items-center gap-2">
                  <i data-lucide="check" class="w-4 h-4 text-indigo-600"></i>
                  <span>Export Laporan Excel & PDF</span>
                </li>
              </ul>
            </div>

            <a href="{{ route('dashboard') }}" class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs text-center transition-colors shadow-md shadow-indigo-600/25">
              Mulai Langganan Pro
            </a>
          </div>

          <!-- Plan 4: Enterprise -->
          <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-4">
                <span class="font-bold text-slate-900 dark:text-white text-lg">Enterprise</span>
                <span class="text-xs px-2.5 py-0.5 rounded-full bg-purple-100 text-purple-700 dark:bg-purple-950 dark:text-purple-300 font-semibold">Coliving</span>
              </div>
              <p class="text-xs text-slate-500 dark:text-slate-400 mb-6">Jaringan coliving & apartemen skala besar.</p>
              
              <div class="mb-6">
                <span class="text-3xl font-extrabold text-slate-900 dark:text-white">Custom</span>
                <span class="text-xs text-slate-400 block">sesuai kebutuhan</span>
              </div>

              <ul class="space-y-3 text-xs text-slate-600 dark:text-slate-300 mb-6">
                <li class="flex items-center gap-2">
                  <i data-lucide="check" class="w-4 h-4 text-emerald-500"></i>
                  <span>Kamar & Cabang Tak Terbatas</span>
                </li>
                <li class="flex items-center gap-2">
                  <i data-lucide="check" class="w-4 h-4 text-emerald-500"></i>
                  <span>Integrasi Smart Door Lock IoT</span>
                </li>
                <li class="flex items-center gap-2">
                  <i data-lucide="check" class="w-4 h-4 text-emerald-500"></i>
                  <span>Integrasi Rekening Bank Korporat</span>
                </li>
                <li class="flex items-center gap-2">
                  <i data-lucide="check" class="w-4 h-4 text-emerald-500"></i>
                  <span>Dedicated Account Manager</span>
                </li>
                <li class="flex items-center gap-2">
                  <i data-lucide="check" class="w-4 h-4 text-emerald-500"></i>
                  <span>SLA Garansi Uptime 99.9%</span>
                </li>
              </ul>
            </div>

            <a href="#team-uas" class="w-full py-3 rounded-xl border border-slate-300 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-800 dark:text-white font-bold text-xs text-center transition-colors">
              Hubungi Tim
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- 8. TESTIMONIALS SECTION (Mirrored from ResikGo's Ime) -->
    <section id="testimonials" class="py-20 bg-slate-100/60 dark:bg-slate-900/40 border-y border-slate-200 dark:border-slate-800">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
          <span class="text-xs font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-950/60 px-3 py-1 rounded-full">Testimoni Pengguna</span>
          <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white mt-3">
            Dipercaya oleh Lebih dari 1.500 Pemilik Kost
          </h2>
          <p class="text-slate-600 dark:text-slate-300 mt-2 text-sm">
            Lihat bagaimana KostGo membantu menghemat waktu dan mencegah uang sewa macet.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <!-- Testimonial 1 -->
          <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm flex flex-col justify-between">
            <div>
              <div class="flex items-center gap-1 text-amber-400 mb-4">
                <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
              </div>
              <p class="text-xs sm:text-sm text-slate-700 dark:text-slate-300 leading-relaxed italic mb-6">
                "Dulu tiap akhir bulan saya pusing nagih sewa satu-satu lewat chat WA. Sejak pakai KostGo, anak kos dapat notifikasi otomatis lengkap dengan rincian pemakaian listrik mereka. Nggak ada lagi drama lupa bayar!"
              </p>
            </div>
            <div class="flex items-center gap-3 pt-4 border-t border-slate-100 dark:border-slate-700">
              <div class="w-10 h-10 rounded-full bg-indigo-600 text-white font-bold text-xs flex items-center justify-center">
                BW
              </div>
              <div>
                <h4 class="text-xs font-bold text-slate-900 dark:text-white">Bambang Wicaksono</h4>
                <p class="text-[11px] text-slate-500">Kost D'Graha Melati (24 Kamar), Yogyakarta</p>
              </div>
            </div>
          </div>

          <!-- Testimonial 2 -->
          <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm flex flex-col justify-between">
            <div>
              <div class="flex items-center gap-1 text-amber-400 mb-4">
                <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
              </div>
              <p class="text-xs sm:text-sm text-slate-700 dark:text-slate-300 leading-relaxed italic mb-6">
                "Fitur kasir dan kuitansi QRIS-nya luar biasa membantu. Penjaga kost saya sekarang tinggal catat transaksi lewat HP, uang langsung masuk rekening dan laporannya otomatis rapi saat saya cek dari kantor."
              </p>
            </div>
            <div class="flex items-center gap-3 pt-4 border-t border-slate-100 dark:border-slate-700">
              <div class="w-10 h-10 rounded-full bg-purple-600 text-white font-bold text-xs flex items-center justify-center">
                RN
              </div>
              <div>
                <h4 class="text-xs font-bold text-slate-900 dark:text-white">Ratna Nirmala</h4>
                <p class="text-[11px] text-slate-500">Kost Putri Tebet Residence, Jakarta Selatan</p>
              </div>
            </div>
          </div>

          <!-- Testimonial 3 -->
          <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm flex flex-col justify-between">
            <div>
              <div class="flex items-center gap-1 text-amber-400 mb-4">
                <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
              </div>
              <p class="text-xs sm:text-sm text-slate-700 dark:text-slate-300 leading-relaxed italic mb-6">
                "Pengelola kos wajib coba. Yang paling saya suka adalah sistem tiket komplain fasilitas. Kalau ada AC bocor atau lampu mati, tercatat jelas dan teknisi langsung tertugaskan tanpa chat yang tertimbun."
              </p>
            </div>
            <div class="flex items-center gap-3 pt-4 border-t border-slate-100 dark:border-slate-700">
              <div class="w-10 h-10 rounded-full bg-emerald-600 text-white font-bold text-xs flex items-center justify-center">
                HA
              </div>
              <div>
                <h4 class="text-xs font-bold text-slate-900 dark:text-white">Hendra Ardiansyah</h4>
                <p class="text-[11px] text-slate-500">Coliving Griya Asri (40 Kamar), Bandung</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 9. FAQ ACCORDION SECTION (Mirrored from ResikGo's FAQ) -->
    <section id="faq" class="py-24">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
          <span class="text-xs font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-950/60 px-3 py-1 rounded-full">Tanya Jawab</span>
          <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white mt-3">
            Pertanyaan yang Sering Diajukan
          </h2>
          <p class="text-slate-600 dark:text-slate-300 mt-2 text-sm">
            Semua hal yang perlu Anda ketahui mengenai aplikasi KostGo.
          </p>
        </div>

        <div class="space-y-4">
          <!-- FAQ 1 -->
          <div class="faq-item bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 transition-all">
            <button class="faq-trigger w-full flex items-center justify-between text-left font-bold text-slate-900 dark:text-white text-sm sm:text-base gap-4">
              <span>Apakah KostGo bisa digunakan untuk kos bulanan maupun sewa tahunan?</span>
              <i data-lucide="chevron-down" class="faq-icon w-5 h-5 text-slate-400 transition-transform duration-200 shrink-0"></i>
            </button>
            <div class="faq-answer hidden mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              Ya, sangat fleksibel! Anda dapat mengatur skema penagihan sewa bulanan, 3 bulanan, 6 bulanan, hingga sewa tahunan sesuai dengan kebijakan masing-masing kos atau kontrakan Anda.
            </div>
          </div>

          <!-- FAQ 2 -->
          <div class="faq-item bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 transition-all">
            <button class="faq-trigger w-full flex items-center justify-between text-left font-bold text-slate-900 dark:text-white text-sm sm:text-base gap-4">
              <span>Bagaimana cara kerja perhitungan meteran listrik per kamar?</span>
              <i data-lucide="chevron-down" class="faq-icon w-5 h-5 text-slate-400 transition-transform duration-200 shrink-0"></i>
            </button>
            <div class="faq-answer hidden mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              Setiap kamar memiliki catatan angka meteran awal dan angka meteran saat ini. Pengelola hanya perlu menginput angka meteran baru di akhir bulan, sistem otomatis menghitung selisih kWh, mengalikan dengan tarif per kWh (misalnya Rp 1.500/kWh), dan menambahkannya secara otomatis ke invoice tagihan.
            </div>
          </div>

          <!-- FAQ 3 -->
          <div class="faq-item bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 transition-all">
            <button class="faq-trigger w-full flex items-center justify-between text-left font-bold text-slate-900 dark:text-white text-sm sm:text-base gap-4">
              <span>Apakah harus menginstal aplikasi dari Play Store atau App Store?</span>
              <i data-lucide="chevron-down" class="faq-icon w-5 h-5 text-slate-400 transition-transform duration-200 shrink-0"></i>
            </button>
            <div class="faq-answer hidden mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              Tidak perlu! KostGo berbasis Progressive Web App (PWA). Anda dan penghuni dapat membukanya langsung melalui browser di HP Android, iPhone, tablet, maupun laptop. Anda juga dapat memilih opsi 'Add to Home Screen' untuk membukanya seperti aplikasi bawaan.
            </div>
          </div>

          <!-- FAQ 4 -->
          <div class="faq-item bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 transition-all">
            <button class="faq-trigger w-full flex items-center justify-between text-left font-bold text-slate-900 dark:text-white text-sm sm:text-base gap-4">
              <span>Apakah ada trial gratis untuk paket berbayar?</span>
              <i data-lucide="chevron-down" class="faq-icon w-5 h-5 text-slate-400 transition-transform duration-200 shrink-0"></i>
            </button>
            <div class="faq-answer hidden mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              Ya, paket Starter dan Pro memiliki fasilitas coba gratis selama 14 hari tanpa perlu memasukkan kartu kredit. Selain itu, paket Free tersedia gratis selamanya untuk pemilik kos dengan kapasitas hingga 5 kamar.
            </div>
          </div>

          <!-- FAQ 5 -->
          <div class="faq-item bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 transition-all">
            <button class="faq-trigger w-full flex items-center justify-between text-left font-bold text-slate-900 dark:text-white text-sm sm:text-base gap-4">
              <span>Apakah data KTP dan riwayat pembayaran penghuni aman?</span>
              <i data-lucide="chevron-down" class="faq-icon w-5 h-5 text-slate-400 transition-transform duration-200 shrink-0"></i>
            </button>
            <div class="faq-answer hidden mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              Keamanan dan privasi data adalah prioritas utama kami. Seluruh data transaksi, data penghuni, dan dokumen dienkripsi dengan standar keamanan industri dan dihosting di server cloud bereputasi tinggi di Indonesia.
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 10. STUDENT GROUP UAS SECTION (Identitas Tim Tugas Kampus) -->
    <section id="team-uas" class="py-20 bg-gradient-to-b from-indigo-50/60 to-white dark:from-slate-900/60 dark:to-slate-950 border-t border-slate-200 dark:border-slate-800">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-100 dark:bg-indigo-950 text-indigo-700 dark:text-indigo-300 text-xs font-bold mb-3">
            <i data-lucide="graduation-cap" class="w-4 h-4"></i>
            <span>Informasi Tugas Akhir Semester (UAS)</span>
          </div>
          <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">
            Pengembangan Sistem Informasi Manajemen & Kasir Kost
          </h2>
          <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-2">
            Disusun sebagai pemenuhan Tugas Ujian Akhir Semester (UAS) Proyek Aplikasi Web Berbasis Benchmark Layanan SaaS (Studi Kasus Referensi: ResikGo).
          </p>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 sm:p-8 border border-slate-200 dark:border-slate-800 shadow-xl">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-6 border-b border-slate-100 dark:border-slate-800">
            <div>
              <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Mata Kuliah</span>
              <h4 class="text-base font-bold text-slate-800 dark:text-slate-200 mt-0.5">Pemrograman Web / Rekayasa Perangkat Lunak</h4>
            </div>
            <div>
              <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Dosen Pengampu</span>
              <h4 class="text-base font-bold text-slate-800 dark:text-slate-200 mt-0.5">Dosen Pengampu Mata Kuliah</h4>
            </div>
          </div>

          <!-- Team Table -->
          <div class="mt-6">
            <h4 class="text-sm font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
              <i data-lucide="users" class="w-4 h-4 text-indigo-600"></i>
              <span>Daftar Anggota Kelompok</span>
            </h4>
            <div class="overflow-x-auto">
              <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-400 uppercase font-semibold">
                  <tr>
                    <th class="py-3 px-4 rounded-l-xl">No</th>
                    <th class="py-3 px-4">Nama Mahasiswa</th>
                    <th class="py-3 px-4">Nomor Induk Mahasiswa (NIM)</th>
                    <th class="py-3 px-4 rounded-r-xl">Peran / Jobdesk</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-slate-700 dark:text-slate-300">
                  <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30">
                    <td class="py-3 px-4 font-bold text-indigo-600">01</td>
                    <td class="py-3 px-4 font-semibold">[Nama Mahasiswa 1 - Ketua]</td>
                    <td class="py-3 px-4 font-mono">[NIM Mahasiswa 1]</td>
                    <td class="py-3 px-4">Project Manager & Arsitektur Sistem</td>
                  </tr>
                  <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30">
                    <td class="py-3 px-4 font-bold text-indigo-600">02</td>
                    <td class="py-3 px-4 font-semibold">[Nama Mahasiswa 2]</td>
                    <td class="py-3 px-4 font-mono">[NIM Mahasiswa 2]</td>
                    <td class="py-3 px-4">Frontend Developer & UI/UX Design</td>
                  </tr>
                  <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30">
                    <td class="py-3 px-4 font-bold text-indigo-600">03</td>
                    <td class="py-3 px-4 font-semibold">[Nama Mahasiswa 3]</td>
                    <td class="py-3 px-4 font-mono">[NIM Mahasiswa 3]</td>
                    <td class="py-3 px-4">Kasir Logic & Notifikasi WhatsApp</td>
                  </tr>
                  <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30">
                    <td class="py-3 px-4 font-bold text-indigo-600">04</td>
                    <td class="py-3 px-4 font-semibold">[Nama Mahasiswa 4]</td>
                    <td class="py-3 px-4 font-mono">[NIM Mahasiswa 4]</td>
                    <td class="py-3 px-4">Dokumentasi & Testing Presentasi</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <p class="text-[11px] text-slate-400 mt-3 italic">
              * Catatan: Anda dapat mengubah nama dan NIM anggota di berkas index.html dan README.md sesuai tim kelompok Anda.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- 11. FINAL CTA BANNER -->
    <section class="py-20 relative overflow-hidden">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-3xl p-8 sm:p-12 text-center text-white relative shadow-2xl overflow-hidden">
          <div class="relative z-10 max-w-2xl mx-auto">
            <h2 class="text-3xl sm:text-4xl font-black mb-4">
              Siap Mengubah Manajemen Kost Anda Jadi Lebih Modern?
            </h2>
            <p class="text-sm sm:text-base text-indigo-100 mb-8">
              Coba langsung prototipe aplikasi kasir sekarang juga. Gratis, tanpa instalasi, dan sangat interaktif untuk demonstrasi tugas.
            </p>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl bg-white text-indigo-900 hover:bg-indigo-50 font-extrabold text-base shadow-lg transition-transform hover:scale-105">
              <i data-lucide="play" class="w-5 h-5 fill-indigo-900 text-indigo-900"></i>
              <span>Mulai Buka Demo Kasir Sekarang</span>
            </a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- 12. FOOTER (Mirrored from ResikGo Footer Layout) -->
  <footer class="bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 text-xs pt-16 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
        <!-- Col 1: About & Logo -->
        <div class="space-y-4">
          <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-bold">
              <i data-lucide="home" class="w-5 h-5"></i>
            </div>
            <span class="text-xl font-extrabold text-slate-900 dark:text-white">Kost<span class="text-indigo-600 dark:text-indigo-400">Go</span></span>
          </div>
          <p class="leading-relaxed">
            Ekosistem SaaS manajemen & kasir kost terlengkap di Indonesia untuk membantu juragan kost meningkatkan okupansi dan penagihan lancar.
          </p>
          <div class="flex items-center gap-3 text-slate-400">
            <span class="hover:text-indigo-600 cursor-pointer"><i data-lucide="instagram" class="w-4 h-4"></i></span>
            <span class="hover:text-indigo-600 cursor-pointer"><i data-lucide="facebook" class="w-4 h-4"></i></span>
            <span class="hover:text-indigo-600 cursor-pointer"><i data-lucide="linkedin" class="w-4 h-4"></i></span>
          </div>
        </div>

        <!-- Col 2: Fitur & Produk -->
        <div>
          <h4 class="font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-4">Fitur Produk</h4>
          <ul class="space-y-2.5">
            <li><a href="#features" class="hover:text-indigo-600 transition-colors">POS Kasir & Kuitansi</a></li>
            <li><a href="#features" class="hover:text-indigo-600 transition-colors">Kalkulator Listrik per Kamar</a></li>
            <li><a href="#features" class="hover:text-indigo-600 transition-colors">Notifikasi WhatsApp Otomatis</a></li>
            <li><a href="#features" class="hover:text-indigo-600 transition-colors">Manajemen Kamar Real-time</a></li>
            <li><a href="#features" class="hover:text-indigo-600 transition-colors">Laporan Laba Rugi & Okupansi</a></li>
          </ul>
        </div>

        <!-- Col 3: Navigasi Proyek -->
        <div>
          <h4 class="font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-4">Navigasi Proyek</h4>
          <ul class="space-y-2.5">
            <li><a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition-colors">Demo Aplikasi Kasir (UAS)</a></li>
            <li><a href="#how-it-works" class="hover:text-indigo-600 transition-colors">Alur Kerja Sistem</a></li>
            <li><a href="#pricing" class="hover:text-indigo-600 transition-colors">Tabel Paket Harga</a></li>
            <li><a href="#team-uas" class="hover:text-indigo-600 transition-colors">Profil Tim Mahasiswa</a></li>
            <li><a href="#faq" class="hover:text-indigo-600 transition-colors">Tanya Jawab (FAQ)</a></li>
          </ul>
        </div>

        <!-- Col 4: Kontak & Sekretariat -->
        <div class="space-y-2.5">
          <h4 class="font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-4">Kontak & Tim UAS</h4>
          <div class="flex items-start gap-2">
            <i data-lucide="map-pin" class="w-4 h-4 text-indigo-600 shrink-0 mt-0.5"></i>
            <span>Gedung Fakultas Ilmu Komputer / Teknik Informatika, Kampus Universitas</span>
          </div>
          <div class="flex items-center gap-2">
            <i data-lucide="phone" class="w-4 h-4 text-indigo-600 shrink-0"></i>
            <span>0812-3456-7890 (WhatsApp Demo)</span>
          </div>
          <div class="flex items-center gap-2">
            <i data-lucide="mail" class="w-4 h-4 text-indigo-600 shrink-0"></i>
            <span>kontak@kostgo.app</span>
          </div>
        </div>
      </div>

      <!-- Copyright -->
      <div class="pt-8 border-t border-slate-200 dark:border-slate-800 text-center flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] text-slate-400">
        <p>&copy; 2026 KostGo. Dibuat untuk pemenuhan Tugas UAS Kelompok Mahasiswa.</p>
        <p>Inspirasi & Benchmark Arsitektur: ResikGo (Aplikasi Kasir Laundry Terlengkap)</p>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
