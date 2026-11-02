
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portal Pribadi | KostGo</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<script>
try {
    document.documentElement.dataset.theme =
        localStorage.getItem('kostgo-elegant-cream-v1') === 'dark'
        ? 'dark' : 'light';
} catch(e) {
    document.documentElement.dataset.theme = 'light';
}
</script>

<style>
/* KOSTGO - SOFT CREAM ELEGANT MODERN */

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
    --cream: #EAE0D3;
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
    --cream: #51483F;
    --shadow: 0 10px 28px rgba(0,0,0,.12);
}

* { box-sizing: border-box; }

body {
    margin: 0;
    background: var(--bg);
    color: var(--text);
    font: 14px/1.6 'DM Sans',sans-serif;
}

h1,h2,h3,p { margin: 0; }
h1,h2,h3 { font-family: 'Manrope',sans-serif; }
a { color: inherit; text-decoration: none; }
button { font: inherit; cursor: pointer; }

.icon {
    width: 20px;
    height: 20px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
    flex: none;
}

.app {
    display: grid;
    grid-template-columns: 245px minmax(0,1fr);
    min-height: 100vh;
}

.main { min-width: 0; }

/* SIDEBAR */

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
    display: grid;
    place-items: center;
    width: 44px;
    height: 44px;
    background: #E1D3C2;
    color: #544739;
    border-radius: 15px;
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

.sidebar-bottom { margin-top: auto; }

.help-box {
    padding: 19px;
    margin-bottom: 16px;
    border-radius: 18px;
    background: var(--mint);
}

.help-box .icon { color: var(--primary-dark); }
.help-box h3 { font-size: 13px; margin: 10px 0 5px; }
.help-box p { color: var(--muted); font-size: 11px; }

.logout {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
    padding: 12px;
    background: transparent;
    border: none;
    color: var(--muted);
    font-weight: 700;
    text-align: left;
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
    gap: 18px;
    margin-left: auto;
}

.theme-button {
    display: grid;
    place-items: center;
    width: 46px;
    height: 46px;
    background: var(--card);
    border: 1px solid var(--line);
    border-radius: 14px;
    color: var(--text);
}

.theme-button:hover,
.header-logout-btn:hover {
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
    font-size: 15px;
    font-weight: 600;
}

.account small {
    font-size: 12px;
    color: var(--muted);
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
    text-transform: uppercase;
}

.intro { margin-bottom: 26px; }

.intro h1 {
    margin: 8px 0;
    font-size: clamp(28px,3vw,38px);
    line-height: 1.3;
    letter-spacing: -1.4px;
}

.intro p { color: var(--muted); }

/* PROFILE HERO */

.hero {
    display: grid;
    grid-template-columns: minmax(0,1.35fr) minmax(250px,.8fr);
    min-height: 300px;
    border-radius: 24px;
    overflow: hidden;
    background: #E4D4C0;
    color: #393630;
    border: 1px solid #DFCFBC;
}

.hero-content {
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 40px;
    background: linear-gradient(
        125deg,
        #E8DCCA 0%,
        #F0E6D9 100%
    );
}

.hero-content .eyebrow { color: #74604D; }

.hero h2 {
    margin: 12px 0;
    font-size: clamp(27px,3vw,40px);
    line-height: 1.25;
    letter-spacing: -1.5px;
}

.hero p {
    max-width: 420px;
    color: #63584D;
    font-size: 13px;
}

.hero-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
    margin-top: 22px;
}

.hero-tag {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 13px;
    background: rgba(255,255,255,.65);
    border: 1px solid rgba(100,80,60,.13);
    border-radius: 25px;
    color: #594B3E;
    font-size: 11px;
    font-weight: 800;
}

.hero-tag .icon {
    width: 15px;
    height: 15px;
}

.hero-photo {
    position: relative;
    min-height: 300px;
    overflow: hidden;
    background: #E5D8C7;
}

.hero-photo img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hero-photo-label {
    position: absolute;
    z-index: 2;
    right: 18px;
    top: 18px;
    padding: 7px 13px;
    background: #FFFCF8;
    color: #655545;
    border-radius: 25px;
    font-size: 10px;
    font-weight: 800;
}

/* SUMMARY */

.summary-grid {
    display: grid;
    grid-template-columns: repeat(3,minmax(0,1fr));
    gap: 16px;
    margin-top: 18px;
}

.summary-card {
    min-height: 160px;
    padding: 22px;
    background: var(--card);
    border: 1px solid var(--line);
    border-radius: 19px;
    box-shadow: var(--shadow);
}

.summary-card:nth-child(2) {
    background: var(--mint);
}

.summary-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.summary-label {
    color: var(--muted);
    font-size: 12px;
    font-weight: 800;
}

.summary-icon {
    width: 39px;
    height: 39px;
    display: grid;
    place-items: center;
    background: var(--mint);
    color: var(--primary-dark);
    border-radius: 12px;
}

.summary-value {
    margin-top: 12px;
    font: 800 clamp(22px,2.3vw,32px)/1.3 'Manrope',sans-serif;
    letter-spacing: -.7px;
    overflow-wrap: anywhere;
}

.summary-card p {
    margin-top: 4px;
    color: var(--muted);
    font-size: 11px;
}

/* SECTIONS */

.section { margin-top: 34px; }
.section-heading { margin-bottom: 17px; }

.section-heading h2 {
    font-size: 20px;
    letter-spacing: -.6px;
}

.section-heading p {
    margin-top: 4px;
    color: var(--muted);
    font-size: 12px;
}

.info-grid,
.payments-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 18px;
}

.panel {
    min-width: 0;
    background: var(--card);
    border: 1px solid var(--line);
    border-radius: 21px;
    box-shadow: var(--shadow);
}

.info-panel { padding: 25px; }

.panel-top {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-bottom: 20px;
}

.panel-icon {
    width: 44px;
    height: 44px;
    display: grid;
    place-items: center;
    background: var(--mint);
    color: var(--primary-dark);
    border-radius: 14px;
    flex-shrink: 0;
}

.panel-top h3 { font-size: 16px; }
.panel-top p { color: var(--muted); font-size: 11px; }

.detail-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 15px;
    padding: 13px 0;
    border-bottom: 1px solid var(--line);
}

.detail-row:last-child { border-bottom: 0; }

.detail-label {
    color: var(--muted);
    font-size: 12px;
    flex: 0 0 40%;
}

.detail-value {
    min-width: 0;
    font-size: 12px;
    font-weight: 800;
    text-align: right;
    overflow-wrap: anywhere;
}

.status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 5px 11px;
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

.status-paid,
.status-active {
    color: #356B4D;
    background: #E4F1E7;
}

.status-unpaid {
    color: #926B35;
    background: #F7EBD8;
}

.status-inactive {
    color: #96534D;
    background: #F8E7E4;
}

:root[data-theme="dark"] .status-paid,
:root[data-theme="dark"] .status-active {
    color: #B0DFC0;
    background: #344F3E;
}

:root[data-theme="dark"] .status-unpaid {
    color: #F3D5A1;
    background: #594A34;
}

:root[data-theme="dark"] .status-inactive {
    color: #F4BCB4;
    background: #63413E;
}

.panel-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 20px;
    padding: 13px 16px;
    background: var(--mint);
    color: var(--primary-dark);
    border-radius: 12px;
    font-size: 12px;
    font-weight: 800;
}

.panel-link:hover { opacity: .85; }

.rent-note {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 17px;
    padding: 14px;
    background: var(--cream);
    border-radius: 12px;
    color: var(--text);
    font-size: 11px;
}

.rent-note .icon {
    width: 17px;
    height: 17px;
    margin-top: 1px;
}

/* PEMBAYARAN */

.payment-panel { overflow: hidden; }

.payment-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 22px 23px;
    border-bottom: 1px solid var(--line);
}

.payment-heading h3 { font-size: 15px; }
.payment-heading p { font-size: 11px; color: var(--muted); }

.payment-empty {
    display: flex;
    align-items: center;
    gap: 15px;
    min-height: 110px;
    padding: 25px 23px;
}

.empty-icon {
    flex: none;
    display: grid;
    place-items: center;
    width: 43px;
    height: 43px;
    background: var(--mint);
    color: var(--primary-dark);
    border-radius: 14px;
}

.payment-empty strong {
    display: block;
    font-size: 13px;
    margin-bottom: 4px;
}

.payment-empty p {
    color: var(--muted);
    font-size: 11px;
}

.payment-list {
    padding: 5px 22px;
    max-height: 420px;
    overflow-y: auto;
}

.payment-item {
    padding: 16px 0;
    border-bottom: 1px solid var(--line);
}

.payment-item:last-child { border-bottom: 0; }

.payment-item-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 10px;
}

.payment-item h4 {
    margin: 0;
    font: 800 13px 'Manrope',sans-serif;
}

.payment-amount {
    font: 800 19px 'Manrope',sans-serif;
    letter-spacing: -.4px;
    color: var(--primary-dark);
}

.payment-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 7px 16px;
    margin-top: 8px;
    color: var(--muted);
    font-size: 11px;
}

.payment-description {
    color: var(--muted);
    font-size: 11px;
    margin-top: 8px;
}

.payment-footnote {
    padding: 13px 22px;
    border-top: 1px solid var(--line);
    background: var(--mint);
    color: var(--muted);
    font-size: 11px;
}

/* DARK MODE HERO */

:root[data-theme="dark"] .brand-logo {
    background: #6A5949;
    color: #F7EBDD;
}

:root[data-theme="dark"] .hero {
    background: #51483F;
    color: #FFF5E8;
    border-color: #6B5E50;
}

:root[data-theme="dark"] .hero-content {
    background: linear-gradient(125deg,#51483F,#625448);
}

:root[data-theme="dark"] .hero p {
    color: #E8D7C5;
}

:root[data-theme="dark"] .hero-content .eyebrow {
    color: #F0D3B4;
}

:root[data-theme="dark"] .hero-tag {
    background: rgba(255,255,255,.09);
    border-color: rgba(255,255,255,.16);
    color: #FFF2E4;
}

:root[data-theme="dark"] .hero-photo-label {
    background: #F5EDE2;
    color: #40362C;
}

/* FOOTER */

.footer {
    padding: 23px;
    border-top: 1px solid var(--line);
    text-align: center;
    color: var(--muted);
    font-size: 11px;
}

.mobile-nav { display: none; }

a:focus-visible,
button:focus-visible {
    outline: 3px solid var(--primary);
    outline-offset: 3px;
}

/* RESPONSIVE */

@media(max-width:1150px) {
    .app {
        grid-template-columns: 210px minmax(0,1fr);
    }

    .content { padding: 30px 25px 55px; }
    .hero { grid-template-columns: 1.3fr .7fr; }
    .hero-content { padding: 30px; }

    .info-grid,
    .payments-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width:760px) {
    .app { display: block; }
    .sidebar { display: none; }

    .topbar {
        min-height: 70px;
        padding: 10px 12px;
    }

    .top-actions { gap: 10px; }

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

    .account small { font-size: 11px; }

    .header-logout-btn {
        padding: 9px;
        font-size: 11px;
    }

    .content { padding: 25px 16px 110px; }
    .hero { grid-template-columns: 1fr; }

    .hero-photo {
        min-height: 190px;
        max-height: 220px;
    }

    .hero-content { padding: 29px; }
    .hero h2 { font-size: 29px; }
    .summary-grid { gap: 10px; }

    .summary-card {
        padding: 15px;
        min-height: 140px;
    }

    .summary-value { font-size: 23px; }

    .summary-icon {
        width: 32px;
        height: 32px;
    }

    .mobile-nav {
        position: fixed;
        z-index: 30;
        bottom: 0;
        left: 0;
        right: 0;
        display: grid;
        grid-template-columns: repeat(4,1fr);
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

    .mobile-nav a.active { color: var(--primary-dark); }
}

@media(max-width:540px) {
    .intro h1 { font-size: 27px; }
    .summary-grid { grid-template-columns: 1fr; }
    .summary-card { min-height: 105px; }
    .info-panel { padding: 20px; }
    .detail-label { flex-basis: 42%; }
    .detail-value { max-width: 58%; }
    .payment-heading { padding: 18px; }
    .payment-empty { padding: 20px 18px; }
    .payment-list { padding: 5px 18px; }
}
</style>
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
<svg xmlns="http://www.w3.org/2000/svg" style="display:none">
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
                Overview
            </a>

            <a href="{{ route('tenant.rooms.index') }}">
                <svg class="icon"><use href="#ic-bed"/></svg>
                Informasi Kamar
            </a>

            <a class="active" href="{{ route('tenant.profile.index') }}">
                <svg class="icon"><use href="#ic-user"/></svg>
                Portal Pribadi
            </a>

            <a href="{{ route('tenant.complaints.index') }}">
                <svg class="icon"><use href="#ic-headset"/></svg>
                Layanan Admin
            </a>
        </div>
    </nav>

    <div class="sidebar-bottom">
        <div class="help-box">
            <svg class="icon"><use href="#ic-headset"/></svg>
            <h3>Butuh bantuan?</h3>
            <p>
                Ada pertanyaan tentang sewa atau pembayaran?
                Hubungi pengelola melalui Layanan Admin.
            </p>
        </div>

        @auth
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout">
                <svg class="icon"><use href="#ic-logout"/></svg>
                Keluar Akun
            </button>
        </form>
        @endauth
    </div>
</aside>

<div class="main">

<!-- HEADER -->
<header class="topbar">
    <div class="top-actions">

        <button
            id="themeToggle"
            type="button"
            class="theme-button"
            aria-label="Ganti tema">
            <svg class="icon">
                <use id="themeIcon" href="#ic-moon"/>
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

    <div class="summary-card">
        <div class="summary-top">
            <span class="summary-label">Kamar Aktif</span>
            <span class="summary-icon">
                <svg class="icon"><use href="#ic-bed"/></svg>
            </span>
        </div>
        <div class="summary-value">{{ $nomorKamar }}</div>
        <p>{{ $kamar->tipe_kamar ?? 'Tipe kamar belum tersedia' }}</p>
    </div>

    <div class="summary-card">
        <div class="summary-top">
            <span class="summary-label">Tagihan Belum Dibayar</span>
            <span class="summary-icon">
                <svg class="icon"><use href="#ic-wallet"/></svg>
            </span>
        </div>
        <div class="summary-value">
            Rp {{ number_format((float)$totalTagihan,0,',','.') }}
        </div>
        <p>{{ $tagihan->count() }} tagihan belum dibayar</p>
    </div>

    <div class="summary-card">
        <div class="summary-top">
            <span class="summary-label">Total Sudah Dibayar</span>
            <span class="summary-icon">
                <svg class="icon"><use href="#ic-receipt"/></svg>
            </span>
        </div>
        <div class="summary-value">
            Rp {{ number_format((float)$totalDibayar,0,',','.') }}
        </div>
        <p>{{ $riwayatPembayaran->count() }} transaksi pembayaran tercatat</p>
    </div>

</section>

<!-- DATA PENGHUNI DAN SEWA -->
<section class="section">
    <div class="section-heading">
        <h2>Informasi penghuni & hunian</h2>
        <p>Detail pribadi dan sewa yang tercatat pada akun KostGo milikmu.</p>
    </div>

    <div class="info-grid">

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
                    Rp {{ number_format((float)($kamar->harga ?? 0),0,',','.') }}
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
                                Rp {{ number_format((float)$item->jumlah,0,',','.') }}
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
                                Rp {{ number_format((float)$item->jumlah,0,',','.') }}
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
    &copy; {{ date('Y') }} KostGo.
    Resident Space · {{ $namaCabang }}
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

    toggle.addEventListener('click',function() {
        const dark =
            document.documentElement.dataset.theme === 'dark';

        const next = dark ? 'light' : 'dark';

        document.documentElement.dataset.theme = next;

        try {
            localStorage.setItem(themeKey,next);
        } catch(e) {}

        updateTheme();
    });

    updateTheme();
})();
</script>

</body>
</html>
