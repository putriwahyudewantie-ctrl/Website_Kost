
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" type="image/svg+xml" href="{{ asset('assets/favicon.svg') }}">
<title>Layanan Admin | KostGo</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<script>
(function () {
    try {
        document.documentElement.dataset.theme =
            localStorage.getItem('kostgo-elegant-cream-v1') === 'dark'
                ? 'dark' : 'light';
    } catch (e) {
        document.documentElement.dataset.theme = 'light';
    }
})();
</script>

@vite(['resources/css/bootstrap.css', 'resources/css/tenant/header.css', 'resources/js/app.js', 'resources/css/tenant/mobile-menu.css', 'resources/css/tenant/complaints/index.css'])
</head>

<body>

@php
    $namaPenghuni = $penghuni->nama ?? 'Penghuni KostGo';
    $namaCabang = $cabang->nama_cabang ?? 'Cabang KostGo';
    $nomorKamar = $kamar->nomor_kamar ?? '-';
@endphp

<!-- SVG ICONS -->
<svg xmlns="http://www.w3.org/2000/svg" class="d-none">

    <symbol id="i-home" viewBox="0 0 24 24">
        <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/>
        <path d="M9 21v-8h6v8"/>
    </symbol>

    <symbol id="i-grid" viewBox="0 0 24 24">
        <rect x="3" y="3" width="7" height="7" rx="1"/>
        <rect x="14" y="3" width="7" height="7" rx="1"/>
        <rect x="3" y="14" width="7" height="7" rx="1"/>
        <rect x="14" y="14" width="7" height="7" rx="1"/>
    </symbol>

    <symbol id="i-bed" viewBox="0 0 24 24">
        <path d="M3 18v-7m18 7v-7M3 14h18v4H3zM5 14V7h14v7"/>
    </symbol>

    <symbol id="i-user" viewBox="0 0 24 24">
        <circle cx="12" cy="8" r="4"/>
        <path d="M4 21a8 8 0 0 1 16 0"/>
    </symbol>

    <symbol id="i-help" viewBox="0 0 24 24">
        <path d="M3 14v-3a9 9 0 0 1 18 0v3"/>
        <rect x="2" y="13" width="4" height="7" rx="2"/>
        <rect x="18" y="13" width="4" height="7" rx="2"/>
    </symbol>

    <symbol id="i-clock" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="9"/>
        <path d="M12 7v5l3 2"/>
    </symbol>

    <symbol id="i-check" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="9"/>
        <path d="m8 12 3 3 5-6"/>
    </symbol>

    <symbol id="i-list" viewBox="0 0 24 24">
        <rect x="5" y="4" width="14" height="18" rx="2"/>
        <path d="M9 10h6M9 14h6"/>
    </symbol>

    <symbol id="i-moon" viewBox="0 0 24 24">
        <path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/>
    </symbol>

    <symbol id="i-sun" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="4"/>
        <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42M2 12h2"/>
    </symbol>

    <symbol id="i-arrow" viewBox="0 0 24 24">
        <path d="M5 12h14m-6-6 6 6-6 6"/>
    </symbol>

    <symbol id="i-logout" viewBox="0 0 24 24">
        <path d="M10 17l5-5-5-5m5 5H3"/>
        <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
    </symbol>

</svg>

<div class="app">

<!-- SIDEBAR -->
<aside class="sidebar">

    <a href="{{ route('tenant.dashboard') }}" class="brand">
        <span class="brand-mark">
            <svg class="icon"><use href="#i-home"/></svg>
        </span>

        <span>
            <span class="brand-name">KostGo.</span>
            <span class="brand-sub">Resident Space</span>
        </span>
    </a>

    <div class="nav-label">MENU PENGHUNI</div>

    <nav class="nav">

        <a href="{{ route('tenant.dashboard') }}">
            <svg class="icon"><use href="#i-grid"/></svg>
            Beranda
        </a>

        <a href="{{ route('tenant.rooms.index') }}">
            <svg class="icon"><use href="#i-bed"/></svg>
            Kamar
        </a>

        <a href="{{ route('tenant.profile.index') }}">
            <svg class="icon"><use href="#i-user"/></svg>
            Profil
        </a>

        <a class="active" href="{{ route('tenant.complaints.index') }}">
            <svg class="icon"><use href="#i-help"/></svg>
            Aduan
        </a>

    </nav>

    <!-- SIDEBAR BAWAH TANPA LOGOUT -->
    <div class="sidebar-bottom">

        <div class="help">
            <svg class="icon"><use href="#i-help"/></svg>
            <h3>Butuh bantuan?</h3>
            <p>
                Laporkan kendala kamar melalui
                pusat bantuan KostGo.
            </p>
        </div>

    </div>

</aside>

<!-- MAIN -->
<div class="main">

    <!-- HEADER -->
    <header class="topbar">

        <div class="top-actions">

            @include('tenant.mobile-menu')

            <button
                id="themeToggle"
                class="theme-btn"
                type="button"
                aria-label="Ganti tema"
            >
                <svg class="icon">
                    <use id="themeIcon" href="#i-moon"/>
                </svg>
            </button>

            <div class="account">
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
            <div class="eyebrow">RESIDENT SUPPORT CENTER</div>

            <h1>Layanan Admin.</h1>

            <p>
                Sampaikan kendala dan pantau
                penanganan laporan hunianmu.
            </p>
        </section>

        <!-- SUKSES -->
        @if(session('success'))
            <div class="notice success" role="status">
                {{ session('success') }}
            </div>
        @endif

        <!-- HERO -->
        <section class="hero">

            <div class="hero-copy">

                <div class="eyebrow">
                    WE'RE HERE TO HELP
                </div>

                <h2>
                    Ada kendala?<br>
                    Kami siap membantu.
                </h2>

                <p>
                    Ceritakan masalah yang kamu alami.
                    Lampirkan foto jika diperlukan agar pengelola
                    lebih mudah memahami kendalanya.
                </p>

                <span class="hero-chip">
                    {{ $namaCabang }} · Kamar {{ $nomorKamar }}
                </span>

            </div>

            <div class="hero-art">
                <span class="art-icon">
                    <svg class="icon"><use href="#i-help"/></svg>
                </span>
            </div>

        </section>

        <!-- STATISTIK PENGADUAN -->
        <section class="stats">

            <!-- MENUNGGU -->
            <article class="stat">

                <div class="stat-head">
                    Menunggu

                    <span class="stat-icon">
                        <svg class="icon">
                            <use href="#i-clock"/>
                        </svg>
                    </span>
                </div>

                <div class="stat-number">
                    {{ $jumlahMenunggu ?? 0 }}
                </div>

                <p>Belum ditangani admin</p>

            </article>

            <!-- DIPROSES -->
            <article class="stat">

                <div class="stat-head">
                    Diproses

                    <span class="stat-icon">
                        <svg class="icon">
                            <use href="#i-help"/>
                        </svg>
                    </span>
                </div>

                <div class="stat-number">
                    {{ $jumlahDiproses ?? 0 }}
                </div>

                <p>Sedang dalam penanganan</p>

            </article>

            <!-- SELESAI -->
            <article class="stat">

                <div class="stat-head">
                    Selesai

                    <span class="stat-icon">
                        <svg class="icon">
                            <use href="#i-check"/>
                        </svg>
                    </span>
                </div>

                <div class="stat-number">
                    {{ $jumlahSelesai ?? 0 }}
                </div>

                <p>Pengaduan selesai ditangani</p>

            </article>

        </section>

        <!-- BUAT PENGADUAN -->
        <section class="action-card">

            <div>

                <h2>Punya kendala baru?</h2>

                <p>
                    Buat laporan dengan judul, penjelasan,
                    dan foto bukti jika diperlukan.
                </p>

            </div>

            <a
                href="{{ route('tenant.complaints.create') }}"
                class="primary-link"
            >
                + Buat Pengaduan Baru

                <svg class="icon icon-small">
                    <use href="#i-arrow"/>
                </svg>
            </a>

        </section>

        <!-- RIWAYAT PENGADUAN -->
        <section class="section">

            <div class="section-title">

                <div>
                    <h2>Riwayat Pengaduan</h2>

                    <p>
                        Lihat kembali laporan dan
                        status penanganannya.
                    </p>
                </div>

                <span class="count">
                    {{ $pengaduan->count() }} laporan
                </span>

            </div>

            @if($pengaduan->count() > 0)

                <div class="history-list">

                    @foreach($pengaduan as $item)

                        @php
                            $status = $item->status ?? '';

                            $classStatus = in_array(
                                $status,
                                ['menunggu', 'diproses', 'selesai']
                            ) ? $status : 'other';
                        @endphp

                        <article class="history-item">

                            <div class="history-head">

                                <div>

                                    <h3>
                                        {{ $item->judul }}
                                    </h3>

                                    <p class="date">
                                        Dikirim:

                                        {{ $item->created_at
                                            ? \Carbon\Carbon::parse($item->created_at)
                                                ->locale('id')
                                                ->translatedFormat('d F Y, H:i')
                                            : '-' }}
                                    </p>

                                </div>

                                <span class="status status-{{ $classStatus }}">

                                    {{ match($status) {
                                        'menunggu' => 'Menunggu',
                                        'diproses' => 'Diproses',
                                        'selesai' => 'Selesai',
                                        default => ucfirst($status ?: 'Tidak diketahui')
                                    } }}

                                </span>

                            </div>

                            <p class="description">
                                {{ $item->isi_pengaduan }}
                            </p>

                            <!-- FOTO BUKTI -->
                            @if(!empty($item->foto_bukti))

                                <a
                                    class="evidence"
                                    href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->foto_bukti) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >

                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->foto_bukti) }}"
                                        alt="Foto bukti {{ $item->judul }}"
                                        loading="lazy"
                                    >

                                    Lihat foto bukti

                                </a>

                            @endif

                        </article>

                    @endforeach

                </div>

            @else

                <!-- BELUM ADA PENGADUAN -->
                <div class="empty">

                    <span class="empty-icon">
                        <svg class="icon">
                            <use href="#i-list"/>
                        </svg>
                    </span>

                    <div>

                        <h3>Belum ada pengaduan</h3>

                        <p>
                            Setelah kamu mengirim laporan,
                            statusnya akan ditampilkan di sini.
                        </p>

                    </div>

                </div>

            @endif

        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
        &copy; {{ date('Y') }} KostGo
    </footer>

</div>
</div>

<!-- MOBILE NAVIGATION -->
<nav class="mobile-nav">

    <a href="{{ route('tenant.dashboard') }}">
        <svg class="icon"><use href="#i-grid"/></svg>
        Beranda
    </a>

    <a href="{{ route('tenant.rooms.index') }}">
        <svg class="icon"><use href="#i-bed"/></svg>
        Kamar
    </a>

    <a href="{{ route('tenant.profile.index') }}">
        <svg class="icon"><use href="#i-user"/></svg>
        Profil
    </a>

    <a class="active" href="{{ route('tenant.complaints.index') }}">
        <svg class="icon"><use href="#i-help"/></svg>
        Aduan
    </a>

</nav>

<!-- DARK / LIGHT MODE -->
<script>
(function () {

    const themeKey = 'kostgo-elegant-cream-v1';
    const btn = document.getElementById('themeToggle');
    const icon = document.getElementById('themeIcon');

    if (!btn || !icon) return;

    function updateIcon() {

        const dark =
            document.documentElement.dataset.theme === 'dark';

        icon.setAttribute(
            'href',
            dark ? '#i-sun' : '#i-moon'
        );

        btn.setAttribute(
            'aria-label',
            dark
                ? 'Aktifkan mode terang'
                : 'Aktifkan mode gelap'
        );

        btn.title = dark ? 'Mode terang' : 'Mode gelap';
    }

    btn.addEventListener('click', function () {

        const dark =
            document.documentElement.dataset.theme === 'dark';

        const next = dark ? 'light' : 'dark';

        document.documentElement.dataset.theme = next;

        try {
            localStorage.setItem(themeKey, next);
        } catch(e) {}

        updateIcon();
    });

    updateIcon();

})();
</script>

</body>
</html>
