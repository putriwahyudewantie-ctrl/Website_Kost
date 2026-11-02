
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Informasi Kamar | KostGo</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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

<style>
/* =========================================
   KOSTGO - ELEGANT SOFT CREAM
   INFORMASI KAMAR PENGHUNI
========================================= */

:root {
    color-scheme: light;
    --bg: #F2EDE6;
    --card: #FFFCF8;
    --sidebar: #F8F3ED;
    --text: #393630;
    --muted: #756D64;
    --line: #E4D9CC;
    --primary: #B69F85;
    --primary-dark: #655545;
    --mint: #EDE3D7;
    --soft: #EDE3D7;
    --shadow: 0 10px 28px rgba(61,50,39,.08);
}

:root[data-theme="dark"] {
    color-scheme: dark;
    --bg: #302E2B;
    --card: #403B36;
    --sidebar: #37332F;
    --text: #F4EDE4;
    --muted: #C9BBAB;
    --line: #62574B;
    --primary: #D7BFA3;
    --primary-dark: #E8D3BB;
    --mint: #51483F;
    --soft: #51483F;
    --shadow: 0 10px 28px rgba(0,0,0,.12);
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: var(--bg);
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    line-height: 1.6;
}

h1, h2, h3, p {
    margin: 0;
}

h1, h2, h3 {
    font-family: 'Manrope', sans-serif;
}

a {
    color: inherit;
    text-decoration: none;
}

button {
    font: inherit;
    cursor: pointer;
}

.icon {
    width: 20px;
    height: 20px;
    flex: none;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}

a:focus-visible,
button:focus-visible {
    outline: 3px solid var(--primary);
    outline-offset: 3px;
}

/* =========================================
   LAYOUT
========================================= */

.app {
    display: grid;
    grid-template-columns: 245px minmax(0,1fr);
    min-height: 100vh;
}

.main {
    min-width: 0;
}

/* =========================================
   SIDEBAR
========================================= */

.sidebar {
    position: sticky;
    top: 0;
    height: 100vh;
    display: flex;
    flex-direction: column;
    padding: 30px 17px 22px;
    background: var(--sidebar);
    border-right: 1px solid var(--line);
}

.brand {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 0 11px;
    margin-bottom: 55px;
}

.brand-logo {
    width: 44px;
    height: 44px;
    display: grid;
    place-items: center;
    border-radius: 15px;
    background: #E1D3C2;
    color: #544739;
}

.brand-name {
    display: block;
    font: 800 21px/1.2 'Manrope',sans-serif;
    letter-spacing: -1px;
}

.brand-sub {
    display: block;
    color: var(--muted);
    font-size: 11px;
}

.nav-label {
    padding: 0 14px;
    margin-bottom: 13px;
    color: var(--muted);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.6px;
}

.nav {
    display: grid;
    gap: 6px;
}

.nav a {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 12px 14px;
    border-radius: 12px;
    color: var(--muted);
    font-weight: 700;
    transition: .2s;
}

.nav a:hover,
.nav a.active {
    background: var(--mint);
    color: var(--primary-dark);
}

.sidebar-bottom {
    margin-top: auto;
}

.help-box {
    padding: 19px;
    margin-bottom: 16px;
    background: var(--mint);
    border-radius: 18px;
}

.help-box .icon {
    color: var(--primary-dark);
}

.help-box h3 {
    margin: 10px 0 5px;
    font-size: 13px;
}

.help-box p {
    color: var(--muted);
    font-size: 11px;
}

.logout {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    width: 100%;
    border: 0;
    background: transparent;
    color: var(--muted);
    font-weight: 700;
    text-align: left;
}

.logout:hover {
    color: var(--primary-dark);
}

/* =========================================
   HEADER
========================================= */

.topbar {
    min-height: 70px;
    padding: 10px 20px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    background: var(--card);
    border-bottom: 1px solid var(--line);
}

.top-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 18px;
    margin-left: auto;
}

.theme-button {
    width: 46px;
    height: 46px;
    display: grid;
    place-items: center;
    background: var(--card);
    border: 1px solid var(--line);
    border-radius: 14px;
    color: var(--text);
    transition: .2s;
}

.theme-button:hover {
    background: var(--mint);
}

.account {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    text-align: right;
    gap: 2px;
}

.account strong {
    display: block;
    font-size: 15px;
    font-weight: 600;
}

.account small {
    display: block;
    color: var(--muted);
    font-size: 12px;
}

.header-logout-form {
    margin: 0;
}

.header-logout-btn {
    min-height: 41px;
    padding: 10px 15px;
    border: 1px solid var(--line);
    background: var(--card);
    color: var(--text);
    border-radius: 11px;
    font-size: 13px;
    white-space: nowrap;
    transition: .2s;
}

.header-logout-btn:hover {
    background: var(--mint);
    border-color: var(--primary);
}

/* =========================================
   PAGE CONTENT
========================================= */

.content {
    max-width: 1320px;
    margin: 0 auto;
    padding: 38px 42px 65px;
}

.eyebrow {
    color: var(--primary-dark);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.intro h1 {
    margin: 8px 0;
    font-size: clamp(28px,3vw,38px);
    line-height: 1.25;
    letter-spacing: -1.4px;
}

.intro p {
    color: var(--muted);
}

.section {
    margin-top: 34px;
}

.section-heading {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 17px;
}

.section-heading h2 {
    font-size: 20px;
    letter-spacing: -.6px;
}

.section-heading p {
    margin-top: 4px;
    font-size: 12px;
    color: var(--muted);
}

/* =========================================
   FEATURED ROOM
========================================= */

.feature-layout {
    display: grid;
    grid-template-columns: minmax(0,1.35fr) minmax(300px,1fr);
    gap: 18px;
    margin-top: 27px;
}

.featured-room {
    overflow: hidden;
    border-radius: 24px;
    border: 1px solid var(--line);
    background: var(--card);
    box-shadow: var(--shadow);
}

.featured-photo {
    position: relative;
    min-height: 255px;
    background: var(--mint);
    overflow: hidden;
}

.featured-photo img {
    display: block;
    width: 100%;
    height: 255px;
    object-fit: cover;
}

.image-tag {
    position: absolute;
    top: 17px;
    left: 17px;
    padding: 7px 13px;
    border-radius: 30px;
    background: #FFFCF8;
    color: #655545;
    font-size: 11px;
    font-weight: 800;
    box-shadow: 0 3px 10px rgba(0,0,0,.06);
}

.featured-content {
    padding: 25px 27px 28px;
}

.featured-title {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 9px;
}

.featured-title h2 {
    font-size: 27px;
    letter-spacing: -.8px;
}

.featured-content > p {
    color: var(--muted);
    font-size: 13px;
}

.room-price-main {
    margin-top: 19px;
    font: 800 24px 'Manrope',sans-serif;
    letter-spacing: -.6px;
    color: var(--primary-dark);
}

.price-caption {
    display: block;
    color: var(--muted);
    font: 400 12px 'DM Sans',sans-serif;
    letter-spacing: 0;
}

/* =========================================
   DETAIL KAMAR PRIBADI
========================================= */

.details-panel {
    padding: 28px;
    border: 1px solid var(--line);
    border-radius: 24px;
    background: var(--card);
    box-shadow: var(--shadow);
    display: flex;
    flex-direction: column;
}

.details-panel h2 {
    margin: 8px 0 7px;
    font-size: 22px;
    letter-spacing: -.5px;
}

.details-panel > p {
    color: var(--muted);
    font-size: 12px;
}

.detail-list {
    display: grid;
    margin-top: 20px;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 13px 0;
    border-bottom: 1px solid var(--line);
}

.detail-row span {
    color: var(--muted);
    font-size: 12px;
}

.detail-row strong {
    text-align: right;
    font-size: 12px;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.room-note {
    margin-top: 18px;
    padding: 13px 15px;
    border-radius: 12px;
    background: var(--mint);
    color: var(--text);
    font-size: 12px;
}

/* =========================================
   STATUS KAMAR
   WARNA STATUS TETAP MUDAH DIBEDAKAN
========================================= */

.status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 12px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

.status::before {
    content: '';
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
}

.status-tersedia {
    background: #E4F1E7;
    color: #356B4D;
}

.status-terisi {
    background: #E8EDF5;
    color: #46658C;
}

.status-perbaikan {
    background: #F7EBD8;
    color: #926B35;
}

.status-unknown {
    background: var(--mint);
    color: var(--primary-dark);
}

:root[data-theme="dark"] .status-tersedia {
    background: #344F3E;
    color: #B0DFC0;
}

:root[data-theme="dark"] .status-terisi {
    background: #364859;
    color: #C0D8F4;
}

:root[data-theme="dark"] .status-perbaikan {
    background: #594A34;
    color: #F3D5A1;
}

/* =========================================
   STATISTIK
========================================= */

.stats {
    display: grid;
    grid-template-columns: repeat(3,minmax(0,1fr));
    gap: 16px;
}

.stat {
    min-height: 140px;
    padding: 22px;
    border: 1px solid var(--line);
    border-radius: 19px;
    background: var(--card);
    box-shadow: var(--shadow);
}

.stat:nth-child(2) {
    background: var(--mint);
}

.stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

.stat-title {
    color: var(--muted);
    font-size: 12px;
    font-weight: 800;
}

.stat-icon {
    width: 39px;
    height: 39px;
    display: grid;
    place-items: center;
    border-radius: 12px;
    background: var(--soft);
    color: var(--primary-dark);
}

.stat-number {
    margin-top: 9px;
    font: 800 34px 'Manrope',sans-serif;
    line-height: 1.2;
}

.stat p {
    color: var(--muted);
    font-size: 11px;
}

/* =========================================
   FILTER KAMAR
========================================= */

.filter-group {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.filter-btn {
    padding: 9px 15px;
    border: 1px solid var(--line);
    border-radius: 30px;
    background: var(--card);
    color: var(--muted);
    font-size: 12px;
    font-weight: 800;
    transition: .2s;
}

.filter-btn:hover {
    border-color: var(--primary);
    color: var(--primary-dark);
}

.filter-btn.active {
    color: var(--primary-dark);
    background: var(--mint);
    border-color: var(--primary);
}

/* =========================================
   DAFTAR KAMAR
========================================= */

.rooms-grid {
    display: grid;
    grid-template-columns: repeat(3,minmax(0,1fr));
    gap: 17px;
}

.listing-card {
    overflow: hidden;
    min-width: 0;
    background: var(--card);
    border: 1px solid var(--line);
    border-radius: 19px;
    box-shadow: var(--shadow);
    transition: transform .2s, border-color .2s;
}

.listing-card:hover {
    transform: translateY(-4px);
    border-color: var(--primary);
}

.listing-card[hidden] {
    display: none !important;
}

.listing-image {
    height: 155px;
    background: var(--mint);
    overflow: hidden;
    position: relative;
}

.listing-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.listing-image .status {
    position: absolute;
    right: 12px;
    top: 12px;
}

.listing-body {
    padding: 20px;
}

.listing-title {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.listing-title h3 {
    font-size: 19px;
}

.own-room {
    color: var(--primary-dark);
    background: var(--mint);
    padding: 4px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
}

.listing-type {
    margin-top: 4px;
    color: var(--muted);
    font-size: 12px;
}

.listing-footer {
    margin-top: 20px;
    padding-top: 13px;
    border-top: 1px solid var(--line);
}

.listing-price {
    font: 800 17px 'Manrope',sans-serif;
    color: var(--primary-dark);
}

.listing-caption {
    color: var(--muted);
    font-size: 11px;
}

.empty {
    display: none;
    padding: 30px;
    text-align: center;
    color: var(--muted);
    background: var(--card);
    border: 1px dashed var(--line);
    border-radius: 18px;
}

/* =========================================
   FOOTER
========================================= */

.footer {
    text-align: center;
    padding: 25px;
    border-top: 1px solid var(--line);
    color: var(--muted);
    font-size: 11px;
}

.mobile-nav {
    display: none;
}

/* =========================================
   DARK MODE DETAIL
========================================= */

:root[data-theme="dark"] .brand-logo {
    background: #6A5949;
    color: #F7EBDD;
}

:root[data-theme="dark"] .image-tag {
    background: #F5EDE2;
    color: #40362C;
}

/* =========================================
   RESPONSIVE TABLET
========================================= */

@media(max-width:1150px) {
    .app {
        grid-template-columns: 210px minmax(0,1fr);
    }

    .content {
        padding: 30px 25px 55px;
    }

    .feature-layout {
        grid-template-columns: 1fr;
    }

    .rooms-grid {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }
}

/* =========================================
   RESPONSIVE MOBILE
========================================= */

@media(max-width:760px) {
    .app {
        display: block;
    }

    .sidebar {
        display: none;
    }

    .topbar {
        min-height: 70px;
        padding: 10px 12px;
    }

    .top-actions {
        gap: 10px;
    }

    .theme-button {
        width: 40px;
        height: 40px;
    }

    .account strong {
        font-size: 12px;
        max-width: 105px;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .account small {
        font-size: 11px;
    }

    .header-logout-btn {
        padding: 9px;
        font-size: 11px;
    }

    .content {
        padding: 25px 16px 110px;
    }

    .featured-photo,
    .featured-photo img {
        height: 225px;
        min-height: 0;
    }

    .stats {
        gap: 10px;
    }

    .stat {
        padding: 15px;
        min-height: 120px;
    }

    .stat-number {
        font-size: 28px;
    }

    .stat-icon {
        width: 31px;
        height: 31px;
    }

    .mobile-nav {
        display: grid;
        grid-template-columns: repeat(4,1fr);
        position: fixed;
        z-index: 30;
        left: 0;
        right: 0;
        bottom: 0;
        padding: 10px 5px max(10px,env(safe-area-inset-bottom));
        background: var(--card);
        border-top: 1px solid var(--line);
    }

    .mobile-nav a {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        color: var(--muted);
        font-size: 10px;
        font-weight: 700;
    }

    .mobile-nav a.active {
        color: var(--primary-dark);
    }
}

@media(max-width:520px) {
    .intro h1 {
        font-size: 27px;
    }

    .featured-title {
        align-items: flex-start;
        flex-direction: column;
    }

    .featured-content,
    .details-panel {
        padding: 21px;
    }

    .stats,
    .rooms-grid {
        grid-template-columns: 1fr;
    }

    .listing-image {
        height: 190px;
    }
}
</style>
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

<svg xmlns="http://www.w3.org/2000/svg" style="display:none">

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
                Overview
            </a>

            <a class="active" href="{{ $kamarUrl }}">
                <svg class="icon"><use href="#i-bed"/></svg>
                Informasi Kamar
            </a>

            <a href="{{ route('tenant.profile.index') }}">
                <svg class="icon"><use href="#i-user"/></svg>
                Portal Pribadi
            </a>

            <a href="{{ route('tenant.complaints.index') }}">
                <svg class="icon"><use href="#i-headset"/></svg>
                Layanan Admin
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

        &copy; {{ date('Y') }} KostGo.
        Resident Space · {{ $namaCabang }}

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
