
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Informasi Kamar | KostGo</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<script>
(function() {
    try {
        document.documentElement.dataset.theme =
            localStorage.getItem('kostgo-elegant-cream-v1') === 'dark'
            ? 'dark' : 'light';
    } catch(e) {
        document.documentElement.dataset.theme = 'light';
    }
})();
</script>

@vite(['resources/css/bootstrap.css', 'resources/css/tenant/header.css', 'resources/js/app.js', 'resources/css/tenant/mobile-menu.css', 'resources/css/tenant/rooms/index.css'])
</head>

<body>

@php
    $isPreview = app()->environment('local')
        && request()->routeIs('preview.kamar');

    $dashboardUrl = $isPreview
        ? route('preview.penghuni')
        : route('tenant.dashboard');

    $kamarUrl = $isPreview
        ? route('preview.kamar')
        : route('tenant.rooms.index');

    $namaPenghuni = auth()->user()?->name
        ?? $penghuni->nama
        ?? 'Penghuni KostGo';

    $namaCabang = $cabang->nama_cabang ?? 'Cabang KostGo';
    $nomorKamar = $kamar->nomor_kamar ?? '-';

    $statusLabels = [
        'tersedia' => 'Tersedia',
        'terisi' => 'Terisi',
        'perbaikan' => 'Perbaikan'
    ];

    $fotoKamar = function ($tipe) {
        $teks = strtolower((string) $tipe);

        if (str_contains($teks, 'premium')) {
            return asset('assets/Kamar_Premium.png');
        }

        if (str_contains($teks, 'eksklusif')) {
            return asset('assets/Kamar_Eksklusif.png');
        }

        return asset('assets/Kamar_Standar.png');
    };

    $statusKamar = $kamar->status ?? '';
    $kelasStatus = in_array(
        $statusKamar,
        ['tersedia','terisi','perbaikan']
    ) ? $statusKamar : 'unknown';
@endphp

<!-- =====================================
     SVG ICONS
===================================== -->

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
    <path d="M3 18v-7m18 7v-7M3 14h18v4H3zM5 14V7h14v7M7 10h4m2 0h4"/>
</symbol>

<symbol id="i-user" viewBox="0 0 24 24">
    <circle cx="12" cy="8" r="4"/>
    <path d="M4 21a8 8 0 0 1 16 0"/>
</symbol>

<symbol id="i-headset" viewBox="0 0 24 24">
    <path d="M3 14v-3a9 9 0 0 1 18 0v3"/>
    <rect x="2" y="13" width="4" height="7" rx="2"/>
    <rect x="18" y="13" width="4" height="7" rx="2"/>
</symbol>

<symbol id="i-door" viewBox="0 0 24 24">
    <path d="M5 21V4a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v17M3 21h18M15 12h.01"/>
</symbol>

<symbol id="i-tool" viewBox="0 0 24 24">
    <path d="M14.7 6.3a5 5 0 0 0-6.4 6.4L3 17.7 6.3 21l5.4-5.3a5 5 0 0 0 6.4-6.4L15 12l-3-3z"/>
</symbol>

<symbol id="i-moon" viewBox="0 0 24 24">
    <path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/>
</symbol>

<symbol id="i-sun" viewBox="0 0 24 24">
    <circle cx="12" cy="12" r="4"/>
    <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/>
</symbol>

<symbol id="i-logout" viewBox="0 0 24 24">
    <path d="M10 17l5-5-5-5m5 5H3"/>
    <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
</symbol>

</svg>

<!-- =====================================
     APP
===================================== -->

<div class="app">

<!-- SIDEBAR -->
<aside class="sidebar">

    <a class="brand" href="{{ $dashboardUrl }}">

        <span class="brand-logo">
            <svg class="icon">
                <use href="#i-home"/>
            </svg>
        </span>

        <span>
            <span class="brand-name">KostGo.</span>
            <span class="brand-sub">Resident Space</span>
        </span>

    </a>

    <nav>
        <div class="nav-label">MENU PENGHUNI</div>

        <div class="nav">

            <a href="{{ $dashboardUrl }}">
                <svg class="icon"><use href="#i-grid"/></svg>
                Beranda
            </a>

            <a class="active" href="{{ $kamarUrl }}">
                <svg class="icon"><use href="#i-bed"/></svg>
                Kamar
            </a>

            <a href="{{ route('tenant.profile.index') }}">
                <svg class="icon"><use href="#i-user"/></svg>
                Profil
            </a>

            <a href="{{ route('tenant.complaints.index') }}">
                <svg class="icon"><use href="#i-headset"/></svg>
                Aduan
            </a>

        </div>
    </nav>

    <div class="sidebar-bottom">

        <div class="help-box">
            <svg class="icon"><use href="#i-headset"/></svg>

            <h3>Butuh bantuan?</h3>

            <p>
                Gunakan Layanan Admin untuk
                menyampaikan kebutuhan hunianmu.
            </p>
        </div>

        @auth
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="logout">
                <svg class="icon"><use href="#i-logout"/></svg>
                Keluar Akun
            </button>
        </form>
        @endauth

    </div>

</aside>

<!-- MAIN AREA -->
<div class="main">

    <!-- HEADER -->
    <header class="topbar">

        <div class="top-actions">
            @include('tenant.mobile-menu')

            <!-- DARK LIGHT MODE -->
            <button
                type="button"
                class="theme-button"
                id="themeToggle"
                aria-label="Ganti tema"
            >
                <svg class="icon">
                    <use id="themeIcon" href="#i-moon"/>
                </svg>
            </button>

            <!-- AKUN -->
            <div class="account">
                <strong>{{ $namaPenghuni }}</strong>
                <small>Penghuni</small>
            </div>

            <!-- LOGOUT -->
            @auth
            <form
                method="POST"
                action="{{ route('logout') }}"
                class="header-logout-form"
            >
                @csrf

                <button
                    type="submit"
                    class="header-logout-btn"
                >
                    Keluar / ganti akun
                </button>
            </form>
            @endauth

        </div>

    </header>

    <!-- CONTENT -->
    <main class="content">

        <!-- INTRO -->
        <section class="intro">

            <div class="eyebrow">
                YOUR SPACE / ROOM DETAILS
            </div>

            <h1>Kenali ruang tinggalmu.</h1>

            <p>
                Detail kamar pribadi dan informasi
                ketersediaan kamar di {{ $namaCabang }}.
            </p>

        </section>

        <!-- FEATURED ROOM -->
        <div class="feature-layout">

            <article class="featured-room">

                <div class="featured-photo">

                    <img
                        src="{{ $fotoKamar($kamar->tipe_kamar ?? '') }}"
                        alt="Ilustrasi kamar {{ $nomorKamar }}"
                    >

                    <span class="image-tag">
                        KAMAR KAMU
                    </span>

                </div>

                <div class="featured-content">

                    <div class="featured-title">

                        <h2>Kamar {{ $nomorKamar }}</h2>

                        <span class="status status-{{ $kelasStatus }}">
                            {{ $statusLabels[$statusKamar] ?? 'Tidak diketahui' }}
                        </span>

                    </div>

                    <p>
                        {{ $namaCabang }} ·
                        {{ $kamar->tipe_kamar ?? 'Tipe kamar belum tersedia' }}
                    </p>

                    <div class="room-price-main">

                        Rp {{ number_format((float)($kamar->harga ?? 0),0,',','.') }}

                        <span class="price-caption">
                            Harga kamar sesuai data KostGo
                        </span>

                    </div>

                </div>

            </article>

            <!-- DETAIL KAMAR -->
            <article class="details-panel">

                <div class="eyebrow">
                    RESIDENT INFORMATION
                </div>

                <h2>Detail hunianku</h2>

                <p>
                    Informasi sewa yang tercatat pada akunmu.
                </p>

                <div class="detail-list">

                    <div class="detail-row">
                        <span>Nama Penghuni</span>
                        <strong>{{ $namaPenghuni }}</strong>
                    </div>

                    <div class="detail-row">
                        <span>Nomor Kamar</span>
                        <strong>{{ $nomorKamar }}</strong>
                    </div>

                    <div class="detail-row">
                        <span>Tipe Kamar</span>
                        <strong>{{ $kamar->tipe_kamar ?? '-' }}</strong>
                    </div>

                    <div class="detail-row">
                        <span>Cabang</span>
                        <strong>{{ $namaCabang }}</strong>
                    </div>

                    <div class="detail-row">

                        <span>Tanggal Masuk</span>

                        <strong>
                            {{ !empty($penghuni->tanggal_masuk)
                                ? \Carbon\Carbon::parse($penghuni->tanggal_masuk)
                                    ->locale('id')
                                    ->translatedFormat('d F Y')
                                : '-' }}
                        </strong>

                    </div>

                    <div class="detail-row">

                        <span>Status Kamar</span>

                        <strong>
                            {{ $statusLabels[$statusKamar] ?? 'Tidak diketahui' }}
                        </strong>

                    </div>

                </div>

                @if(!empty($kamar->keterangan))
                <div class="room-note">

                    <strong>Catatan kamar:</strong>

                    {{ $kamar->keterangan }}

                </div>
                @endif

            </article>

        </div>

        <!-- RINGKASAN -->
        <section class="section">

            <div class="section-heading">

                <div>
                    <h2>Kondisi cabangmu</h2>

                    <p>
                        Ringkasan jumlah kamar di {{ $namaCabang }}.
                    </p>
                </div>

            </div>

            <div class="stats">

                <!-- TERSEDIA -->
                <div class="stat">

                    <div class="stat-top">

                        <span class="stat-title">
                            Kamar Tersedia
                        </span>

                        <span class="stat-icon">
                            <svg class="icon">
                                <use href="#i-door"/>
                            </svg>
                        </span>

                    </div>

                    <div class="stat-number">
                        {{ $jumlahKosong ?? 0 }}
                    </div>

                    <p>Siap ditempati</p>

                </div>

                <!-- TERISI -->
                <div class="stat">

                    <div class="stat-top">

                        <span class="stat-title">
                            Kamar Terisi
                        </span>

                        <span class="stat-icon">
                            <svg class="icon">
                                <use href="#i-bed"/>
                            </svg>
                        </span>

                    </div>

                    <div class="stat-number">
                        {{ $jumlahTerisi ?? 0 }}
                    </div>

                    <p>Sedang dihuni</p>

                </div>

                <!-- PERBAIKAN -->
                <div class="stat">

                    <div class="stat-top">

                        <span class="stat-title">
                            Dalam Perbaikan
                        </span>

                        <span class="stat-icon">
                            <svg class="icon">
                                <use href="#i-tool"/>
                            </svg>
                        </span>

                    </div>

                    <div class="stat-number">
                        {{ $jumlahPerbaikan ?? 0 }}
                    </div>

                    <p>Dalam perawatan</p>

                </div>

            </div>

        </section>

        <!-- SEMUA KAMAR -->
        <section class="section">

            <div class="section-heading">

                <div>

                    <h2>Jelajahi kamar cabang</h2>

                    <p>
                        Lihat seluruh kamar beserta tipe,
                        harga, dan status ketersediaannya.
                    </p>

                </div>

                <!-- FILTER -->
                <div
                    class="filter-group"
                    role="group"
                    aria-label="Filter status kamar"
                >

                    <button
                        class="filter-btn active"
                        type="button"
                        data-filter="semua"
                        aria-pressed="true"
                    >
                        Semua
                    </button>

                    <button
                        class="filter-btn"
                        type="button"
                        data-filter="tersedia"
                        aria-pressed="false"
                    >
                        Tersedia
                    </button>

                    <button
                        class="filter-btn"
                        type="button"
                        data-filter="terisi"
                        aria-pressed="false"
                    >
                        Terisi
                    </button>

                    <button
                        class="filter-btn"
                        type="button"
                        data-filter="perbaikan"
                        aria-pressed="false"
                    >
                        Perbaikan
                    </button>

                </div>

            </div>

            <!-- GRID KAMAR -->
            <div class="rooms-grid" id="roomsGrid">

                @forelse($daftarKamar as $item)

                @php
                    $statusItem = $item->status ?? '';

                    $kelasItem = in_array(
                        $statusItem,
                        ['tersedia','terisi','perbaikan']
                    ) ? $statusItem : 'unknown';
                @endphp

                <article
                    class="listing-card"
                    data-status="{{ $statusItem }}"
                >

                    <div class="listing-image">

                        <img
                            src="{{ $fotoKamar($item->tipe_kamar ?? '') }}"
                            alt="Ilustrasi kamar {{ $item->nomor_kamar }}"
                            loading="lazy"
                        >

                        <span class="status status-{{ $kelasItem }}">
                            {{ $statusLabels[$statusItem] ?? 'Tidak diketahui' }}
                        </span>

                    </div>

                    <div class="listing-body">

                        <div class="listing-title">

                            <h3>
                                Kamar {{ $item->nomor_kamar }}
                            </h3>

                            @if($item->id == $kamar->id)

                            <span class="own-room">
                                Kamarmu
                            </span>

                            @endif

                        </div>

                        <p class="listing-type">
                            {{ $item->tipe_kamar ?? 'Tipe belum tersedia' }}
                        </p>

                        <div class="listing-footer">

                            <div class="listing-price">
                                Rp {{ number_format((float)($item->harga ?? 0),0,',','.') }}
                            </div>

                            <div class="listing-caption">
                                Harga kamar
                            </div>

                        </div>

                    </div>

                </article>

                @empty

                <p>
                    Belum ada kamar terdaftar di cabang ini.
                </p>

                @endforelse

            </div>

            <!-- EMPTY STATE -->
            <div class="empty" id="emptyState">
                Tidak ada kamar dengan status yang dipilih.
            </div>

        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
        &copy; {{ date('Y') }} KostGo
    </footer>

</div>
</div>

<!-- =====================================
     NAVIGASI HP
===================================== -->

<nav class="mobile-nav">

    <a href="{{ $dashboardUrl }}">

        <svg class="icon">
            <use href="#i-grid"/>
        </svg>

        Beranda

    </a>

    <a class="active" href="{{ $kamarUrl }}">

        <svg class="icon">
            <use href="#i-bed"/>
        </svg>

        Kamar

    </a>

    <a href="{{ route('tenant.profile.index') }}">

        <svg class="icon">
            <use href="#i-user"/>
        </svg>

        Profil

    </a>

    <a href="{{ route('tenant.complaints.index') }}">

        <svg class="icon">
            <use href="#i-headset"/>
        </svg>

        Aduan

    </a>

</nav>

<!-- =====================================
     JAVASCRIPT
===================================== -->

<script>
(function () {

    const themeKey = 'kostgo-elegant-cream-v1';

    const toggle = document.getElementById('themeToggle');
    const icon = document.getElementById('themeIcon');

    function updateThemeIcon() {

        const dark =
            document.documentElement.dataset.theme === 'dark';

        if (!icon || !toggle) return;

        icon.setAttribute(
            'href',
            dark ? '#i-sun' : '#i-moon'
        );

        toggle.setAttribute(
            'aria-label',
            dark
                ? 'Aktifkan mode terang'
                : 'Aktifkan mode gelap'
        );

        toggle.title = dark ? 'Mode terang' : 'Mode gelap';
    }

    if (toggle && icon) {

        toggle.addEventListener('click', function () {

            const dark =
                document.documentElement.dataset.theme === 'dark';

            const next = dark ? 'light' : 'dark';

            document.documentElement.dataset.theme = next;

            try {
                localStorage.setItem(themeKey, next);
            } catch(e) {}

            updateThemeIcon();
        });

        updateThemeIcon();
    }

    /* FILTER DAFTAR KAMAR */

    const buttons = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.listing-card');
    const empty = document.getElementById('emptyState');

    function applyFilter(status) {

        let count = 0;

        cards.forEach(function(card) {

            const visible =
                status === 'semua' ||
                card.dataset.status === status;

            card.hidden = !visible;

            if (visible) {
                count++;
            }
        });

        if (empty) {
            empty.style.display =
                count === 0 ? 'block' : 'none';
        }
    }

    buttons.forEach(function(button) {

        button.addEventListener('click', function() {

            buttons.forEach(function(item) {
                item.classList.remove('active');
                item.setAttribute('aria-pressed', 'false');
            });

            button.classList.add('active');
            button.setAttribute('aria-pressed', 'true');

            applyFilter(button.dataset.filter);
        });
    });

    applyFilter('semua');

})();
</script>

</body>
</html>
