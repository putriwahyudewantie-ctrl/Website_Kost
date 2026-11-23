
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" type="image/svg+xml" href="{{ asset('assets/favicon.svg') }}">
<title>Dashboard Penghuni | KostGo</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<script>
try {
    document.documentElement.dataset.theme =
        localStorage.getItem('kostgo-elegant-cream-v1') === 'dark'
            ? 'dark' : 'light';
} catch (e) {
    document.documentElement.dataset.theme = 'light';
}
</script>

@vite(['resources/css/bootstrap.css', 'resources/css/tenant/header.css', 'resources/js/app.js', 'resources/css/tenant/mobile-menu.css', 'resources/css/tenant/dashboard.css'])
</head>

<body>

@php
    $namaPenghuni = auth()->user()?->name ?? 'Penghuni KostGo';
    $namaCabang = $cabang->nama_cabang ?? 'Cabang KostGo';
    $nomorKamar = $kamar->nomor_kamar ?? '-';

    $isPreview = app()->environment('local')
        && request()->routeIs('preview.penghuni');

    $dashboardUrl = $isPreview
        ? route('preview.penghuni')
        : route('tenant.dashboard');

    $kamarUrl = $isPreview
        && \Illuminate\Support\Facades\Route::has('preview.kamar')
        ? route('preview.kamar')
        : route('tenant.rooms.index');
@endphp

<!-- SVG ICON -->
<svg xmlns="http://www.w3.org/2000/svg" class="d-none">

<symbol id="ic-home" viewBox="0 0 24 24">
    <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/>
    <path d="M9 21v-8h6v8"/>
</symbol>

<symbol id="ic-grid" viewBox="0 0 24 24">
    <rect x="3" y="3" width="7" height="7" rx="1"/>
    <rect x="14" y="3" width="7" height="7" rx="1"/>
    <rect x="3" y="14" width="7" height="7" rx="1"/>
    <rect x="14" y="14" width="7" height="7" rx="1"/>
</symbol>

<symbol id="ic-bed" viewBox="0 0 24 24">
    <path d="M3 18v-7m18 7v-7M3 14h18v4H3zM5 14V7h14v7M7 10h4m2 0h4"/>
</symbol>

<symbol id="ic-user" viewBox="0 0 24 24">
    <circle cx="12" cy="8" r="4"/>
    <path d="M4 21a8 8 0 0 1 16 0"/>
</symbol>

<symbol id="ic-headset" viewBox="0 0 24 24">
    <path d="M3 14v-3a9 9 0 0 1 18 0v3"/>
    <rect x="2" y="13" width="4" height="7" rx="2"/>
    <rect x="18" y="13" width="4" height="7" rx="2"/>
</symbol>

<symbol id="ic-pin" viewBox="0 0 24 24">
    <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
    <circle cx="12" cy="10" r="2.5"/>
</symbol>

<symbol id="ic-door" viewBox="0 0 24 24">
    <path d="M5 21V4a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v17"/>
    <path d="M3 21h18M15 12h.01"/>
</symbol>

<symbol id="ic-tool" viewBox="0 0 24 24">
    <path d="M14.7 6.3a5 5 0 0 0-6.4 6.4L3 17.7 6.3 21l5.4-5.3a5 5 0 0 0 6.4-6.4L15 12l-3-3z"/>
</symbol>

<symbol id="ic-bell" viewBox="0 0 24 24">
    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>
</symbol>

<symbol id="ic-moon" viewBox="0 0 24 24">
    <path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/>
</symbol>

<symbol id="ic-sun" viewBox="0 0 24 24">
    <circle cx="12" cy="12" r="4"/>
    <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42"/>
</symbol>

<symbol id="ic-arrow" viewBox="0 0 24 24">
    <path d="M5 12h14m-6-6 6 6-6 6"/>
</symbol>

<symbol id="ic-logout" viewBox="0 0 24 24">
    <path d="M10 17l5-5-5-5m5 5H3"/>
    <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
</symbol>

</svg>

<div class="app">

<!-- SIDEBAR -->
<aside class="sidebar">

<a class="brand" href="{{ $dashboardUrl }}">
    <div class="brand-logo">
        <svg class="icon"><use href="#ic-home"/></svg>
    </div>

    <div>
        <div class="brand-name">KostGo.</div>
        <span class="brand-sub">Resident Space</span>
    </div>
</a>

<nav>
    <div class="nav-label">MENU PENGHUNI</div>

    <div class="nav">

        <a class="active" href="{{ $dashboardUrl }}">
            <svg class="icon"><use href="#ic-grid"/></svg>
            Beranda
        </a>

        <a href="{{ $kamarUrl }}">
            <svg class="icon"><use href="#ic-bed"/></svg>
            Kamar
        </a>

        <a href="{{ route('tenant.profile.index') }}">
            <svg class="icon"><use href="#ic-user"/></svg>
            Profil
        </a>

        <a href="{{ route('tenant.complaints.index') }}">
            <svg class="icon"><use href="#ic-headset"/></svg>
            Aduan
        </a>

    </div>
</nav>

<!-- SIDEBAR BAWAH TANPA LOGOUT -->
<div class="sidebar-bottom">

    <div class="help-box">
        <svg class="icon"><use href="#ic-headset"/></svg>
        <h3>Butuh bantuan?</h3>
        <p>
            Kirim aduan atau hubungi pengelola melalui Layanan Admin.
        </p>
    </div>

</div>

</aside>

<!-- AREA UTAMA -->
<div class="main">

<header class="topbar">

    <div class="top-actions">

        @include('tenant.mobile-menu')

        <button
            id="themeToggle"
            type="button"
            class="theme-button"
            aria-label="Ganti tema"
        >
            <svg class="icon">
                <use id="themeIcon" href="#ic-moon"/>
            </svg>
        </button>

        <div class="user-info">
            <strong>{{ $namaPenghuni }}</strong>
            <small>Penghuni</small>
        </div>

        <!-- LOGOUT HEADER TETAP ADA -->
        @auth
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="header-logout-btn">
                Keluar / ganti akun
            </button>
        </form>
        @endauth

    </div>

</header>

<main class="content">

<!-- INTRO -->
<section class="intro">

    <div>
        <div class="eyebrow">YOUR SPACE, YOUR COMFORT</div>

        <h1>Selamat datang, {{ $namaPenghuni }}.</h1>

        <p>
            Semua hal tentang hunianmu, lebih mudah dalam satu tempat.
        </p>
    </div>

    <div class="date">
        {{ now()->locale('id')->translatedFormat('d F Y') }}
    </div>

</section>

<!-- HERO -->
<div class="hero-grid">

    <section class="hero">

        <div>
            <div class="eyebrow">
                BUKAN SEKADAR TEMPAT TINGGAL
            </div>

            <h2>
                Nyaman tinggalnya.<br>
                Tenang urusannya.
            </h2>

            <p>
                Cek informasi kamar, kelola kebutuhanmu,
                dan sampaikan aduan kapan pun diperlukan.
            </p>

            <a
                href="{{ route('tenant.profile.index') }}"
                class="hero-button"
            >
                Lihat Portal Pribadi

                <svg class="icon">
                    <use href="#ic-arrow"/>
                </svg>
            </a>
        </div>

    </section>

    <section class="room-card">

        <div class="room-image">
            <span class="room-label">HUNIANMU</span>
        </div>

        <div class="room-body">

            <div class="eyebrow">CURRENT STAY</div>

            <h3>Kamar {{ $nomorKamar }}</h3>

            <p class="room-location">
                <svg class="icon"><use href="#ic-pin"/></svg>
                {{ $namaCabang }}
            </p>

            <a href="{{ $kamarUrl }}" class="room-bottom">
                <span>Detail Hunian</span>

                <svg class="icon">
                    <use href="#ic-arrow"/>
                </svg>
            </a>

        </div>

    </section>

</div>

<!-- STATISTIK -->
<section class="section">

    <div class="section-heading">
        <h2>Sekilas tentang cabangmu</h2>

        <p>
            Ringkasan kondisi kamar di {{ $namaCabang }}.
        </p>
    </div>

    <div class="stats">

        <!-- KAMAR TERSEDIA -->
        <div class="stat-card">

            <div class="stat-top">

                <span class="stat-title">
                    Kamar Tersedia
                </span>

                <span class="stat-icon">
                    <svg class="icon"><use href="#ic-door"/></svg>
                </span>

            </div>

            <div class="stat-number">
                {{ $jumlahKosong ?? 0 }}
            </div>

            <p>Siap untuk ditempati</p>

        </div>

        <!-- KAMAR TERISI -->
        <div class="stat-card">

            <div class="stat-top">

                <span class="stat-title">
                    Kamar Terisi
                </span>

                <span class="stat-icon">
                    <svg class="icon"><use href="#ic-bed"/></svg>
                </span>

            </div>

            <div class="stat-number">
                {{ $jumlahTerisi ?? 0 }}
            </div>

            <p>Sedang dihuni</p>

        </div>

        <!-- KAMAR PERBAIKAN -->
        <div class="stat-card">

            <div class="stat-top">

                <span class="stat-title">
                    Dalam Perbaikan
                </span>

                <span class="stat-icon">
                    <svg class="icon"><use href="#ic-tool"/></svg>
                </span>

            </div>

            <div class="stat-number">
                {{ $jumlahPerbaikan ?? 0 }}
            </div>

            <p>Dalam proses perawatan</p>

        </div>

    </div>

</section>

<!-- LAYANAN -->
<section class="section">

    <div class="section-heading">

        <h2>Mau ke mana hari ini?</h2>

        <p>
            Akses kebutuhanmu tanpa harus mencari-cari.
        </p>

    </div>

    <div class="services">

        <!-- LAYANAN ADMIN -->
        <a
            href="{{ route('tenant.complaints.index') }}"
            class="service-card featured"
        >

            <div class="service-icon">
                <svg class="icon"><use href="#ic-headset"/></svg>
            </div>

            <h3>Layanan Admin</h3>

            <p>
                Ada masalah di kost? Sampaikan aduan
                dan pantau tindak lanjutnya.
            </p>

            <div class="service-bottom">

                <span>Buat atau Lihat Aduan</span>

                <svg class="icon">
                    <use href="#ic-arrow"/>
                </svg>

            </div>

        </a>

        <!-- PORTAL PRIBADI -->
        <a
            href="{{ route('tenant.profile.index') }}"
            class="service-card"
        >

            <div class="service-icon">
                <svg class="icon"><use href="#ic-user"/></svg>
            </div>

            <h3>Portal Pribadi</h3>

            <p>
                Lihat data diri, informasi sewa,
                tagihan, dan riwayat pembayaranmu.
            </p>

            <div class="service-bottom">

                <span>Buka Profil</span>

                <svg class="icon">
                    <use href="#ic-arrow"/>
                </svg>

            </div>

        </a>

        <!-- INFORMASI KAMAR -->
        <a href="{{ $kamarUrl }}" class="service-card">

            <div class="service-icon">
                <svg class="icon"><use href="#ic-bed"/></svg>
            </div>

            <h3>Informasi Kamar</h3>

            <p>
                Kenali detail kamar, fasilitas,
                dan ketersediaan unit lainnya.
            </p>

            <div class="service-bottom">

                <span>Lihat Kamar</span>

                <svg class="icon">
                    <use href="#ic-arrow"/>
                </svg>

            </div>

        </a>

    </div>

</section>

<!-- PENGUMUMAN -->
<section class="announcement-section">

    <div class="announcement">

        <div class="announcement-icon">
            <svg class="icon"><use href="#ic-bell"/></svg>
        </div>

        <div class="announcement-info">

            <h3>Pengumuman KostGo</h3>

            <p>
                Belum ada pengumuman terbaru.
                Informasi penting dari pengelola
                akan ditampilkan di sini.
            </p>

        </div>

        <span class="announcement-status">
            <span class="status-dot"></span>
            Informasi Kost
        </span>

    </div>

</section>

</main>

<footer class="footer">
    &copy; {{ date('Y') }} KostGo
</footer>

</div>
</div>

<!-- NAVIGASI MOBILE -->
<nav class="mobile-nav">

    <a href="{{ $dashboardUrl }}" class="active">
        <svg class="icon"><use href="#ic-grid"/></svg>
        Beranda
    </a>

    <a href="{{ $kamarUrl }}">
        <svg class="icon"><use href="#ic-bed"/></svg>
        Kamar
    </a>

    <a href="{{ route('tenant.profile.index') }}">
        <svg class="icon"><use href="#ic-user"/></svg>
        Profil
    </a>

    <a href="{{ route('tenant.complaints.index') }}">
        <svg class="icon"><use href="#ic-headset"/></svg>
        Aduan
    </a>

</nav>

<!-- DARK / LIGHT MODE -->
<script>
(function () {

    const toggle = document.getElementById('themeToggle');
    const icon = document.getElementById('themeIcon');
    const themeKey = 'kostgo-elegant-cream-v1';

    if (!toggle || !icon) return;

    function updateTheme() {

        const isDark =
            document.documentElement.dataset.theme === 'dark';

        icon.setAttribute(
            'href',
            isDark ? '#ic-sun' : '#ic-moon'
        );

        toggle.title = isDark ? 'Mode terang' : 'Mode gelap';

        toggle.setAttribute(
            'aria-label',
            isDark
                ? 'Aktifkan mode terang'
                : 'Aktifkan mode gelap'
        );
    }

    toggle.addEventListener('click', function () {

        const isDark =
            document.documentElement.dataset.theme === 'dark';

        const nextTheme = isDark ? 'light' : 'dark';

        document.documentElement.dataset.theme = nextTheme;

        try {
            localStorage.setItem(themeKey, nextTheme);
        } catch(e) {}

        updateTheme();
    });

    updateTheme();

})();
</script>

</body>
</html>
