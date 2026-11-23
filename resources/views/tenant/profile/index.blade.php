
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" type="image/svg+xml" href="{{ asset('assets/favicon.svg') }}">
<title>Portal Pribadi | KostGo</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<script>
try {
    document.documentElement.dataset.theme =
        localStorage.getItem('kostgo-elegant-cream-v1') === 'dark'
        ? 'dark' : 'light';
} catch(e) {
    document.documentElement.dataset.theme = 'light';
}
</script>

@vite(['resources/css/bootstrap.css', 'resources/css/tenant/header.css', 'resources/js/app.js', 'resources/css/tenant/mobile-menu.css', 'resources/css/tenant/profile/index.css'])
</head>

<body>

@php
    $namaPenghuni = $penghuni->nama ?? 'Penghuni KostGo';
    $namaCabang = $cabang->nama_cabang ?? 'Cabang KostGo';
    $nomorKamar = $kamar->nomor_kamar ?? '-';

    $statusPenghuni = strtolower($penghuni->status ?? '');
    $statusKamar = strtolower($kamar->status ?? '');

    $labelStatusKamar = match($statusKamar) {
        'tersedia' => 'Tersedia',
        'terisi' => 'Terisi',
        'perbaikan' => 'Dalam Perbaikan',
        default => 'Tidak diketahui'
    };

    $tipeKamar = strtolower($kamar->tipe_kamar ?? '');

    $fotoKamar = str_contains($tipeKamar,'premium')
        ? asset('assets/Kamar_Premium.png')
        : (str_contains($tipeKamar,'eksklusif')
            ? asset('assets/Kamar_Eksklusif.png')
            : asset('assets/Kamar_Standar.png'));
@endphp

<!-- ICON SVG -->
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

    <symbol id="ic-wallet" viewBox="0 0 24 24">
        <rect x="3" y="5" width="18" height="15" rx="3"/>
        <path d="M3 9h18M16 15h2"/>
    </symbol>

    <symbol id="ic-receipt" viewBox="0 0 24 24">
        <path d="M5 3h14v18l-3-2-4 2-4-2-3 2V3Z"/>
        <path d="M9 8h6M9 12h6"/>
    </symbol>

    <symbol id="ic-calendar" viewBox="0 0 24 24">
        <rect x="3" y="5" width="18" height="16" rx="2"/>
        <path d="M7 3v4M17 3v4M3 10h18"/>
    </symbol>

    <symbol id="ic-info" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="9"/>
        <path d="M12 11v5M12 8h.01"/>
    </symbol>

    <symbol id="ic-moon" viewBox="0 0 24 24">
        <path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/>
    </symbol>

    <symbol id="ic-sun" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="4"/>
        <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/>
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

    <a class="brand" href="{{ route('tenant.dashboard') }}">
        <span class="brand-logo">
            <svg class="icon"><use href="#ic-home"/></svg>
        </span>

        <span>
            <span class="brand-name">KostGo.</span>
            <span class="brand-sub">Resident Space</span>
        </span>
    </a>

    <nav>
        <div class="nav-label">MENU PENGHUNI</div>

        <div class="nav">

            <a href="{{ route('tenant.dashboard') }}">
                <svg class="icon"><use href="#ic-grid"/></svg>
                Beranda
            </a>

            <a href="{{ route('tenant.rooms.index') }}">
                <svg class="icon"><use href="#ic-bed"/></svg>
                Kamar
            </a>

            <a class="active" href="{{ route('tenant.profile.index') }}">
                <svg class="icon"><use href="#ic-user"/></svg>
                Profil
            </a>

            <a href="{{ route('tenant.complaints.index') }}">
                <svg class="icon"><use href="#ic-headset"/></svg>
                Aduan
            </a>

        </div>
    </nav>

    <!-- SIDEBAR TANPA TOMBOL KELUAR AKUN -->
    <div class="sidebar-bottom">

        <div class="help-box">
            <svg class="icon"><use href="#ic-headset"/></svg>
            <h3>Butuh bantuan?</h3>

            <p>
                Ada pertanyaan tentang sewa atau pembayaran?
                Hubungi pengelola melalui Layanan Admin.
            </p>
        </div>

    </div>

</aside>

<div class="main">

<!-- HEADER -->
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
    <div class="eyebrow">YOUR PERSONAL SPACE</div>

    <h1>Ruang pribadimu.</h1>

    <p>
        Semua informasi penting tentang akun,
        sewa, dan pembayaran hunianmu.
    </p>
</section>

<!-- HERO PROFILE -->
<section class="hero">

    <div class="hero-content">

        <div class="eyebrow">WELCOME HOME</div>

        <h2>Halo,<br>{{ $namaPenghuni }}.</h2>

        <p>
            Tempat yang nyaman dimulai dari pengelolaan
            hunian yang mudah. Pantau semuanya dari sini.
        </p>

        <div class="hero-tags">

            <span class="hero-tag">
                <svg class="icon"><use href="#ic-bed"/></svg>
                Kamar {{ $nomorKamar }}
            </span>

            <span class="hero-tag">
                <svg class="icon"><use href="#ic-home"/></svg>
                {{ $namaCabang }}
            </span>

            <span class="hero-tag">
                {{ $statusPenghuni === 'aktif'
                    ? 'Penghuni Aktif'
                    : 'Status: '.ucfirst($statusPenghuni ?: 'Tidak diketahui') }}
            </span>

        </div>

    </div>

    <div class="hero-photo">
        <img src="{{ $fotoKamar }}" alt="Ilustrasi kamar KostGo">
        <span class="hero-photo-label">MY RESIDENT SPACE</span>
    </div>

</section>

<!-- SUMMARY -->
<section class="summary-grid">

    <!-- KAMAR AKTIF -->
    <div class="summary-card">

        <div class="summary-top">
            <span class="summary-label">Kamar Aktif</span>

            <span class="summary-icon">
                <svg class="icon"><use href="#ic-bed"/></svg>
            </span>
        </div>

        <div class="summary-value">
            {{ $nomorKamar }}
        </div>

        <p>
            {{ $kamar->tipe_kamar ?? 'Tipe kamar belum tersedia' }}
        </p>

    </div>

    <!-- TAGIHAN BELUM DIBAYAR -->
    <div class="summary-card">

        <div class="summary-top">
            <span class="summary-label">Tagihan Belum Dibayar</span>

            <span class="summary-icon">
                <svg class="icon"><use href="#ic-wallet"/></svg>
            </span>
        </div>

        <div class="summary-value">
            Rp {{ number_format((float)$totalTagihan, 0, ',', '.') }}
        </div>

        <p>
            {{ $tagihan->count() }} tagihan belum dibayar
        </p>

    </div>

    <!-- TOTAL SUDAH DIBAYAR -->
    <div class="summary-card">

        <div class="summary-top">
            <span class="summary-label">Total Sudah Dibayar</span>

            <span class="summary-icon">
                <svg class="icon"><use href="#ic-receipt"/></svg>
            </span>
        </div>

        <div class="summary-value">
            Rp {{ number_format((float)$totalDibayar, 0, ',', '.') }}
        </div>

        <p>
            {{ $riwayatPembayaran->count() }} transaksi pembayaran tercatat
        </p>

    </div>

</section>

<!-- DATA PENGHUNI DAN SEWA -->
<section class="section">

    <div class="section-heading">
        <h2>Informasi penghuni & hunian</h2>
        <p>Detail pribadi dan sewa yang tercatat pada akun KostGo milikmu.</p>
    </div>

    <div class="info-grid">

        <!-- PROFIL PENGHUNI -->
        <article class="panel info-panel">

            <div class="panel-top">

                <span class="panel-icon">
                    <svg class="icon"><use href="#ic-user"/></svg>
                </span>

                <div>
                    <h3>Profil Penghuni</h3>
                    <p>Informasi akun dan identitasmu</p>
                </div>

            </div>

            <div class="detail-row">
                <span class="detail-label">Nama Lengkap</span>
                <strong class="detail-value">{{ $namaPenghuni }}</strong>
            </div>

            <div class="detail-row">
                <span class="detail-label">Email Akun</span>

                <strong class="detail-value">
                    {{ auth()->user()?->email ?? 'Belum tersedia' }}
                </strong>
            </div>

            <div class="detail-row">
                <span class="detail-label">Nomor HP</span>

                <strong class="detail-value">
                    {{ $penghuni->no_hp ?: 'Belum diisi' }}
                </strong>
            </div>

            <div class="detail-row">
                <span class="detail-label">Alamat Asal</span>

                <strong class="detail-value">
                    {{ $penghuni->alamat ?: 'Belum diisi' }}
                </strong>
            </div>

            <div class="detail-row">
                <span class="detail-label">Status Penghuni</span>

                <span class="detail-value">
                    <span class="status {{ $statusPenghuni === 'aktif' ? 'status-active' : 'status-inactive' }}">
                        {{ $statusPenghuni === 'aktif' ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Cabang Kost</span>
                <strong class="detail-value">{{ $namaCabang }}</strong>
            </div>

        </article>

        <!-- INFORMASI SEWA -->
        <article class="panel info-panel">

            <div class="panel-top">

                <span class="panel-icon">
                    <svg class="icon"><use href="#ic-calendar"/></svg>
                </span>

                <div>
                    <h3>Informasi Sewa</h3>
                    <p>Kamar dan masa tinggalmu</p>
                </div>

            </div>

            <div class="detail-row">
                <span class="detail-label">Nomor Kamar</span>
                <strong class="detail-value">{{ $nomorKamar }}</strong>
            </div>

            <div class="detail-row">
                <span class="detail-label">Tipe Kamar</span>

                <strong class="detail-value">
                    {{ $kamar->tipe_kamar ?? '-' }}
                </strong>
            </div>

            <div class="detail-row">
                <span class="detail-label">Harga Kamar</span>

                <strong class="detail-value">
                    Rp {{ number_format((float)($kamar->harga ?? 0), 0, ',', '.') }}
                </strong>
            </div>

            <div class="detail-row">
                <span class="detail-label">Status Kamar</span>
                <strong class="detail-value">{{ $labelStatusKamar }}</strong>
            </div>

            <div class="detail-row">
                <span class="detail-label">Tanggal Masuk</span>

                <strong class="detail-value">
                    {{ $penghuni->tanggal_masuk
                        ? \Carbon\Carbon::parse($penghuni->tanggal_masuk)
                            ->locale('id')->translatedFormat('d F Y')
                        : 'Belum ditentukan' }}
                </strong>
            </div>

            <div class="detail-row">
                <span class="detail-label">Tanggal Keluar</span>

                <strong class="detail-value">
                    {{ $penghuni->tanggal_keluar
                        ? \Carbon\Carbon::parse($penghuni->tanggal_keluar)
                            ->locale('id')->translatedFormat('d F Y')
                        : 'Belum ditentukan' }}
                </strong>
            </div>

            <div class="rent-note">

                <svg class="icon"><use href="#ic-info"/></svg>

                <span>
                    Harga kamar bukan berarti tagihan otomatis diterbitkan.
                    Jika ada ketidaksesuaian data sewa, hubungi pengelola.
                </span>

            </div>

            <a class="panel-link" href="{{ route('tenant.rooms.index') }}">
                Lihat Detail Informasi Kamar
                <svg class="icon"><use href="#ic-arrow"/></svg>
            </a>

        </article>

    </div>

</section>

<!-- KEUANGAN -->
<section class="section">

    <div class="section-heading">

        <h2>Keuangan & pembayaran</h2>

        <p>
            Pantau tagihan aktif dan transaksi
            pembayaran yang sudah tercatat.
        </p>

    </div>

    <div class="payments-grid">

        <!-- TAGIHAN BELUM DIBAYAR -->
        <article class="panel payment-panel">

            <div class="payment-heading">

                <span class="panel-icon">
                    <svg class="icon"><use href="#ic-wallet"/></svg>
                </span>

                <div>
                    <h3>Tagihan Belum Dibayar</h3>
                    <p>Tagihan yang tercatat atas akunmu</p>
                </div>

            </div>

            @if($tagihan->count() > 0)

                <div class="payment-list">

                    @foreach($tagihan as $item)

                        <div class="payment-item">

                            <div class="payment-item-top">
                                <h4>Tagihan #{{ $item->id }}</h4>

                                <span class="status status-unpaid">
                                    Belum Bayar
                                </span>
                            </div>

                            <div class="payment-amount">
                                Rp {{ number_format((float)$item->jumlah, 0, ',', '.') }}
                            </div>

                            <div class="payment-meta">

                                <span>
                                    Jatuh tempo:
                                    {{ $item->tanggal_jatuh_tempo
                                        ? \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)
                                            ->locale('id')->translatedFormat('d M Y')
                                        : '-' }}
                                </span>

                            </div>

                            @if(!empty($item->keterangan))

                                <p class="payment-description">
                                    {{ $item->keterangan }}
                                </p>

                            @endif

                        </div>

                    @endforeach

                </div>

            @else

                <div class="payment-empty">

                    <div class="empty-icon">
                        <svg class="icon"><use href="#ic-wallet"/></svg>
                    </div>

                    <div>
                        <strong>Belum ada tagihan aktif</strong>

                        <p>
                            Tidak ada tagihan belum bayar yang
                            tercatat saat ini.
                        </p>
                    </div>

                </div>

            @endif

        </article>

        <!-- RIWAYAT PEMBAYARAN -->
        <article class="panel payment-panel">

            <div class="payment-heading">

                <span class="panel-icon">
                    <svg class="icon"><use href="#ic-receipt"/></svg>
                </span>

                <div>
                    <h3>Riwayat Pembayaran</h3>
                    <p>Transaksi yang telah dicatat lunas</p>
                </div>

            </div>

            @if($riwayatPembayaran->count() > 0)

                <div class="payment-list">

                    @foreach($riwayatPembayaran as $item)

                        <div class="payment-item">

                            <div class="payment-item-top">
                                <h4>Transaksi #{{ $item->id }}</h4>

                                <span class="status status-paid">
                                    Sudah Bayar
                                </span>
                            </div>

                            <div class="payment-amount">
                                Rp {{ number_format((float)$item->jumlah, 0, ',', '.') }}
                            </div>

                            <div class="payment-meta">

                                <span>
                                    Tanggal:
                                    {{ $item->tanggal_bayar
                                        ? \Carbon\Carbon::parse($item->tanggal_bayar)
                                            ->locale('id')->translatedFormat('d M Y')
                                        : '-' }}
                                </span>

                                <span>
                                    Metode:
                                    {{ $item->metode_pembayaran ?: '-' }}
                                </span>

                            </div>

                        </div>

                    @endforeach

                </div>

                <div class="payment-footnote">
                    Bukti pembayaran PDF dapat diunduh setelah
                    fitur dokumen transaksi diaktifkan oleh pengelola.
                </div>

            @else

                <div class="payment-empty">

                    <div class="empty-icon">
                        <svg class="icon"><use href="#ic-receipt"/></svg>
                    </div>

                    <div>
                        <strong>Belum ada riwayat pembayaran</strong>

                        <p>
                            Transaksi yang telah dibayar
                            akan ditampilkan di sini.
                        </p>
                    </div>

                </div>

            @endif

        </article>

    </div>

</section>

</main>

<footer class="footer">
    &copy; {{ date('Y') }} KostGo
</footer>

</div>
</div>

<!-- NAVIGASI HP -->
<nav class="mobile-nav">

    <a href="{{ route('tenant.dashboard') }}">
        <svg class="icon"><use href="#ic-grid"/></svg>
        Beranda
    </a>

    <a href="{{ route('tenant.rooms.index') }}">
        <svg class="icon"><use href="#ic-bed"/></svg>
        Kamar
    </a>

    <a class="active" href="{{ route('tenant.profile.index') }}">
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
(function() {

    const themeKey = 'kostgo-elegant-cream-v1';
    const toggle = document.getElementById('themeToggle');
    const icon = document.getElementById('themeIcon');

    if (!toggle || !icon) return;

    function updateTheme() {

        const dark =
            document.documentElement.dataset.theme === 'dark';

        icon.setAttribute(
            'href',
            dark ? '#ic-sun' : '#ic-moon'
        );

        toggle.setAttribute(
            'aria-label',
            dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'
        );

        toggle.title = dark ? 'Mode terang' : 'Mode gelap';
    }

    toggle.addEventListener('click', function() {

        const dark =
            document.documentElement.dataset.theme === 'dark';

        const next = dark ? 'light' : 'dark';

        document.documentElement.dataset.theme = next;

        try {
            localStorage.setItem(themeKey, next);
        } catch(e) {}

        updateTheme();
    });

    updateTheme();

})();
</script>

</body>
</html>
