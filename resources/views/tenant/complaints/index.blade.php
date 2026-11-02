
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Layanan Admin | KostGo</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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

<style>
/* ==========================================
   KOSTGO - SOFT CREAM ELEGANT MODERN
   LAYANAN ADMIN PENGHUNI
========================================== */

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
    --accent: #655545;
    --mint: #EDE3D7;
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
    --accent: #E8D3BB;
    --mint: #51483F;
    --shadow: 0 10px 28px rgba(0,0,0,.12);
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: var(--bg);
    color: var(--text);
    font: 14px/1.6 'DM Sans', sans-serif;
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
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
    flex-shrink: 0;
}

/* LAYOUT */

.app {
    display: grid;
    grid-template-columns: 245px minmax(0,1fr);
    min-height: 100vh;
}

.main {
    min-width: 0;
}

/* SIDEBAR */

.sidebar {
    position: sticky;
    top: 0;
    display: flex;
    flex-direction: column;
    height: 100vh;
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

.brand-mark {
    width: 44px;
    height: 44px;
    display: grid;
    place-items: center;
    background: #E1D3C2;
    color: #544739;
    border-radius: 15px;
}

.brand-name {
    display: block;
    font: 800 21px 'Manrope', sans-serif;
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
    color: var(--accent);
}

.sidebar-bottom {
    margin-top: auto;
}

.help {
    padding: 19px;
    margin-bottom: 16px;
    background: var(--mint);
    border-radius: 18px;
}

.help .icon {
    color: var(--primary-dark);
}

.help h3 {
    font-size: 13px;
    margin: 9px 0 5px;
}

.help p {
    font-size: 11px;
    color: var(--muted);
}

.logout {
    display: flex;
    gap: 12px;
    align-items: center;
    width: 100%;
    padding: 12px;
    border: 0;
    background: none;
    color: var(--muted);
    font-weight: 700;
    text-align: left;
}

.logout:hover {
    color: var(--primary-dark);
}

/* HEADER */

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

.theme-btn {
    display: grid;
    place-items: center;
    width: 46px;
    height: 46px;
    background: var(--card);
    color: var(--text);
    border: 1px solid var(--line);
    border-radius: 14px;
    transition: .2s;
}

.theme-btn:hover {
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

.header-logout-btn {
    min-height: 41px;
    padding: 10px 15px;
    border: 1px solid var(--line);
    border-radius: 11px;
    background: var(--card);
    color: var(--text);
    font-size: 13px;
    white-space: nowrap;
    transition: .2s;
}

.header-logout-btn:hover {
    background: var(--mint);
    border-color: var(--primary);
}

/* CONTENT */

.content {
    max-width: 1320px;
    margin: auto;
    padding: 38px 42px 65px;
}

.eyebrow {
    color: var(--primary-dark);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
}

.intro {
    margin-bottom: 27px;
}

.intro h1 {
    margin: 8px 0;
    font-size: clamp(28px,3vw,38px);
    letter-spacing: -1.4px;
    line-height: 1.25;
}

.intro p {
    color: var(--muted);
}

/* HERO */

.hero {
    display: grid;
    grid-template-columns: minmax(0,1.45fr) minmax(220px,.7fr);
    min-height: 285px;
    overflow: hidden;
    border-radius: 24px;
    background: #E4D4C0;
    color: #393630;
    border: 1px solid #DFCFBC;
}

.hero-copy {
    padding: 38px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: flex-start;
    background: linear-gradient(
        120deg,
        #E8DCCA 0%,
        #F0E6D9 100%
    );
}

.hero .eyebrow {
    color: #74604D;
}

.hero h2 {
    margin: 12px 0 10px;
    font-size: clamp(26px,3vw,37px);
    line-height: 1.25;
    letter-spacing: -1.4px;
}

.hero p {
    max-width: 450px;
    color: #63584D;
    font-size: 13px;
}

.hero-chip {
    margin-top: 17px;
    padding: 7px 13px;
    border: 1px solid rgba(100,80,60,.16);
    border-radius: 30px;
    background: rgba(255,255,255,.55);
    color: #594B3E;
    font-size: 11px;
    font-weight: 700;
}

.hero-art {
    position: relative;
    display: grid;
    place-items: center;
    overflow: hidden;
    background: linear-gradient(
        125deg,
        #DCC5AD,
        #BEA58C
    );
}

.hero-art::before {
    content: '';
    position: absolute;
    width: 235px;
    height: 235px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.35);
    box-shadow:
        0 0 0 40px rgba(255,255,255,.07),
        0 0 0 90px rgba(255,255,255,.04);
}

.art-icon {
    position: relative;
    display: grid;
    place-items: center;
    width: 120px;
    height: 120px;
    border: 1px solid rgba(255,255,255,.5);
    border-radius: 35px;
    background: rgba(255,255,255,.3);
    color: #594B3E;
    transform: rotate(-8deg);
}

.art-icon .icon {
    width: 63px;
    height: 63px;
}

/* STATISTIK ADUAN */

.stats {
    display: grid;
    grid-template-columns: repeat(3,minmax(0,1fr));
    gap: 16px;
    margin-top: 18px;
}

.stat {
    min-height: 145px;
    padding: 22px;
    border: 1px solid var(--line);
    border-radius: 19px;
    background: var(--card);
    box-shadow: var(--shadow);
}

.stat:nth-child(2) {
    background: var(--mint);
}

.stat-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: var(--muted);
    font-size: 12px;
    font-weight: 800;
}

.stat-icon {
    display: grid;
    place-items: center;
    width: 40px;
    height: 40px;
    background: var(--mint);
    border-radius: 13px;
    color: var(--primary-dark);
}

.stat-number {
    margin-top: 7px;
    font: 800 37px/1.3 'Manrope', sans-serif;
}

.stat p {
    font-size: 11px;
    color: var(--muted);
}

/* KARTU BUAT PENGADUAN */

.action-card {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;
    margin-top: 34px;
    padding: 25px 29px;
    background: var(--card);
    border: 1px solid var(--line);
    border-radius: 20px;
    box-shadow: var(--shadow);
}

.action-card h2 {
    font-size: 19px;
    margin-bottom: 5px;
}

.action-card p {
    color: var(--muted);
    font-size: 12px;
}

.primary-link {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 13px 18px;
    border-radius: 12px;
    background: #786451;
    color: #FFFFFF;
    font-size: 12px;
    font-weight: 800;
    white-space: nowrap;
    transition: .2s;
}

.primary-link:hover {
    background: #5E4D3E;
    transform: translateY(-2px);
}

/* RIWAYAT */

.section {
    margin-top: 34px;
}

.section-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 17px;
}

.section-title h2 {
    font-size: 20px;
}

.section-title p {
    font-size: 12px;
    color: var(--muted);
}

.count {
    padding: 7px 12px;
    border-radius: 30px;
    background: var(--mint);
    color: var(--accent);
    font-size: 11px;
    font-weight: 800;
}

.history-list {
    display: grid;
    gap: 12px;
}

.history-item {
    padding: 22px 25px;
    border-radius: 18px;
    border: 1px solid var(--line);
    background: var(--card);
    box-shadow: var(--shadow);
}

.history-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
}

.history-head h3 {
    font-size: 15px;
}

.date {
    font-size: 11px;
    color: var(--muted);
    margin-top: 4px;
}

.description {
    margin-top: 12px;
    font-size: 12px;
    color: var(--muted);
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}

/* STATUS LAPORAN */

.status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 11px;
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

.status-menunggu {
    color: #926B35;
    background: #F7EBD8;
}

.status-diproses {
    color: #46658C;
    background: #E8EDF5;
}

.status-selesai {
    color: #356B4D;
    background: #E4F1E7;
}

.status-other {
    color: var(--accent);
    background: var(--mint);
}

:root[data-theme="dark"] .status-menunggu {
    background: #594A34;
    color: #F3D5A1;
}

:root[data-theme="dark"] .status-diproses {
    background: #364859;
    color: #C0D8F4;
}

:root[data-theme="dark"] .status-selesai {
    background: #344F3E;
    color: #B0DFC0;
}

/* FOTO BUKTI */

.evidence {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 13px;
    font-size: 12px;
    color: var(--accent);
    font-weight: 800;
}

.evidence:hover {
    text-decoration: underline;
}

.evidence img {
    width: 66px;
    height: 50px;
    object-fit: cover;
    border: 1px solid var(--line);
    border-radius: 9px;
}

/* EMPTY STATE */

.empty {
    display: flex;
    align-items: center;
    gap: 18px;
    padding: 26px;
    border: 1px dashed var(--line);
    border-radius: 18px;
    background: var(--card);
}

.empty-icon {
    display: grid;
    place-items: center;
    flex: none;
    width: 51px;
    height: 51px;
    background: var(--mint);
    color: var(--primary-dark);
    border-radius: 15px;
}

.empty h3 {
    font-size: 14px;
}

.empty p {
    color: var(--muted);
    font-size: 12px;
}

/* NOTIFIKASI */

.notice {
    margin-bottom: 18px;
    padding: 13px 17px;
    border-radius: 12px;
    font-size: 12px;
}

.success {
    background: #E4F1E7;
    color: #356B4D;
}

:root[data-theme="dark"] .success {
    background: #344F3E;
    color: #B0DFC0;
}

/* FOOTER */

.footer {
    padding: 23px;
    text-align: center;
    border-top: 1px solid var(--line);
    color: var(--muted);
    font-size: 11px;
}

.mobile-nav {
    display: none;
}

a:focus-visible,
button:focus-visible {
    outline: 3px solid var(--primary);
    outline-offset: 3px;
}

/* DARK MODE */

:root[data-theme="dark"] .brand-mark {
    background: #6A5949;
    color: #F7EBDD;
}

:root[data-theme="dark"] .hero {
    background: #51483F;
    color: #FFF5E8;
    border-color: #6B5E50;
}

:root[data-theme="dark"] .hero-copy {
    background: linear-gradient(
        120deg,
        #51483F,
        #625448
    );
}

:root[data-theme="dark"] .hero .eyebrow {
    color: #F0D3B4;
}

:root[data-theme="dark"] .hero p {
    color: #E8D7C5;
}

:root[data-theme="dark"] .hero-chip {
    background: rgba(255,255,255,.09);
    border-color: rgba(255,255,255,.16);
    color: #FFF2E4;
}

:root[data-theme="dark"] .hero-art {
    background: linear-gradient(
        125deg,
        #776452,
        #9D846B
    );
}

:root[data-theme="dark"] .art-icon {
    color: #FFF5E8;
    background: rgba(255,255,255,.12);
    border-color: rgba(255,255,255,.25);
}

:root[data-theme="dark"] .primary-link {
    background: #C7AD90;
    color: #302A25;
}

:root[data-theme="dark"] .primary-link:hover {
    background: #E0C9AD;
}

/* RESPONSIVE */

@media(max-width:1100px) {
    .app {
        grid-template-columns: 210px minmax(0,1fr);
    }

    .content {
        padding: 30px 25px 55px;
    }
}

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

    .theme-btn {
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

    .hero {
        grid-template-columns: 1fr;
    }

    .hero-copy {
        padding: 28px;
    }

    .hero-art {
        min-height: 110px;
    }

    .art-icon {
        width: 70px;
        height: 70px;
        border-radius: 20px;
    }

    .art-icon .icon {
        width: 38px;
        height: 38px;
    }

    .stats {
        gap: 10px;
    }

    .stat {
        padding: 15px;
        min-height: 120px;
    }

    .stat-number {
        font-size: 29px;
    }

    .stat-icon {
        width: 30px;
        height: 30px;
    }

    .mobile-nav {
        display: grid;
        grid-template-columns: repeat(4,1fr);
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        z-index: 30;
        background: var(--card);
        border-top: 1px solid var(--line);
        padding: 10px 5px max(10px,env(safe-area-inset-bottom));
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
    .stats {
        grid-template-columns: repeat(3,minmax(0,1fr));
    }

    .stat-head {
        font-size: 10px;
    }

    .stat-icon {
        display: none;
    }

    .action-card {
        flex-direction: column;
        align-items: stretch;
    }

    .primary-link {
        justify-content: center;
    }

    .history-head {
        flex-wrap: wrap;
    }
}
</style>
</head>

<body>

@php
    $namaPenghuni = $penghuni->nama ?? 'Penghuni KostGo';
    $namaCabang = $cabang->nama_cabang ?? 'Cabang KostGo';
    $nomorKamar = $kamar->nomor_kamar ?? '-';
@endphp

<!-- SVG ICONS -->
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
            Overview
        </a>

        <a href="{{ route('tenant.rooms.index') }}">
            <svg class="icon"><use href="#i-bed"/></svg>
            Informasi Kamar
        </a>

        <a href="{{ route('tenant.profile.index') }}">
            <svg class="icon"><use href="#i-user"/></svg>
            Portal Pribadi
        </a>

        <a class="active" href="{{ route('tenant.complaints.index') }}">
            <svg class="icon"><use href="#i-help"/></svg>
            Layanan Admin
        </a>

    </nav>

    <div class="sidebar-bottom">

        <div class="help">
            <svg class="icon"><use href="#i-help"/></svg>
            <h3>Butuh bantuan?</h3>
            <p>
                Laporkan kendala kamar melalui
                pusat bantuan KostGo.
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

<!-- MAIN -->
<div class="main">

    <!-- HEADER -->
    <header class="topbar">

        <div class="top-actions">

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
                <div class="eyebrow">WE'RE HERE TO HELP</div>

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

            <article class="stat">
                <div class="stat-head">
                    Menunggu
                    <span class="stat-icon">
                        <svg class="icon"><use href="#i-clock"/></svg>
                    </span>
                </div>

                <div class="stat-number">
                    {{ $jumlahMenunggu ?? 0 }}
                </div>

                <p>Belum ditangani admin</p>
            </article>

            <article class="stat">
                <div class="stat-head">
                    Diproses
                    <span class="stat-icon">
                        <svg class="icon"><use href="#i-help"/></svg>
                    </span>
                </div>

                <div class="stat-number">
                    {{ $jumlahDiproses ?? 0 }}
                </div>

                <p>Sedang dalam penanganan</p>
            </article>

            <article class="stat">
                <div class="stat-head">
                    Selesai
                    <span class="stat-icon">
                        <svg class="icon"><use href="#i-check"/></svg>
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

                <svg class="icon" style="width:17px">
                    <use href="#i-arrow"/>
                </svg>
            </a>

        </section>

        <!-- RIWAYAT -->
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
                                ['menunggu','diproses','selesai']
                            ) ? $status : 'other';
                        @endphp

                        <article class="history-item">

                            <div class="history-head">

                                <div>
                                    <h3>{{ $item->judul }}</h3>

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

                <div class="empty">
                    <span class="empty-icon">
                        <svg class="icon"><use href="#i-list"/></svg>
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

    <footer class="footer">
        &copy; {{ date('Y') }} KostGo.
        Resident Space · {{ $namaCabang }}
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
