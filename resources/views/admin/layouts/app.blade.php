<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/png" href="{{ asset('assets/favicon.png') }}">

    <title>@yield('title', 'Admin KostGo')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/admin/layouts/app.css'])
    @stack('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
                        {{ auth()->user()->role === 'pemilik' ? 'Owner Overview' : 'Admin Management' }}
                    </p>

                </div>

                <button
                    type="button"
                    class="sidebar-toggle-button"
                    id="sidebarToggleButton"
                    aria-label="Perkecil sidebar"
                    aria-controls="adminSidebar"
                    aria-pressed="false"
                    title="Perkecil sidebar"
                >
                    ☰
                </button>
            </div>

            @if (auth()->user()->role === 'pemilik')
                <div class="sidebar-owner-note">
                    <strong>Mode pemantauan</strong>
                    Anda dapat melihat kondisi kost tanpa mengubah data operasional.
                </div>

                <div class="menu-group">
                    <p class="menu-label">Pantauan</p>
                    <nav class="sidebar-nav" aria-label="Pantauan properti">
                        <a
                            href="{{ route('owner.dashboard') }}"
                            class="sidebar-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}"
                        >
                            <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></svg></span>
                            <span>Ringkasan Kost</span>
                        </a>
                        <a
                            href="{{ route('admin.kamar') }}"
                            class="sidebar-link {{ request()->routeIs('admin.kamar*') ? 'active' : '' }}"
                        >
                            <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m3.5 10 8.5-7 8.5 7v10a1 1 0 0 1-1 1h-15a1 1 0 0 1-1-1z"/><path d="M9 21v-7h6v7"/></svg></span>
                            <span>Pantau Kamar</span>
                        </a>
                        <a
                            href="{{ route('admin.penghuni') }}"
                            class="sidebar-link {{ request()->routeIs('admin.penghuni') ? 'active' : '' }}"
                        >
                            <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3.5 20v-1.5a5.5 5.5 0 0 1 11 0V20z"/><path d="M16 5.5a3 3 0 0 1 0 5.8M17 14a5 5 0 0 1 3.5 4.8V20h-3"/></svg></span>
                            <span>Data Penghuni</span>
                        </a>
                        <a
                            href="{{ route('admin.penghuni.arsip') }}"
                            class="sidebar-link {{ request()->routeIs('admin.penghuni.arsip') ? 'active' : '' }}"
                        >
                            <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 8h16v12H4z"/><path d="M3 4h18v4H3z"/><path d="M9 13h6"/></svg></span>
                            <span>Arsip Penghuni</span>
                        </a>
                    </nav>
                </div>

                <div class="menu-group">
                    <p class="menu-label">Keuangan &amp; Laporan</p>
                    <nav class="sidebar-nav" aria-label="Keuangan dan laporan">
                        <a
                            href="{{ route('admin.laporan-keuangan') }}"
                            class="sidebar-link {{ request()->routeIs('admin.laporan-keuangan') ? 'active' : '' }}"
                        >
                            <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 20V10"/><path d="M10 20V4"/><path d="M16 20v-7"/><path d="M22 20V7"/><path d="M2 20h21"/></svg></span>
                            <span>Laporan Keuangan</span>
                        </a>
                        <a
                            href="{{ route('admin.pembayaran.arsip') }}"
                            class="sidebar-link {{ request()->routeIs('admin.pembayaran.arsip') ? 'active' : '' }}"
                        >
                            <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18"/><path d="M7 15h4"/></svg></span>
                            <span>Arsip Pembayaran</span>
                        </a>
                        <a
                            href="{{ route('admin.layanan-aduan') }}"
                            class="sidebar-link {{ request()->routeIs('admin.layanan-aduan') ? 'active' : '' }}"
                        >
                            <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"/></svg></span>
                            <span>Pantau Aduan</span>
                        </a>
                        <a
                            href="{{ route('owner.persetujuan-perubahan') }}"
                            class="sidebar-link {{ request()->routeIs('owner.persetujuan-perubahan*') ? 'active' : '' }}"
                        >
                            <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16.5 9"/></svg></span>
                            <span>
                                Persetujuan Perubahan
                                @if (($jumlahPersetujuanMenunggu ?? 0) > 0)
                                    <small class="sidebar-count">{{ $jumlahPersetujuanMenunggu }}</small>
                                @endif
                            </span>
                        </a>
                    </nav>
                </div>
            @else
            {{-- MENU KHUSUS ADMIN --}}
            <div class="menu-group">

                <p class="menu-label">Menu Utama</p>

                <nav class="sidebar-nav" aria-label="Menu utama">

                    {{-- DASHBOARD --}}
                    <a
                        href="{{ auth()->user()->role === 'pemilik' ? route('owner.dashboard') : route('admin.dashboard') }}"
                        class="sidebar-link {{ request()->routeIs('admin.dashboard', 'owner.dashboard') ? 'active' : '' }}"
                    >
                        <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></svg></span>
                        <span>Dashboard</span>
                    </a>

                    {{-- MANAJEMEN KAMAR --}}
                    <a
                        href="{{ url('/admin/kamar') }}"
                        class="sidebar-link {{ request()->routeIs('admin.kamar*') ? 'active' : '' }}"
                    >
                        <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m3.5 10 8.5-7 8.5 7v10a1 1 0 0 1-1 1h-15a1 1 0 0 1-1-1z"/><path d="M9 21v-7h6v7"/></svg></span>
                        <span>Manajemen Kamar</span>
                    </a>

                    {{-- DATA PENGHUNI --}}
                    <a
                        href="{{ route('admin.penghuni') }}"
                        class="sidebar-link {{ request()->routeIs('admin.penghuni') ? 'active' : '' }}"
                    >
                        <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3.5 20v-1.5a5.5 5.5 0 0 1 11 0V20z"/><path d="M16 5.5a3 3 0 0 1 0 5.8M17 14a5 5 0 0 1 3.5 4.8V20h-3"/></svg></span>
                        <span>Data Penghuni</span>
                    </a>

                    {{-- ARSIP PENGHUNI --}}
                    <a
                        href="{{ route('admin.penghuni.arsip') }}"
                        class="sidebar-link {{ request()->routeIs('admin.penghuni.arsip') ? 'active' : '' }}"
                    >
                        <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 8h16v12H4z"/><path d="M3 4h18v4H3z"/><path d="M9 13h6"/></svg></span>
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
                        <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18"/><path d="M7 15h4"/></svg></span>
                        <span>Arsip Pembayaran</span>
                    </a>

                    {{-- PENGINGAT PEMBAYARAN --}}
                    <a
                        href="{{ route('admin.pengingat-pembayaran') }}"
                        class="sidebar-link {{ request()->routeIs('admin.pengingat-pembayaran') ? 'active' : '' }}"
                    >
                        <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg></span>
                        <span>Pengingat Pembayaran</span>
                    </a>

                    {{-- LAPORAN KEUANGAN --}}
                    <a
                        href="{{ route('admin.laporan-keuangan') }}"
                        class="sidebar-link {{ request()->routeIs('admin.laporan-keuangan') ? 'active' : '' }}"
                    >
                        <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 20V10"/><path d="M10 20V4"/><path d="M16 20v-7"/><path d="M22 20V7"/><path d="M2 20h21"/></svg></span>
                        <span>Laporan Keuangan</span>
                    </a>

                    {{-- LAYANAN ADUAN --}}
                    <a
                        href="{{ route('admin.layanan-aduan') }}"
                        class="sidebar-link {{ request()->routeIs('admin.layanan-aduan') ? 'active' : '' }}"
                    >
                        <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"/></svg></span>
                        <span>Layanan Aduan</span>
                    </a>

                    {{-- NOTIFIKASI WHATSAPP --}}
                    @if (auth()->user()->role === 'admin')
                        <a
                            href="{{ route('admin.notifikasi-whatsapp') }}"
                            class="sidebar-link {{ request()->routeIs('admin.notifikasi-whatsapp') ? 'active' : '' }}"
                        >
                            <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"/><path d="M9 8.5c.3 2.7 2 4.4 4.7 4.7l1.1-1.1 2 .8-.2 2c-.1.6-.6 1-1.2 1A8.4 8.4 0 0 1 8 8.5c0-.6.4-1.1 1-1.2l2-.2.8 2-1.1 1.1"/></svg></span>
                            <span>Notifikasi WhatsApp</span>
                        </a>
                    @endif

                </nav>
            </div>
            @endif

            {{-- FOOTER SIDEBAR --}}
            <div class="sidebar-footer">
                <strong>KostGo</strong><br>
                {{ auth()->user()->role === 'pemilik' ? 'Pemantauan Properti' : 'Sistem Manajemen Kost' }}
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
            const sidebarToggleButton = document.getElementById('sidebarToggleButton');
            const layout = document.querySelector('.admin-layout');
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

            function updateSidebarToggle() {
                const collapsed = layout.classList.contains('sidebar-collapsed');
                const isMobile = window.innerWidth <= 768;
                const label = isMobile
                    ? 'Tutup menu'
                    : collapsed ? 'Perluas sidebar' : 'Perkecil sidebar';

                sidebarToggleButton.setAttribute('aria-label', label);
                sidebarToggleButton.setAttribute('title', label);
                sidebarToggleButton.setAttribute(
                    'aria-pressed',
                    String(!isMobile && collapsed)
                );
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

            sidebarToggleButton.addEventListener('click', () => {
                if (window.innerWidth <= 768) {
                    closeSidebar();
                    return;
                }

                layout.classList.toggle('sidebar-collapsed');
                updateSidebarToggle();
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
                updateSidebarToggle();
            });

            updateSidebarToggle();
        })();
    </script>

</body>
</html>