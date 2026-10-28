<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penghuni | KostGo</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        try {
            document.documentElement.dataset.theme =
                localStorage.getItem('KostGo-theme-v2') === 'dark'
                    ? 'dark' : 'light';
        } catch (e) {
            document.documentElement.dataset.theme = 'light';
        }
    </script>

    <style>
        :root {
            color-scheme: light;
            --bg: #f6f7f3;
            --card: #ffffff;
            --text: #19363a;
            --muted: #748984;
            --line: #e2ebe6;
            --primary: #0d766f;
            --primary-dark: #075b55;
            --mint: #e5f2eb;
            --cream: #f2eadc;
            --sidebar: #ffffff;
            --shadow: 0 12px 35px rgba(29, 64, 55, .06);
        }

        :root[data-theme="dark"] {
            color-scheme: dark;
            --bg: #101e21;
            --card: #1a2b2e;
            --text: #eaf5f0;
            --muted: #a9c1bb;
            --line: #304649;
            --primary: #7bd8c5;
            --primary-dark: #9be7d6;
            --mint: #23413c;
            --cream: #38352d;
            --sidebar: #17272a;
            --shadow: 0 12px 35px rgba(0,0,0,.16);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            line-height: 1.6;
        }

        h1, h2, h3, p { margin: 0; }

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
            grid-template-columns: 245px minmax(0, 1fr);
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--sidebar);
            border-right: 1px solid var(--line);
            padding: 30px 17px 22px;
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
            border-radius: 15px;
            background: #0d766f;
            color: white;
        }

        .brand-name {
            font-family: 'Manrope', sans-serif;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -1px;
            line-height: 1.2;
        }

        .brand-sub {
            display: block;
            color: var(--muted);
            font-size: 11px;
        }

        .nav-label {
            padding: 0 14px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.6px;
            margin-bottom: 13px;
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
            color: var(--primary-dark);
            background: var(--mint);
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .help-box {
            padding: 19px;
            border-radius: 18px;
            background: var(--mint);
            margin-bottom: 16px;
        }

        .help-box .icon {
            color: var(--primary);
        }

        .help-box h3 {
            font-size: 13px;
            margin: 10px 0 5px;
        }

        .help-box p {
            font-size: 11px;
            color: var(--muted);
        }

        .logout {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 12px;
            border: none;
            background: transparent;
            color: var(--muted);
            text-align: left;
            font-weight: 700;
        }

        .logout:hover {
            color: var(--primary);
        }

        /* TOPBAR */

        .main {
            min-width: 0;
        }

        .topbar {
            height: 84px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 42px;
            border-bottom: 1px solid var(--line);
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 12px;
        }

        .breadcrumb strong {
            color: var(--text);
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .theme-button {
            display: grid;
            place-items: center;
            width: 41px;
            height: 41px;
            background: var(--card);
            color: var(--text);
            border: 1px solid var(--line);
            border-radius: 13px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 11px;
            padding-left: 15px;
            border-left: 1px solid var(--line);
        }

        .avatar {
            display: grid;
            place-items: center;
            width: 41px;
            height: 41px;
            background: var(--mint);
            color: var(--primary-dark);
            border-radius: 14px;
            font-weight: 800;
            font-size: 16px;
        }

        .user-info strong {
            display: block;
            font-size: 12px;
        }

        .user-info small {
            display: block;
            color: var(--muted);
            font-size: 11px;
        }

        /* CONTENT */

        .content {
            max-width: 1320px;
            padding: 38px 42px 65px;
            margin: 0 auto;
        }

        .intro {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 20px;
            margin-bottom: 27px;
        }

        .eyebrow {
            color: var(--primary);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .intro h1 {
            font-size: clamp(26px, 3vw, 37px);
            line-height: 1.3;
            letter-spacing: -1.5px;
        }

        .intro p {
            color: var(--muted);
            margin-top: 7px;
        }

        .date {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 30px;
            padding: 10px 15px;
            white-space: nowrap;
            font-size: 12px;
        }

        /* HERO */

        .hero-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(260px, .85fr);
            gap: 18px;
        }

        .hero {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            min-height: 345px;
            padding: 37px;
            display: flex;
            align-items: flex-end;
            color: white;
            background: #073e41;
            border-radius: 24px;
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            z-index: -1;
            background:
                linear-gradient(
                    90deg,
                    rgba(4,40,43,.95),
                    rgba(7,64,63,.65),
                    rgba(9,69,61,.2)
                ),
                url('/assets/kost-background.png')
                center / cover no-repeat;
        }

        .hero .eyebrow {
            color: #bce8d9;
        }

        .hero h2 {
            font-size: clamp(26px, 3vw, 40px);
            line-height: 1.25;
            letter-spacing: -1.6px;
            max-width: 480px;
            margin: 10px 0;
        }

        .hero p {
            color: #dbece6;
            max-width: 480px;
        }

        .hero-button {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: white;
            color: #18423d;
            border-radius: 12px;
            padding: 12px 17px;
            font-size: 12px;
            font-weight: 800;
            margin-top: 23px;
            transition: .2s;
        }

        .hero-button:hover {
            transform: translateY(-3px);
        }

        /* KARTU HUNIAN */

        .room-card {
            display: flex;
            flex-direction: column;
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .room-image {
            position: relative;
            height: 165px;
            background:
                url('/assets/Kamar_Standar.png')
                center / cover no-repeat;
        }

        .room-label {
            position: absolute;
            top: 14px;
            right: 14px;
            padding: 6px 12px;
            border-radius: 30px;
            background: white;
            color: #125e52;
            font-size: 10px;
            font-weight: 800;
        }

        .room-body {
            padding: 23px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .room-body .eyebrow {
            margin-bottom: 5px;
        }

        .room-body h3 {
            font-size: 23px;
            letter-spacing: -.7px;
            margin-bottom: 8px;
        }

        .room-location {
            display: flex;
            align-items: center;
            gap: 7px;
            color: var(--muted);
            font-size: 12px;
        }

        .room-location svg {
            width: 16px;
        }

        .room-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid var(--line);
            color: var(--primary-dark);
            font-size: 12px;
            font-weight: 800;
        }

        /* SECTION */

        .section {
            margin-top: 34px;
        }

        .section-heading {
            margin-bottom: 17px;
        }

        .section-heading h2 {
            font-size: 19px;
            letter-spacing: -.7px;
            margin-bottom: 4px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 12px;
        }

        /* RINGKASAN KAMAR */

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 19px;
            padding: 23px;
            min-height: 168px;
            box-shadow: var(--shadow);
        }

        .stat-card:nth-child(2) {
            background: var(--mint);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .stat-title {
            color: var(--muted);
            font-size: 12px;
            font-weight: 800;
        }

        .stat-icon {
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            border-radius: 13px;
            background: var(--bg);
            color: var(--primary);
        }

        .stat-number {
            font-family: 'Manrope', sans-serif;
            font-size: 38px;
            font-weight: 800;
            line-height: 1.3;
            margin: 12px 0 2px;
        }

        .stat-card p {
            color: var(--muted);
            font-size: 11px;
        }

        /* LAYANAN UTAMA - TIGA KARTU SEJAJAR */

        .services {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .service-card {
            min-height: 230px;
            display: flex;
            flex-direction: column;
            padding: 25px;
            border-radius: 20px;
            border: 1px solid var(--line);
            background: var(--card);
            transition:
                transform .25s ease,
                border-color .25s ease,
                box-shadow .25s ease;
        }

        .service-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
            box-shadow: 0 15px 35px rgba(0,0,0,.08);
        }

        .service-card.featured {
            background: #123f43;
            color: white;
            border-color: #123f43;
        }

        .service-icon {
            display: grid;
            place-items: center;
            width: 43px;
            height: 43px;
            border-radius: 14px;
            background: var(--mint);
            color: var(--primary-dark);
            margin-bottom: 17px;
        }

        .featured .service-icon {
            background: #2c6060;
            color: #e0fff0;
        }

        .service-card h3 {
            font-size: 15px;
            margin-bottom: 7px;
        }

        .service-card p {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 18px;
        }

        .featured p {
            color: #bdd5d1;
        }

        .service-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
            padding-top: 15px;
            border-top: 1px solid var(--line);
            color: var(--primary-dark);
            font-size: 12px;
            font-weight: 800;
        }

        .featured .service-bottom {
            color: #d8fff2;
            border-color: #38656a;
        }

        /* PENGUMUMAN HORIZONTAL */

        .announcement-section {
            margin-top: 32px;
        }

        .announcement {
            display: flex;
            align-items: center;
            gap: 22px;
            min-height: 116px;
            padding: 24px 28px;
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 20px;
            box-shadow: var(--shadow);
        }

        .announcement-icon {
            width: 50px;
            height: 50px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            background: var(--mint);
            color: var(--primary);
            border-radius: 15px;
        }

        .announcement-info {
            flex: 1;
            min-width: 0;
        }

        .announcement-info h3 {
            font-size: 15px;
            margin-bottom: 5px;
        }

        .announcement-info p {
            font-size: 12px;
            color: var(--muted);
        }

        .announcement-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 13px;
            background: var(--mint);
            color: var(--primary-dark);
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--primary);
        }

        /* FOOTER */

        .footer {
            padding: 23px;
            color: var(--muted);
            border-top: 1px solid var(--line);
            text-align: center;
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

        /* RESPONSIVE */

        @media (max-width: 1100px) {
            .app {
                grid-template-columns: 210px minmax(0, 1fr);
            }

            .content {
                padding: 30px 25px 55px;
            }

            .topbar {
                padding: 0 25px;
            }

            .hero-grid {
                grid-template-columns: 1fr;
            }

            .room-card {
                display: grid;
                grid-template-columns: 38% 1fr;
            }

            .room-image {
                height: 100%;
                min-height: 200px;
            }

            .services {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .app {
                display: block;
            }

            .sidebar {
                display: none;
            }

            .topbar {
                height: 72px;
                padding: 0 18px;
            }

            .user-info {
                display: none;
            }

            .content {
                padding: 25px 16px 110px;
            }

            .date {
                display: none;
            }

            .hero {
                min-height: 310px;
                padding: 27px;
            }

            .hero h2 {
                font-size: 30px;
            }

            .stats {
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
                min-height: 140px;
            }

            .stat-number {
                font-size: 29px;
            }

            .stat-icon {
                width: 32px;
                height: 32px;
            }

            .announcement {
                padding: 20px;
            }

            .announcement-status {
                display: none;
            }

            .mobile-nav {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                z-index: 30;
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                background: var(--card);
                border-top: 1px solid var(--line);
                padding: 10px 5px max(10px, env(safe-area-inset-bottom));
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
                color: var(--primary);
            }
        }

        @media (max-width: 490px) {
            .intro h1 {
                font-size: 26px;
            }

            .room-card {
                display: block;
            }

            .room-image {
                height: 170px;
                min-height: 0;
            }

            .room-body {
                min-height: 170px;
            }

            .stats,
            .services {
                grid-template-columns: 1fr;
            }

            .stat-card {
                min-height: 110px;
            }

            .service-card {
                min-height: 185px;
            }

            .announcement {
                align-items: flex-start;
                gap: 15px;
            }

            .announcement-icon {
                width: 42px;
                height: 42px;
            }
        }
    </style>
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
@endphp

<!-- SVG ICONS -->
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

        <a class="brand" href="{{ $dashboardUrl }}">

            <div class="brand-logo">
                <svg class="icon">
                    <use href="#ic-home"/>
                </svg>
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
                    <svg class="icon">
                        <use href="#ic-grid"/>
                    </svg>
                    Overview
                </a>

                <a href="{{ route('tenant.rooms.index') }}">
                    <svg class="icon">
                        <use href="#ic-bed"/>
                    </svg>
                    Informasi Kamar
                </a>

                <a href="{{ route('tenant.profile.index') }}">
                    <svg class="icon">
                        <use href="#ic-user"/>
                    </svg>
                    Portal Pribadi
                </a>

                <a href="{{ route('tenant.complaints.index') }}">
                    <svg class="icon">
                        <use href="#ic-headset"/>
                    </svg>
                    Layanan Admin
                </a>

            </div>
        </nav>

        <div class="sidebar-bottom">

            <div class="help-box">

                <svg class="icon">
                    <use href="#ic-headset"/>
                </svg>

                <h3>Butuh bantuan?</h3>

                <p>
                    Kirim aduan atau hubungi pengelola
                    melalui Layanan Admin.
                </p>

            </div>

            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button class="logout" type="submit">
                        <svg class="icon">
                            <use href="#ic-logout"/>
                        </svg>
                        Keluar Akun
                    </button>
                </form>
            @endauth

        </div>

    </aside>

    <!-- AREA UTAMA -->
    <div class="main">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="breadcrumb">
                KostGo / <strong>Resident Overview</strong>
            </div>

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

                <div class="user-info">

                    <div class="avatar">
                        {{ mb_strtoupper(mb_substr($namaPenghuni, 0, 1)) }}
                    </div>

                    <div>
                        <strong>{{ $namaPenghuni }}</strong>
                        <small>Penghuni KostGo</small>
                    </div>

                </div>

            </div>

        </header>

        <!-- CONTENT -->
        <main class="content">

            <!-- INTRO -->
            <section class="intro">

                <div>

                    <div class="eyebrow">
                        YOUR SPACE, YOUR COMFORT
                    </div>

                    <h1>
                        Selamat datang, {{ $namaPenghuni }}.
                    </h1>

                    <p>
                        Semua hal tentang hunianmu,
                        lebih mudah dalam satu tempat.
                    </p>

                </div>

                <div class="date">
                    {{ now()->locale('id')->translatedFormat('d F Y') }}
                </div>

            </section>

            <!-- HERO DAN KAMAR -->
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
                            Cek informasi kamar, kelola
                            kebutuhanmu, dan sampaikan aduan
                            kapan pun diperlukan.
                        </p>

                        <a href="{{ route('tenant.profile.index') }}"
                           class="hero-button">

                            Lihat Portal Pribadi

                            <svg class="icon">
                                <use href="#ic-arrow"/>
                            </svg>

                        </a>

                    </div>

                </section>

                <!-- KAMAR PENGHUNI -->
                <section class="room-card">

                    <div class="room-image">

                        <span class="room-label">
                            HUNIANMU
                        </span>

                    </div>

                    <div class="room-body">

                        <div class="eyebrow">
                            CURRENT STAY
                        </div>

                        <h3>
                            Kamar {{ $nomorKamar }}
                        </h3>

                        <p class="room-location">

                            <svg class="icon">
                                <use href="#ic-pin"/>
                            </svg>

                            {{ $namaCabang }}

                        </p>

                        <a href="{{ route('tenant.rooms.index') }}"
                           class="room-bottom">

                            <span>Detail Hunian</span>

                            <svg class="icon">
                                <use href="#ic-arrow"/>
                            </svg>

                        </a>

                    </div>

                </section>

            </div>

            <!-- STATISTIK KAMAR -->
            <section class="section">

                <div class="section-heading">

                    <h2>Sekilas tentang cabangmu</h2>

                    <p>
                        Ringkasan kondisi kamar di
                        {{ $namaCabang }}.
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
                                <svg class="icon">
                                    <use href="#ic-door"/>
                                </svg>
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
                                <svg class="icon">
                                    <use href="#ic-bed"/>
                                </svg>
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
                                <svg class="icon">
                                    <use href="#ic-tool"/>
                                </svg>
                            </span>

                        </div>

                        <div class="stat-number">
                            {{ $jumlahPerbaikan ?? 0 }}
                        </div>

                        <p>Dalam proses perawatan</p>

                    </div>

                </div>

            </section>

            <!-- LAYANAN PENGHUNI -->
            <section class="section">

                <div class="section-heading">

                    <h2>Mau ke mana hari ini?</h2>

                    <p>
                        Akses kebutuhanmu tanpa harus
                        mencari-cari.
                    </p>

                </div>

                <div class="services">

                    <!-- LAYANAN ADMIN -->
                    <a href="{{ route('tenant.complaints.index') }}"
                       class="service-card featured">

                        <div class="service-icon">
                            <svg class="icon">
                                <use href="#ic-headset"/>
                            </svg>
                        </div>

                        <h3>Layanan Admin</h3>

                        <p>
                            Ada masalah di kost?
                            Sampaikan aduan dan pantau
                            tindak lanjutnya.
                        </p>

                        <div class="service-bottom">

                            <span>Buat atau Lihat Aduan</span>

                            <svg class="icon">
                                <use href="#ic-arrow"/>
                            </svg>

                        </div>

                    </a>

                    <!-- PORTAL PRIBADI -->
                    <a href="{{ route('tenant.profile.index') }}"
                       class="service-card">

                        <div class="service-icon">
                            <svg class="icon">
                                <use href="#ic-user"/>
                            </svg>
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
                    <a href="{{$isPreview ? route('preview.kamar') : route('tenant.rooms.index') }}"
                       class="service-card">

                        <div class="service-icon">
                            <svg class="icon">
                                <use href="#ic-bed"/>
                            </svg>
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

            <!-- PENGUMUMAN HORIZONTAL -->
            <section class="announcement-section">

                <div class="announcement">

                    <div class="announcement-icon">

                        <svg class="icon">
                            <use href="#ic-bell"/>
                        </svg>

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

        <!-- FOOTER -->
        <footer class="footer">
            &copy; {{ date('Y') }} KostGo.
            Made for better living.
        </footer>

    </div>

</div>

<!-- NAVIGASI HP -->
<nav class="mobile-nav">

    <a href="{{ $dashboardUrl }}" class="active">

        <svg class="icon">
            <use href="#ic-grid"/>
        </svg>

        Beranda
    </a>

    <a href="{{ route('tenant.rooms.index') }}">

        <svg class="icon">
            <use href="#ic-bed"/>
        </svg>

        Kamar
    </a>

    <a href="{{ route('tenant.profile.index') }}">

        <svg class="icon">
            <use href="#ic-user"/>
        </svg>

        Profil
    </a>

    <a href="{{ route('tenant.complaints.index') }}">

        <svg class="icon">
            <use href="#ic-headset"/>
        </svg>

        Aduan
    </a>

</nav>

<!-- DARK / LIGHT MODE -->
<script>
    (function () {

        const toggle = document.getElementById('themeToggle');
        const icon = document.getElementById('themeIcon');
        const themeKey = 'KostGo-theme-v2';

        function updateTheme() {

            const isDark =
                document.documentElement.dataset.theme === 'dark';

            icon.setAttribute(
                'href',
                isDark ? '#ic-sun' : '#ic-moon'
            );

            toggle.setAttribute(
                'aria-label',
                isDark
                    ? 'Aktifkan mode terang'
                    : 'Aktifkan mode gelap'
            );

            toggle.title = isDark
                ? 'Mode terang'
                : 'Mode gelap';
        }

        toggle.addEventListener('click', function () {

            const isDark =
                document.documentElement.dataset.theme === 'dark';

            const nextTheme = isDark ? 'light' : 'dark';

            document.documentElement.dataset.theme = nextTheme;

            try {
                localStorage.setItem(themeKey, nextTheme);
            } catch (e) {}

            updateTheme();
        });

        updateTheme();

    })();
</script>

</body>
</html>
