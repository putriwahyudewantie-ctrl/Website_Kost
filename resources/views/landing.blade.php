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
          </div>
          <p class="text-[10px] text-slate-400 dark:text-slate-500 font-medium tracking-tight">Sistem Kasir & Kost Modern</p>
        </div>
      </a>

      <!-- Desktop Nav Links -->
      <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-600 dark:text-slate-300">
        <a href="#home" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Home</a>
        <a href="#how-it-works" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Cara Kerja</a>
        <a href="#testimonials" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Testimoni</a>
        <a href="#faq" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">FAQ</a>
      </nav>

      <!-- Action Buttons & Dark Mode -->
      <div class="flex items-center gap-3">
        <!-- Dark Mode Toggle Button -->
        <button class="theme-toggle-btn p-2.5 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300 transition-colors" title="Toggle Tema Gelap/Terang">
          <i data-lucide="moon" class="w-4 h-4 hidden dark:block"></i>
          <i data-lucide="sun" class="w-4 h-4 block dark:hidden"></i>
        </button>

        <!-- CTA to Dashboard Demo -->
        <button
            type="button"
            onclick="openLoginModal()"
            class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm shadow-md shadow-indigo-500/20 hover:shadow-indigo-500/30 transition-all">
            <i data-lucide="log-in" class="w-4 h-4"></i>
            <span>Daftar/Login</span>
        </button>

        <!-- Mobile Menu Toggle Button -->
        <button id="mobile-menu-btn" class="md:hidden p-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200">
          <i data-lucide="menu" class="w-5 h-5"></i>
        </button>
      </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-menu" class="hidden md:hidden border-t border-slate-200 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md px-6 py-5 space-y-4">
      <a href="#home" class="mobile-nav-link block text-sm font-semibold text-slate-700 dark:text-slate-300">Home</a>
      <a href="#how-it-works" class="mobile-nav-link block text-sm font-semibold text-slate-700 dark:text-slate-300">Cara Kerja</a>
      <a href="#testimonials" class="mobile-nav-link block text-sm font-semibold text-slate-700 dark:text-slate-300">Testimoni Pengelola</a>
      <a href="#faq" class="mobile-nav-link block text-sm font-semibold text-slate-700 dark:text-slate-300">Tanya Jawab (FAQ)</a>
      <div class="pt-2">
      <button
          type="button"
          onclick="openLoginModal()"
          class="w-full flex items-center justify-center gap-2 py-3 rounded-xl bg-indigo-600 text-white font-semibold text-sm">
          <i data-lucide="log-in" class="w-4 h-4"></i>
          Daftar/Login
      </button>
      </div>
    </div>
  </header>

  <main>
    <!-- 3. HERO SECTION -->
    <section id="home" class="relative pt-12 pb-20 overflow-hidden">
      <!-- Background Ambient Glows -->
      <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[400px] bg-gradient-to-tr from-indigo-500/20 to-pink-500/20 rounded-full blur-3xl pointer-events-none -z-10"></div>
      
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Main Headline & Subtitle -->
        <div class="text-center max-w-3xl mx-auto mb-10">
          <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-slate-900 dark:text-white leading-[1.15]">
            Kelola Bisnis Kost Lebih Rapi, <br class="hidden sm:block">
            <span class="gradient-text">Tagihan Lancar Tanpa Ribet Nagih</span>
          </h1>
          <p class="mt-6 text-base sm:text-lg text-slate-600 dark:text-slate-300 leading-relaxed">
            Software kasir dan manajemen kos-kosan terlengkap. Pantau status kamar real-time, buat tagihan bulanan + meteran listrik otomatis, cetak kuitansi QRIS, dan kirim pengingat WhatsApp tanpa simpan nomor.
          </p>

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
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Arsip Pembayaran</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              Catat uang masuk kilat, hitung deposit & sewa otomatis, cetak invoice atau kuitansi digital resmi ber-QR Code untuk penghuni.
            </p>
          </div>

          <!-- Card 2 -->
          <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all group">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-500 to-yellow-500 text-white flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
              <i data-lucide="zap" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Pengingat Pembayaran</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              Mendapatkan pengingat sebelum jatuh tempo pembayaran sewa, sehingga penghuni tidak lupa membayar tagihan tepat waktu.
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
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Manajemen Kamar</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              Pantau status kamar secara visual per lantai (Terisi, Kosong, Booking, Perbaikan). Ketahui kamar mana yang segera kosong.
            </p>
          </div>

          <!-- Card 5 -->
          <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all group">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-violet-500 to-purple-500 text-white flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
              <i data-lucide="pie-chart" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Laporan Keuangan</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              Dashboard omzet sewa, biaya perbaikan, biaya sampah & internet. Dilengkapi rekap laba bersih yang bisa diexport ke PDF dan Excel.
            </p>
          </div>

          <!-- Card 6 -->
          <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all group">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-rose-500 to-pink-500 text-white flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
              <i data-lucide="smartphone" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Portal Penghuni</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              Anak kos dapat membuka web dari HP untuk cek rincian tagihan, bayar via QRIS, dan mengunduh bukti sewa tanpa perlu telepon pemilik.
            </p>
          </div>

          <!-- Card 7 -->
          <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all group">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-orange-500 to-red-500 text-white flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
              <i data-lucide="wrench" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Layanan Aduan</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              Kelola laporan kerusakan fasilitas (AC kurang dingin, genteng bocor, wifi mati). Tugaskan staf teknisi dengan status pengerjaan transparan.
            </p>
          </div>

          <!-- Card 8 -->
          <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all group">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-teal-500 to-cyan-500 text-white flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
              <i data-lucide="file-text" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Arsip Penghuni</h3>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              Simpan foto KTP penghuni, nomor kontak darurat orang tua/wali, serta surat perjanjian tata tertib sewa kost secara aman di cloud.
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
            Mulai Digitalisasi Kost Hanya dalam 3 Langkah
          </h2>
          <p class="text-slate-600 dark:text-slate-300 mt-2 text-sm sm:text-base">
            Tanpa perlu instalasi software rumit, siap digunakan dalam 5 menit.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto justify-items-center">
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
          <h4 class="font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-4">Kontak</h4>
          <div class="flex items-start gap-2">
            <i data-lucide="map-pin" class="w-4 h-4 text-indigo-600 shrink-0 mt-0.5"></i>
            <span>Palembang</span>
          </div>
          <div class="flex items-center gap-2">
            <i data-lucide="phone" class="w-4 h-4 text-indigo-600 shrink-0"></i>
            <span>0812-3456-7890</span>
          </div>
          <div class="flex items-center gap-2">
            <i data-lucide="mail" class="w-4 h-4 text-indigo-600 shrink-0"></i>
            <span>kontak@kostgo.app</span>
          </div>
        </div>
      </div>

      <!-- Copyright -->
      <div class="pt-8 border-t border-slate-200 dark:border-slate-800 text-center flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] text-slate-400">
        <p>&copy; 2026 KostGo</p>
        <p>Inspirasi & Benchmark Arsitektur: ResikGo (Aplikasi Kasir Laundry Terlengkap)</p>
      </div>
    </div>
  </footer>

  <!-- LOGIN MODAL -->
  <div
    id="loginModal"
    class="fixed inset-0 z-[999] hidden items-center justify-center bg-slate-950/70 backdrop-blur-sm px-4">
    <div
        class="relative w-full max-w-md bg-white dark:bg-slate-900 rounded-3xl shadow-2xl border border-slate-200 dark:border-slate-700 p-8">
        
        <!-- Tombol Close -->
        <button
            type="button"
            onclick="closeLoginModal()"
            class="absolute top-4 right-4 w-9 h-9 rounded-xl flex items-center justify-center text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>

        <!-- Header Login -->
        <div class="text-center mb-8">

            <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-indigo-600 text-white flex items-center justify-center shadow-lg shadow-indigo-600/30">
                <i data-lucide="home" class="w-7 h-7"></i>
            </div>

            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white">
                Login KostGo
            </h2>

            <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">
                Masuk untuk mengakses akun KostGo
            </p>

        </div>

        <!-- Form Login -->
        <form
            onsubmit="return false;"
            class="space-y-5">

            <!-- Email -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Email</label>

                <div class="relative">
                    <i data-lucide="mail"class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>
                    <input
                        type="email"
                        placeholder="Masukkan email"
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                </div>
            </div>

            <!-- Password -->
            <div>
                <label
                    class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Password</label>
                <div class="relative">
                    <i data-lucide="lock"class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>
                    <input
                        type="password"
                        placeholder="Masukkan password"
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                </div>
            </div>

            <!-- Login Button -->
            <button
                type="submit"
                class="w-full py-3 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition-colors shadow-lg shadow-indigo-600/20">
                Login
            </button>
        </form>
    </div>
  </div>

  <script>
    function openLoginModal() {
        const modal = document.getElementById('loginModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeLoginModal() {
        const modal = document.getElementById('loginModal');

        modal.classList.add('hidden');
        modal.classList.remove('flex');

        document.body.classList.remove('overflow-hidden');
    }

    // Klik area di luar modal untuk menutup
    document.getElementById('loginModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closeLoginModal();
        }
    });

    // Tekan ESC untuk menutup
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeLoginModal();
        }
    });
  </script>

  <!-- Scripts -->
  <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
