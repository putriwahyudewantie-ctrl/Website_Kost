<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin KostGo')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        (() => {
            try {
                const savedTheme = localStorage.getItem('kostku-theme');
                document.documentElement.dataset.theme =
                    savedTheme === 'dark' ? 'dark' : 'light';
            } catch (e) {
                document.documentElement.dataset.theme = 'light';
            }
        })();
    </script>

    <style>
        :root {
            color-scheme: light;

            --page: #F5F5F5;
            --surface: #FFFFFF;
            --surface-solid: #FFFFFF;

            --text: #171717;
            --muted: #737373;
            --line: #E5E5E5;
            --input: #FFFFFF;

            --accent: #202020;
            --accent-hover: #383838;

            --sidebar: #202020;
            --sidebar-text: #FFFFFF;
            --sidebar-muted: #BDBDBD;
            --sidebar-hover: #303030;
            --sidebar-active: #383838;

            --success-bg: #DCFCE7;
            --success-text: #166534;

            --warning-bg: #FEF3C7;
            --warning-text: #92400E;

            --danger-bg: #FEE2E2;
            --danger-text: #991B1B;

            --shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
        }

        html[data-theme="dark"] {
            color-scheme: dark;

            --page: #171816;
            --surface: #22231f;
            --surface-solid: #22231f;
            --text: #f2f0e8;
            --muted: #c0c0b7;
            --line: rgba(242, 240, 232, .15);
            --input: #292a25;
            --accent: #d8d4ca;
            --accent-hover: #eeeae0;

            --sidebar: #10110f;
            --sidebar-text: #f8f7f1;
            --sidebar-muted: #b9b9b0;
            --sidebar-hover: #292a25;
            --sidebar-active: #38392f;

            --success-bg: #203b28;
            --success-text: #b8e2b9;
            --warning-bg: #47371b;
            --warning-text: #f4d58b;
            --danger-bg: #492622;
            --danger-text: #f4b9b1;

            --shadow: 0 8px 24px rgba(0, 0, 0, .16);
        }

        * {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
            background: var(--page);
        }

        body {
            min-height: 100vh;
            margin: 0;
            background: var(--page);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
            transition: background-color .2s ease, color .2s ease;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        button,
        a {
            -webkit-tap-highlight-color: transparent;
        }

        a {
            color: inherit;
        }

        /* =====================================
           LAYOUT UTAMA
        ===================================== */

        .admin-layout {
            min-height: 100vh;
        }

        /* =====================================
           SIDEBAR
        ===================================== */

        .admin-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1000;

            display: flex;
            flex-direction: column;

            width: 256px;
            padding: 0 15px 20px;
            overflow-y: auto;

            background: var(--sidebar);
            color: var(--sidebar-text);
            border-right: 1px solid rgba(255, 255, 255, .07);

            scrollbar-width: thin;
            scrollbar-color: var(--sidebar-hover) transparent;

            transition: transform .25s ease;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;

            min-height: 76px;
            padding: 12px 8px;
            margin: 0 -15px 20px;
            padding-left: 23px;
            padding-right: 18px;

            border-bottom: 1px solid rgba(255, 255, 255, .09);
        }

        .brand-logo {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 42px;
            height: 42px;
            flex: 0 0 42px;

            color: #f8f7f1;
            background: #45463b;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 12px;

            font-size: 22px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .12);
        }

        .brand-content {
            min-width: 0;
        }

        .brand-name-row {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .brand-name {
            margin: 0;

            color: var(--sidebar-text);

            font-size: 20px;
            font-weight: 800;
            letter-spacing: -.7px;
            line-height: 1.2;
        }

        .brand-highlight {
            color: #c0c0a9;
        }

        .brand-pro {
            padding: 3px 6px;

            color: #e6e3d5;
            background: #36372f;
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 5px;

            font-size: 9px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .brand-description {
            margin: 5px 0 0;

            color: var(--sidebar-muted);

            font-size: 11px;
            line-height: 1.4;
        }

        .menu-group {
            margin-bottom: 24px;
        }

        .menu-label {
            padding: 0 12px;
            margin: 0 0 9px;

            color: var(--sidebar-muted);

            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sidebar-link {
            position: relative;

            display: flex;
            align-items: center;
            gap: 12px;

            min-height: 42px;
            padding: 10px 12px;

            color: var(--sidebar-muted);
            background: transparent;
            border: 1px solid transparent;
            border-radius: 10px;

            font-size: 13px;
            font-weight: 500;
            line-height: 1.45;
            text-decoration: none;

            transition:
                background-color .2s ease,
                color .2s ease,
                border-color .2s ease;
        }

        .sidebar-link:hover {
            color: var(--sidebar-text);
            background: var(--sidebar-hover);
        }

        .sidebar-link.active {
            color: var(--sidebar-text);
            background: var(--sidebar-active);
            border-color: rgba(255, 255, 255, .08);
            font-weight: 700;
        }

        .sidebar-link.active::before {
            position: absolute;
            top: 9px;
            bottom: 9px;
            left: -1px;

            width: 3px;
            content: "";

            background: #c0c0a9;
            border-radius: 0 4px 4px 0;
        }

        .sidebar-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            width: 21px;
            flex: 0 0 21px;

            font-size: 17px;
            line-height: 1;
        }

        .sidebar-link span:last-child {
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .sidebar-footer {
            padding: 16px 12px 0;
            margin-top: auto;

            color: var(--sidebar-muted);
            border-top: 1px solid rgba(255, 255, 255, .09);

            font-size: 11px;
            line-height: 1.7;
        }

        .sidebar-footer strong {
            color: var(--sidebar-text);
            font-size: 12px;
        }

        /* =====================================
           AREA KONTEN
        ===================================== */

        .admin-main {
            min-width: 0;
            min-height: 100vh;
            margin-left: 256px;
        }

        /* =====================================
           TOPBAR
        ===================================== */

        .admin-topbar {
            position: sticky;
            top: 0;
            z-index: 500;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;

            min-height: 66px;
            padding: 12px 28px;

            background: var(--surface);
            border-bottom: 1px solid var(--line);
            backdrop-filter: blur(12px);
        }

        .topbar-left,
        .topbar-actions,
        .account-info {
            display: flex;
            align-items: center;
        }

        .topbar-left {
            gap: 12px;
            min-width: 0;
        }

        .page-heading {
            min-width: 0;
            margin: 0;

            color: var(--text);

            font-size: 19px;
            font-weight: 800;
            letter-spacing: -.4px;
            overflow-wrap: anywhere;
        }

        .topbar-actions {
            gap: 10px;
        }

        .account-info {
            gap: 9px;
            min-width: 0;
        }

        .account-avatar {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 36px;
            height: 36px;
            flex: 0 0 36px;

            color: var(--text);
            background: var(--page);
            border: 1px solid var(--line);
            border-radius: 50%;

            font-size: 13px;
            font-weight: 800;
        }

        .account-details {
            min-width: 0;
        }

        .account-name {
            max-width: 150px;
            overflow: hidden;

            color: var(--text);

            font-size: 12px;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .account-role {
            margin-top: 3px;

            color: var(--muted);

            font-size: 10px;
            text-transform: capitalize;
        }

        /* =====================================
           TOMBOL TOPBAR
        ===================================== */

        .icon-button,
        .logout-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;

            min-height: 38px;

            color: var(--text);
            background: transparent;
            border: 1px solid var(--line);
            border-radius: 10px;

            cursor: pointer;
            text-decoration: none;

            transition: background-color .2s ease;
        }

        .icon-button {
            width: 40px;
            flex: 0 0 40px;
            font-size: 17px;
        }

        .logout-button {
            padding: 0 13px;

            color: var(--danger-text);
            background: var(--danger-bg);
            border-color: transparent;

            font-size: 12px;
            font-weight: 700;
        }

        .icon-button:hover {
            background: var(--page);
        }

        .logout-button:hover {
            filter: brightness(.97);
        }

        .mobile-menu-button {
            display: none;
        }

        /* =====================================
           KONTEN HALAMAN
        ===================================== */

        .admin-content {
            min-width: 0;
            padding: 26px 28px;
        }

        /* Warna dasar komponen umum */

        .admin-content .bg-white,
        .admin-content .bg-slate-900,
        .admin-content .bg-slate-800,
        .admin-content .bg-gray-50 {
            background-color: var(--surface) !important;
        }

        .admin-content .text-white,
        .admin-content .text-slate-900,
        .admin-content .text-slate-800,
        .admin-content .text-gray-900,
        .admin-content .text-gray-800 {
            color: var(--text) !important;
        }

        .admin-content .text-slate-400,
        .admin-content .text-slate-500,
        .admin-content .text-gray-400,
        .admin-content .text-gray-500,
        .admin-content .text-gray-600 {
            color: var(--muted) !important;
        }

        .admin-content .border-slate-800,
        .admin-content .border-slate-700,
        .admin-content .border-gray-200,
        .admin-content .border-gray-300 {
            border-color: var(--line) !important;
        }

        .admin-content input:not([type="checkbox"]):not([type="radio"]),
        .admin-content select,
        .admin-content textarea {
            max-width: 100%;

            color: var(--text);
            background-color: var(--input);
            border-color: var(--line);
        }

        .admin-content input::placeholder,
        .admin-content textarea::placeholder {
            color: var(--muted);
            opacity: .8;
        }

        .admin-content table {
            width: 100%;
            border-color: var(--line);
        }

        .admin-content th,
        .admin-content td {
            border-color: var(--line);
        }

        .admin-content .overflow-x-auto {
            max-width: 100%;
            -webkit-overflow-scrolling: touch;
        }

        /* =====================================
           OVERLAY MOBILE
        ===================================== */

        .sidebar-overlay {
            display: none;
        }

        /* =====================================
           TABLET
        ===================================== */

        @media (max-width: 1100px) {
            .admin-sidebar {
                width: 240px;
            }

            .admin-main {
                margin-left: 240px;
            }

            .admin-content {
                padding: 22px;
            }

            .admin-topbar {
                padding-right: 20px;
                padding-left: 20px;
            }
        }

        /* =====================================
           MOBILE
        ===================================== */

        @media (max-width: 768px) {
            .admin-sidebar {
                width: min(290px, 85vw);

                transform: translateX(-105%);
                box-shadow: none;
            }

            .admin-sidebar.open {
                transform: translateX(0);
                box-shadow: 12px 0 35px rgba(0, 0, 0, .25);
            }

            .admin-main {
                margin-left: 0;
            }

            .mobile-menu-button {
                display: inline-flex;
            }

            .admin-topbar {
                min-height: 62px;
                gap: 10px;
                padding: 11px 14px;
            }

            .page-heading {
                font-size: 16px;
            }

            .topbar-actions {
                gap: 7px;
            }

            .account-avatar {
                width: 33px;
                height: 33px;
                flex-basis: 33px;
            }

            .account-name {
                max-width: 100px;
                font-size: 11px;
            }

            .account-role {
                font-size: 10px;
            }

            .logout-button {
                width: 38px;
                padding: 0;
                overflow: hidden;

                font-size: 0;
            }

            .logout-button::before {
                content: "↪";
                font-size: 19px;
            }

            .admin-content {
                padding: 16px;
            }

            .sidebar-overlay.show {
                position: fixed;
                inset: 0;
                z-index: 900;

                display: block;

                background: rgba(0, 0, 0, .48);
            }
        }

        /* =====================================
           MOBILE KECIL
        ===================================== */

        @media (max-width: 420px) {
            .admin-topbar {
                padding-right: 10px;
                padding-left: 10px;
            }

            .topbar-left {
                gap: 7px;
            }

            .page-heading {
                max-width: 145px;
                font-size: 14px;
            }

            .account-details {
                display: none;
            }

            .topbar-actions {
                gap: 6px;
            }

            .icon-button {
                width: 35px;
                min-height: 35px;
                flex-basis: 35px;
            }

            .logout-button {
                width: 35px;
                min-height: 35px;
            }

            .admin-content {
                padding: 12px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>
    <div class="admin-layout">

        {{-- SIDEBAR --}}
        <aside class="admin-sidebar" id="adminSidebar">

            {{-- BRAND --}}
            <div class="sidebar-brand">

                <div class="brand-logo" aria-hidden="true">
                    <svg
                        width="23"
                        height="23"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M3 10.5 12 3l9 7.5"></path>
                        <path d="M5.5 9.5V21h13V9.5"></path>
                        <path d="M9.5 21v-7h5v7"></path>
                    </svg>
                </div>

                <div class="brand-content">

                    <div class="brand-name-row">
                        <h1 class="brand-name">
                            Kost<span class="brand-highlight">Go</span>
                        </h1>
                    </div>

                    <p class="brand-description">
                        Admin Management
                    </p>

                </div>
            </div>

            {{-- MENU UTAMA --}}
            <div class="menu-group">

                <p class="menu-label">Menu Utama</p>

                <nav class="sidebar-nav" aria-label="Menu utama">

                    {{-- DASHBOARD --}}
                    <a
                        href="{{ auth()->user()->role === 'pemilik' ? route('owner.dashboard') : route('admin.dashboard') }}"
                        class="sidebar-link {{ request()->routeIs('admin.dashboard', 'owner.dashboard') ? 'active' : '' }}"
                    >
                        <span class="sidebar-icon" aria-hidden="true">▦</span>
                        <span>Dashboard</span>
                    </a>

                    {{-- MANAJEMEN KAMAR --}}
                    <a
                        href="{{ url('/admin/kamar') }}"
                        class="sidebar-link {{ request()->routeIs('admin.kamar*') ? 'active' : '' }}"
                    >
                        <span class="sidebar-icon" aria-hidden="true">▤</span>
                        <span>Manajemen Kamar</span>
                    </a>

                    {{-- DATA PENGHUNI --}}
                    <a
                        href="{{ route('admin.penghuni') }}"
                        class="sidebar-link {{ request()->routeIs('admin.penghuni') ? 'active' : '' }}"
                    >
                        <span class="sidebar-icon" aria-hidden="true">♧</span>
                        <span>Data Penghuni</span>
                    </a>

                    {{-- ARSIP PENGHUNI --}}
                    <a
                        href="{{ route('admin.penghuni.arsip') }}"
                        class="sidebar-link {{ request()->routeIs('admin.penghuni.arsip') ? 'active' : '' }}"
                    >
                        <span class="sidebar-icon" aria-hidden="true">▣</span>
                        <span>Arsip Penghuni</span>
                    </a>

                </nav>
            </div>

            {{-- KEUANGAN DAN OPERASIONAL --}}
            <div class="menu-group">

                <p class="menu-label">Keuangan &amp; Operasional</p>

                <nav class="sidebar-nav" aria-label="Keuangan dan operasional">

                    {{-- ARSIP PEMBAYARAN --}}
                    <a
                        href="{{ route('admin.pembayaran.arsip') }}"
                        class="sidebar-link {{ request()->routeIs('admin.pembayaran.arsip') ? 'active' : '' }}"
                    >
                        <span class="sidebar-icon" aria-hidden="true">▤</span>
                        <span>Arsip Pembayaran</span>
                    </a>

                    {{-- PENGINGAT PEMBAYARAN --}}
                    <a
                        href="{{ route('admin.pengingat-pembayaran') }}"
                        class="sidebar-link {{ request()->routeIs('admin.pengingat-pembayaran') ? 'active' : '' }}"
                    >
                        <span class="sidebar-icon" aria-hidden="true">♧</span>
                        <span>Pengingat Pembayaran</span>
                    </a>

                    {{-- LAPORAN KEUANGAN --}}
                    <a
                        href="{{ route('admin.laporan-keuangan') }}"
                        class="sidebar-link {{ request()->routeIs('admin.laporan-keuangan') ? 'active' : '' }}"
                    >
                        <span class="sidebar-icon" aria-hidden="true">▥</span>
                        <span>Laporan Keuangan</span>
                    </a>

                    {{-- LAYANAN ADUAN --}}
                    <a
                        href="{{ route('admin.layanan-aduan') }}"
                        class="sidebar-link {{ request()->routeIs('admin.layanan-aduan') ? 'active' : '' }}"
                    >
                        <span class="sidebar-icon" aria-hidden="true">♧</span>
                        <span>Layanan Aduan</span>
                    </a>

                    {{-- NOTIFIKASI WHATSAPP --}}
                    @if (auth()->user()->role === 'admin')
                        <a
                            href="{{ route('admin.notifikasi-whatsapp') }}"
                            class="sidebar-link {{ request()->routeIs('admin.notifikasi-whatsapp') ? 'active' : '' }}"
                        >
                            <span class="sidebar-icon" aria-hidden="true">☏</span>
                            <span>Notifikasi WhatsApp</span>
                        </a>
                    @endif

                </nav>
            </div>

            {{-- FOOTER SIDEBAR --}}
            <div class="sidebar-footer">
                <strong>KostGo</strong><br>
                Sistem Manajemen Kost
            </div>

        </aside>

        {{-- OVERLAY MENU MOBILE --}}
        <div
            class="sidebar-overlay"
            id="sidebarOverlay"
            aria-hidden="true"
        ></div>

        {{-- AREA UTAMA --}}
        <div class="admin-main">

            {{-- HEADER --}}
            <header class="admin-topbar">

                <div class="topbar-left">

                    <button
                        type="button"
                        class="icon-button mobile-menu-button"
                        id="mobileMenuButton"
                        aria-label="Buka menu"
                        aria-controls="adminSidebar"
                        aria-expanded="false"
                    >
                        ☰
                    </button>

                    <h2 class="page-heading">
                        @yield('page-title', 'Dashboard')
                    </h2>

                </div>

                <div class="topbar-actions">

                    {{-- GANTI TEMA --}}
                    <button
                        type="button"
                        class="icon-button"
                        id="themeToggle"
                        aria-label="Ganti tema"
                        title="Ganti tema terang atau gelap"
                    >
                        <span id="themeIcon" aria-hidden="true">☾</span>
                    </button>

                    {{-- AKUN PENGGUNA --}}
                    <div class="account-info">

                        <div class="account-avatar">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        </div>

                        <div class="account-details">

                            <div class="account-name">
                                {{ auth()->user()->name }}
                            </div>

                            <div class="account-role">
                                {{ ucfirst(auth()->user()->role) }}
                            </div>

                        </div>
                    </div>

                    {{-- LOGOUT --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button
                            type="submit"
                            class="logout-button"
                        >
                            <span aria-hidden="true">⇥</span>
                            Keluar
                        </button>
                    </form>

                </div>
            </header>

            {{-- ISI HALAMAN --}}
            <main class="admin-content">
                @yield('content')
            </main>

        </div>
    </div>

    {{-- JAVASCRIPT --}}
    <script>
        (() => {
            const sidebar = document.getElementById('adminSidebar');
            const menuButton = document.getElementById('mobileMenuButton');
            const overlay = document.getElementById('sidebarOverlay');
            const themeToggle = document.getElementById('themeToggle');
            const themeIcon = document.getElementById('themeIcon');

            function setTheme(theme) {
                const selectedTheme =
                    theme === 'dark' ? 'dark' : 'light';

                document.documentElement.dataset.theme = selectedTheme;

                themeIcon.textContent =
                    selectedTheme === 'dark' ? '☀' : '☾';

                themeToggle.title =
                    selectedTheme === 'dark'
                        ? 'Ganti ke tema terang'
                        : 'Ganti ke tema gelap';

                themeToggle.setAttribute(
                    'aria-label',
                    selectedTheme === 'dark'
                        ? 'Ganti ke tema terang'
                        : 'Ganti ke tema gelap'
                );

                try {
                    localStorage.setItem(
                        'kostku-theme',
                        selectedTheme
                    );
                } catch (e) {
                    // Tema tetap berjalan jika localStorage tidak tersedia.
                }
            }

            function openSidebar() {
                sidebar.classList.add('open');
                overlay.classList.add('show');

                menuButton.setAttribute(
                    'aria-expanded',
                    'true'
                );

                document.body.style.overflow = 'hidden';
            }

            function closeSidebar() {
                sidebar.classList.remove('open');
                overlay.classList.remove('show');

                menuButton.setAttribute(
                    'aria-expanded',
                    'false'
                );

                document.body.style.overflow = '';
            }

            // Ganti tema terang dan gelap.
            themeToggle.addEventListener('click', () => {
                const currentTheme =
                    document.documentElement.dataset.theme;

                setTheme(
                    currentTheme === 'dark' ? 'light' : 'dark'
                );
            });

            // Sesuaikan ikon dengan tema tersimpan.
            setTheme(
                document.documentElement.dataset.theme
            );

            // Buka dan tutup sidebar di HP.
            menuButton.addEventListener('click', () => {
                if (sidebar.classList.contains('open')) {
                    closeSidebar();
                } else {
                    openSidebar();
                }
            });

            // Tutup jika overlay diklik.
            overlay.addEventListener('click', closeSidebar);

            // Tutup jika tombol Escape ditekan.
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeSidebar();
                }
            });

            // Tutup sidebar setelah memilih menu di HP.
            sidebar.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => {
                    if (window.innerWidth <= 768) {
                        closeSidebar();
                    }
                });
            });

            // Reset sidebar ketika ukuran layar berubah.
            window.addEventListener('resize', () => {
                if (window.innerWidth > 768) {
                    closeSidebar();
                }
            });
        })();
    </script>

</body>
</html>