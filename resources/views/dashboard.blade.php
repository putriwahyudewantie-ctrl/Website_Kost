<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Kasir & Manajemen Kamar — KostGo</title>
  <meta name="description" content="Dashboard prototype aplikasi kasir dan manajemen kamar kost KostGo.">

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
<body class="bg-slate-100 text-slate-800 dark:bg-slate-950 dark:text-slate-100 min-h-screen flex flex-col font-sans transition-colors duration-200">

  <!-- TOPBAR -->
  <header class="bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 sticky top-0 z-30 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
      <!-- Left: Logo & Kost Selector -->
      <div class="flex items-center gap-4">
        <a href="{{ route('landing') }}" class="flex items-center gap-2.5">
          <div class="w-9 h-9 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-bold shadow-md shadow-indigo-500/20">
            <i data-lucide="home" class="w-5 h-5"></i>
          </div>
          <span class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">Kost<span class="text-indigo-600 dark:text-indigo-400">Go</span></span>
        </a>

        <div class="hidden sm:block h-5 w-px bg-slate-200 dark:bg-slate-700"></div>

        <!-- Property Switcher -->
        <div class="hidden sm:flex items-center gap-2 bg-slate-50 dark:bg-slate-800/80 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-300">
          <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
          <span>Kost Melati Residence (Pusat)</span>
          <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400"></i>
        </div>
      </div>

      <!-- Right: Action Tools & User -->
      <div class="flex items-center gap-3">
        <!-- Kembali ke Landing Page -->
        <a href="{{ route('landing') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-2 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
          <i data-lucide="arrow-left" class="w-4 h-4"></i>
          <span class="hidden sm:inline">Landing Page</span>
        </a>

        <!-- Reset Demo Data -->
        <button id="reset-demo-btn" class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-2 rounded-xl text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-950/40 hover:bg-rose-100 transition-colors" title="Kembalikan data ke kondisi awal demo">
          <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
          <span class="hidden md:inline">Reset Demo</span>
        </button>

        <!-- Dark Mode Toggle -->
        <button class="theme-toggle-btn p-2 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300 transition-colors">
          <i data-lucide="moon" class="w-4 h-4 hidden dark:block"></i>
          <i data-lucide="sun" class="w-4 h-4 block dark:hidden"></i>
        </button>

        <div class="h-6 w-px bg-slate-200 dark:bg-slate-700 hidden sm:block"></div>

        <!-- User Profile Pill -->
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400 font-bold text-xs flex items-center justify-center border border-indigo-200 dark:border-indigo-800">
            AP
          </div>
          <div class="hidden lg:block text-left">
            <span class="text-xs font-bold text-slate-800 dark:text-slate-200 block leading-tight">Admin Pengelola</span>
            <span class="text-[10px] text-slate-400 block leading-tight">KostGo Operator</span>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- MAIN WRAPPER -->
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full space-y-6">

    <!-- DEMO INFO NOTICE -->
    <div class="p-4 rounded-2xl bg-indigo-50 dark:bg-indigo-950/40 border border-indigo-200 dark:border-indigo-800 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-indigo-900 dark:text-indigo-200">
      <div class="flex items-center gap-2.5">
        <i data-lucide="info" class="w-5 h-5 text-indigo-600 shrink-0"></i>
        <div>
          <span class="font-bold">Mode Simulasi Ujian UAS Aktif:</span>
          <span>Anda dapat mencoba klik <strong>"Bayar Kasir"</strong> untuk menerbitkan kuitansi resmi, <strong>"Kirim WA"</strong> untuk melihat format chat otomatis, atau mencatat angka meteran listrik.</span>
        </div>
      </div>
      <span class="bg-indigo-600 text-white font-bold px-2.5 py-1 rounded-lg text-[10px] tracking-wide uppercase shrink-0">
        Interactive Prototype
      </span>
    </div>

    <!-- STATS SUMMARY CARDS -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
      <!-- Total Kamar -->
      <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
        <span class="text-[11px] font-semibold text-slate-400 block uppercase tracking-wider">Total Kamar</span>
        <p id="stat-total-rooms" class="text-2xl font-black text-slate-900 dark:text-white mt-1">8</p>
        <span class="text-[10px] text-slate-400 mt-1 block">Lantai 1 & 2</span>
      </div>

      <!-- Kamar Terisi -->
      <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
        <span class="text-[11px] font-semibold text-emerald-600 dark:text-emerald-400 block uppercase tracking-wider">Kamar Terisi</span>
        <p id="stat-occupied-rooms" class="text-2xl font-black text-emerald-600 dark:text-emerald-400 mt-1">5</p>
        <span class="text-[10px] text-slate-400 mt-1 block">Ada penghuni</span>
      </div>

      <!-- Kamar Kosong -->
      <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
        <span class="text-[11px] font-semibold text-blue-600 dark:text-blue-400 block uppercase tracking-wider">Siap Huni</span>
        <p id="stat-vacant-rooms" class="text-2xl font-black text-blue-600 dark:text-blue-400 mt-1">2</p>
        <span class="text-[10px] text-slate-400 mt-1 block">Tersedia disewa</span>
      </div>

      <!-- Tingkat Okupansi -->
      <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
        <span class="text-[11px] font-semibold text-indigo-600 dark:text-indigo-400 block uppercase tracking-wider">Okupansi</span>
        <p id="stat-occupancy-rate" class="text-2xl font-black text-indigo-600 dark:text-indigo-400 mt-1">63%</p>
        <span class="text-[10px] text-slate-400 mt-1 block">Tingkat hunian</span>
      </div>

      <!-- Estimasi Omzet Sewa -->
      <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
        <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 block uppercase tracking-wider">Total Sewa Masuk</span>
        <p id="stat-total-revenue" class="text-lg sm:text-xl font-black text-slate-900 dark:text-white mt-1 truncate">Rp 7.400.000</p>
        <span class="text-[10px] text-emerald-600 font-semibold mt-1 block">Bulan September</span>
      </div>

      <!-- Tagihan Jatuh Tempo / Belum Bayar -->
      <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
        <span class="text-[11px] font-semibold text-rose-600 dark:text-rose-400 block uppercase tracking-wider">Tertunggak</span>
        <p id="stat-total-pending" class="text-lg sm:text-xl font-black text-rose-600 dark:text-rose-400 mt-1 truncate">Rp 4.700.000</p>
        <span class="text-[10px] text-slate-400 mt-1 block">3 Kamar proses</span>
      </div>
    </div>

    <!-- FILTER & SEARCH BAR -->
    <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
      <!-- Filter Tabs -->
      <div class="flex flex-wrap items-center gap-1.5 w-full md:w-auto">
        <button data-filter="all" class="filter-tab-btn px-3 py-1.5 rounded-xl text-xs font-semibold transition-colors bg-indigo-600 text-white">
          Semua Kamar
        </button>
        <button data-filter="occupied" class="filter-tab-btn px-3 py-1.5 rounded-xl text-xs font-semibold transition-colors bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white">
          Terisi
        </button>
        <button data-filter="vacant" class="filter-tab-btn px-3 py-1.5 rounded-xl text-xs font-semibold transition-colors bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white">
          Kosong (Siap Huni)
        </button>
        <button data-filter="overdue" class="filter-tab-btn px-3 py-1.5 rounded-xl text-xs font-semibold transition-colors bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white">
          Jatuh Tempo / Belum Lunas
        </button>
        <button data-filter="maintenance" class="filter-tab-btn px-3 py-1.5 rounded-xl text-xs font-semibold transition-colors bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white">
          Perbaikan
        </button>
      </div>

      <!-- Search Input -->
      <div class="relative w-full md:w-72">
        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
        <input id="search-room-input" type="text" placeholder="Cari kamar / penghuni..." class="w-full pl-9 pr-4 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs text-slate-800 dark:text-slate-200 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
      </div>
    </div>

    <!-- ROOMS GRID CONTAINER (Rendered Dynamically by app.js) -->
    <div id="rooms-grid-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
      <!-- Diisi oleh app.js -->
    </div>

    <!-- QUICK FAQ / HELP TIP -->
    <div class="mt-8 p-5 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 text-xs text-slate-500 dark:text-slate-400 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <i data-lucide="help-circle" class="w-5 h-5 text-indigo-600 shrink-0"></i>
        <span><strong>Tips Presentasi UAS:</strong> Tekan tombol <em>"Bayar Kasir"</em> pada salah satu kamar untuk mendemonstrasikan cetak kuitansi PDF resmi ber-QR Code kepada dosen.</span>
      </div>
      <a href="{{ route('landing') }}#features" class="text-indigo-600 dark:text-indigo-400 font-bold hover:underline shrink-0 ml-4">
        Lihat Semua Fitur &rarr;
      </a>
    </div>

  </div>

  <!-- FOOTER -->
  <footer class="bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 py-6 text-center text-xs text-slate-400">
    <div class="max-w-7xl mx-auto px-4">
      <p>&copy; 2026 KostGo Prototype Dashboard — Dibuat untuk Tugas Ujian Akhir Semester (UAS).</p>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="{{ asset('assets/js/main.js') }}"></script>
  <script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
