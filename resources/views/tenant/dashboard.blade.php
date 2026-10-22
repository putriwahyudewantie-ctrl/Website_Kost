
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Beranda Penghuni | KOSTGO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        (function () {
            let mode = 'light';

            try {
                mode = localStorage.getItem('KostGo-theme-v2') || 'light';
            } catch (error) {}

            const systemDark = window.matchMedia(
                '(prefers-color-scheme: dark)'
            ).matches;

            document.documentElement.dataset.theme =
                mode === 'dark' || (mode === 'auto' && systemDark)
                    ? 'dark'
                    : 'light';
        })();
    </script>

    <style>
        :root {
            color-scheme: light;

            --bg: #f5f5f5;
            --surface: #ffffff;
            --text: #171717;
            --muted: #686868;
            --primary: #171717;
            --mint: #555;
            --border: #e5e5e5;
            --soft: #f0f0f0;
            --shadow: 0 8px 30px rgba(0, 0, 0, 0.045);
        }

        :root[data-theme="dark"] {
            color-scheme: dark;

            --bg: #242424;
            --surface: #363636;
            --text: #fff;
            --muted: #e0e0e0;
            --primary: #fff;
            --mint: #ddd;
            --border: #565656;
            --soft: #454545;
            --shadow: 0 8px 30px rgba(0, 0, 0, 0.18);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            isolation: isolate;
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', Arial, sans-serif;
            font-size: 15px;
            line-height: 1.65;
        }

        body::before {
            position: fixed;
            z-index: -1;
            inset: 0;
            background:
                linear-gradient(rgba(255, 255, 255, .69), rgba(255, 255, 255, .75)),
                url('/assets/kost-background.png') center / cover no-repeat;
            content: '';
            pointer-events: none;
        }

        :root[data-theme="dark"] body::before {
            background:
                linear-gradient(rgba(24, 24, 24, .52), rgba(24, 24, 24, .62)),
                url('/assets/kost-background.png') center / cover no-repeat;
        }

        h1, h2, h3, .brand-name, .stat-value {
            font-family: 'Manrope', sans-serif;
        }

        h1, h2, h3, p {
            margin-top: 0;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .icon {
            width: 21px;
            height: 21px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        .navbar {
            position: sticky;
            z-index: 2;
            top: 0;
            background: rgba(255, 255, 255, .82);
            border-bottom: 1px solid var(--border);
            padding: 17px max(24px, calc((100% - 1120px) / 2));
            display: flex;
            align-items: center;
            justify-content: space-between;
            -webkit-backdrop-filter: blur(16px);
            backdrop-filter: blur(16px);
        }

        :root[data-theme="dark"] .navbar {
            background: rgba(36, 36, 36, .82);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: #171717;
            border-radius: 13px;
            color: white;
        }

        .brand-name {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -0.5px;
            line-height: 1.3;
        }

        .brand-subtitle {
            color: var(--muted);
            font-size: 12px;
        }

        .theme-toggle {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            color: var(--text);
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            cursor: pointer;
        }

        .theme-toggle:hover {
            background: var(--soft);
        }

        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logout-form { margin: 0; }

        .logout-button {
            min-height: 38px;
            padding: 0 13px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--surface);
            color: var(--text);
            font: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .logout-button:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .theme-toggle:focus-visible,
        .feature-card-link:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 4px;
        }

        .container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 34px 24px 65px;
        }

        .banner {
            position: relative;
            overflow: hidden;
            background:
                linear-gradient(115deg, rgba(20, 20, 20, .84), rgba(35, 35, 35, .62)),
                url('/assets/kost-background.png') center 52% / cover;
            color: white;
            border-radius: 22px;
            padding: 48px;
            box-shadow: 0 18px 50px rgba(0, 0, 0, .16);
        }

        .banner::after {
            content: '';
            position: absolute;
            width: 260px;
            height: 260px;
            right: -100px;
            top: -110px;
            background: rgba(255, 255, 255, 0.07);
            border-radius: 50%;
            pointer-events: none;
        }

        .eyebrow {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            opacity: 0.88;
        }

        .banner h1 {
            font-size: clamp(26px, 4vw, 36px);
            line-height: 1.35;
            font-weight: 800;
            letter-spacing: -1px;
            margin: 14px 0;
            max-width: 650px;
        }

        .banner-description {
            max-width: 560px;
            font-size: 15px;
            opacity: 0.92;
        }

        .branch-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 30px;
            padding: 8px 15px;
            margin-top: 12px;
            font-size: 13px;
            font-weight: 600;
        }

        .banner-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .branch-badge .icon {
            width: 16px;
            height: 16px;
        }

        .section {
            margin-top: 35px;
        }

        .section-heading {
            margin-bottom: 18px;
        }

        .section-heading h2 {
            font-weight: 800;
            font-size: 21px;
            letter-spacing: -0.5px;
            margin: 0 0 4px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
            margin: 0;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .card {
            display: block;
            background: rgba(255, 255, 255, .84);
            border: 1px solid var(--border);
            border-radius: 17px;
            padding: 25px;
            box-shadow: var(--shadow);
            -webkit-backdrop-filter: blur(14px);
            backdrop-filter: blur(14px);
        }

        :root[data-theme="dark"] .card {
            background: rgba(41, 41, 41, .84);
        }

        .card-icon {
            width: 45px;
            height: 45px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: var(--soft);
            color: var(--primary);
            margin-bottom: 19px;
        }

        .card h3 {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .card p {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 0;
        }

        .stat-value {
            font-size: 38px;
            font-weight: 800;
            color: var(--primary);
            line-height: 1.3;
            margin: 8px 0;
        }

        .stat-filled .stat-value {
            color: var(--mint);
        }

        .stat-repair .stat-value {
            color: #d5a24c;
        }

        .feature-card {
            transition: transform .2s, border-color .2s;
        }

        .feature-card-link {
            cursor: pointer;
        }

        .feature-card-link:hover {
            transform: translateY(-4px);
            border-color: var(--primary);
        }

        .feature-card p {
            min-height: 68px;
        }

        .feature-footer {
            margin-top: 20px;
            padding-top: 14px;
            border-top: 1px solid var(--border);
            font-size: 12px;
            color: var(--muted);
        }

        .feature-card-link .feature-footer {
            color: var(--primary);
            font-weight: 700;
        }

        .announcement {
            display: flex;
            align-items: flex-start;
            gap: 17px;
            padding: 24px;
        }

        .announcement .card-icon {
            margin: 0;
        }

        .announcement h3 {
            margin: 0 0 6px;
        }

        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            border-top: 1px solid rgba(128, 128, 128, .25);
            padding: 25px;
            background: rgba(255, 255, 255, .35);
            -webkit-backdrop-filter: blur(12px);
            backdrop-filter: blur(12px);
        }

        :root[data-theme="dark"] .footer {
            background: rgba(24, 24, 24, .35);
        }

        @media (max-width: 800px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .feature-card p {
                min-height: 0;
            }

            .banner {
                padding: 32px 26px;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 22px 16px 45px;
            }

            .navbar {
                padding: 14px 16px;
            }

            .banner h1 {
                font-size: 26px;
            }

            .card {
                padding: 21px;
            }
        }
    </style>
</head>

<body>

    <!-- Kumpulan ikon garis -->
    <svg xmlns="http://www.w3.org/2000/svg" style="display:none">

        <symbol id="i-home" viewBox="0 0 24 24">
            <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/>
            <path d="M9 21v-8h6v8"/>
        </symbol>

        <symbol id="i-moon" viewBox="0 0 24 24">
            <path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/>
        </symbol>

        <symbol id="i-sun" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="4"/>
            <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/>
        </symbol>

        <symbol id="i-pin" viewBox="0 0 24 24">
            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
            <circle cx="12" cy="10" r="2.5"/>
        </symbol>

        <symbol id="i-door" viewBox="0 0 24 24">
            <path d="M5 21V4a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v17"/>
            <path d="M3 21h18M15 12h.01"/>
        </symbol>

        <symbol id="i-bed" viewBox="0 0 24 24">
            <path d="M3 18v-7m18 7v-7M3 14h18v4H3zM5 14V7h14v7M7 10h4m2 0h4"/>
        </symbol>

        <symbol id="i-tool" viewBox="0 0 24 24">
            <path d="M14.7 6.3a5 5 0 0 0-6.4 6.4L3 17.7 6.3 21l5.4-5.3a5 5 0 0 0 6.4-6.4L15 12l-3-3z"/>
        </symbol>

        <symbol id="i-headset" viewBox="0 0 24 24">
            <path d="M3 14v-3a9 9 0 0 1 18 0v3"/>
            <rect x="2" y="13" width="4" height="7" rx="2"/>
            <rect x="18" y="13" width="4" height="7" rx="2"/>
            <path d="M20 20a5 5 0 0 1-5 3h-3"/>
        </symbol>

        <symbol id="i-user" viewBox="0 0 24 24">
            <circle cx="12" cy="8" r="4"/>
            <path d="M4 21a8 8 0 0 1 16 0"/>
        </symbol>

        <symbol id="i-grid" viewBox="0 0 24 24">
            <rect x="3" y="3" width="7" height="7" rx="1"/>
            <rect x="14" y="3" width="7" height="7" rx="1"/>
            <rect x="3" y="14" width="7" height="7" rx="1"/>
            <rect x="14" y="14" width="7" height="7" rx="1"/>
        </symbol>

        <symbol id="i-bell" viewBox="0 0 24 24">
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>
        </symbol>

    </svg>

    <!-- NAVBAR -->
    <header class="navbar">

        <div class="brand">
            <div class="brand-logo">
                <svg class="icon">
                    <use href="#i-home"/>
                </svg>
            </div>

            <div>
                <div class="brand-name">KOSTGO</div>
                <div class="brand-subtitle">Portal Penghuni</div>
            </div>
        </div>

        <div class="navbar-actions">
            <button
                id="themeToggle"
                class="theme-toggle"
                type="button"
                aria-label="Ganti tema"
                title="Ganti tema"
            >
                <svg class="icon">
                    <use id="themeIcon" href="#i-moon"/>
                </svg>
            </button>
            <form class="logout-form" method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-button" type="submit">Keluar / ganti akun</button>
            </form>
        </div>

    </header>

    <main class="container">

        <!-- BANNER -->
        <section class="banner">

            <div class="eyebrow">
                PORTAL PENGHUNI KOSTGO
            </div>

            <h1>Selamat datang di hunianmu.</h1>

            <p class="banner-description">
                Semua informasi kamar dan kebutuhan
                kostmu dalam satu tempat yang nyaman.
            </p>

            <div class="banner-badges">
                <div class="branch-badge">
                    <svg class="icon">
                        <use href="#i-pin"/>
                    </svg>

                    {{ $cabang->nama_cabang }}
                </div>

                <div class="branch-badge">
                    <svg class="icon">
                        <use href="#i-bed"/>
                    </svg>

                    Kamar {{ $kamar->nomor_kamar }}
                </div>
            </div>

        </section>

        <!-- STATUS KAMAR -->
        <section class="section">

            <div class="section-heading">
                <h2>Informasi Kamar</h2>
                <p>Ringkasan ketersediaan kamar di cabangmu.</p>
            </div>

            <div class="grid">

                <div class="card">
                    <div class="card-icon">
                        <svg class="icon">
                            <use href="#i-door"/>
                        </svg>
                    </div>

                    <h3>Kamar Kosong</h3>
                    <div class="stat-value">{{ $jumlahKosong }}</div>
                    <p>Kamar tersedia untuk ditempati.</p>
                </div>

                <div class="card stat-filled">
                    <div class="card-icon">
                        <svg class="icon">
                            <use href="#i-bed"/>
                        </svg>
                    </div>

                    <h3>Kamar Terisi</h3>
                    <div class="stat-value">{{ $jumlahTerisi }}</div>
                    <p>Kamar yang sedang ditempati.</p>
                </div>

                <div class="card stat-repair">
                    <div class="card-icon">
                        <svg class="icon">
                            <use href="#i-tool"/>
                        </svg>
                    </div>

                    <h3>Dalam Perbaikan</h3>
                    <div class="stat-value">{{ $jumlahPerbaikan }}</div>
                    <p>Kamar dalam proses perawatan.</p>
                </div>

            </div>

        </section>

        <!-- LAYANAN UTAMA -->
        <section class="section">

            <div class="section-heading">
                <h2>Layanan Utama</h2>
                <p>Akses layanan yang kamu butuhkan.</p>
            </div>

            <div class="grid">

                <!-- LAYANAN ADMIN -->
                <a
                    href="{{ route('tenant.complaints.index') }}"
                    class="card feature-card feature-card-link"
                    aria-label="Buka Layanan Admin"
                >
                    <div class="card-icon">
                        <svg class="icon">
                            <use href="#i-headset"/>
                        </svg>
                    </div>

                    <h3>Layanan Admin</h3>

                    <p>
                        Sampaikan pengaduan dengan foto bukti,
                        pantau status laporan, dan dapatkan
                        bantuan pengelola.
                    </p>

                    <div class="feature-footer">
                        Buka Layanan Admin &rarr;
                    </div>
                </a>

                <!-- PORTAL PRIBADI -->
                <a
                    href="{{ route('tenant.profile.index') }}"
                    class="card feature-card feature-card-link"
                    aria-label="Buka Portal Pribadi"
                >
                    <div class="card-icon">
                        <svg class="icon">
                            <use href="#i-user"/>
                        </svg>
                    </div>

                    <h3>Portal Pribadi</h3>

                    <p>
                        Lihat profil, informasi sewa,
                        tagihan, pembayaran, dan
                        riwayat transaksi.
                    </p>

                    <div class="feature-footer">
                        Buka Portal Pribadi &rarr;
                    </div>
                </a>

                <!-- INFORMASI KAMAR -->
                <a
                    href="{{ route('tenant.rooms.index') }}"
                    class="card feature-card feature-card-link"
                    aria-label="Buka Informasi Kamar"
                >
                    <div class="card-icon">
                        <svg class="icon">
                            <use href="#i-grid"/>
                        </svg>
                    </div>

                    <h3>Informasi Kamar</h3>

                    <p>
                        Lihat detail kamar, fasilitas,
                        serta status kamar di cabangmu.
                    </p>

                    <div class="feature-footer">
                        Buka Informasi Kamar &rarr;
                    </div>
                </a>

            </div>

        </section>

        <!-- PENGUMUMAN -->
        <section class="section">

            <div class="section-heading">
                <h2>Pengumuman Kost</h2>

                <p>
                    Informasi terbaru dari pengelola cabangmu.
                </p>
            </div>

            <div class="card announcement">

                <div class="card-icon">
                    <svg class="icon">
                        <use href="#i-bell"/>
                    </svg>
                </div>

                <div>
                    <h3>Belum Ada Pengumuman</h3>

                    <p>
                        Informasi terbaru akan
                        ditampilkan di sini.
                    </p>
                </div>

            </div>

        </section>

    </main>

    <footer class="footer">
        &copy; {{ date('Y') }} KOSTGO.
        Portal Penghuni.
    </footer>

    <!-- DARK / LIGHT MODE -->
    <script>
        const themeKey = 'KostGo-theme-v2';

        const toggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');

        function getSavedTheme() {
            try {
                return localStorage.getItem(themeKey) || 'auto';
            } catch (error) {
                return 'auto';
            }
        }

        function applyTheme(mode) {
            const systemDark = window.matchMedia(
                '(prefers-color-scheme: dark)'
            ).matches;

            const isDark = mode === 'dark' ||
                (mode === 'auto' && systemDark);

            document.documentElement.dataset.theme =
                isDark ? 'dark' : 'light';

            themeIcon.setAttribute(
                'href',
                isDark ? '#i-sun' : '#i-moon'
            );

            toggle.setAttribute(
                'aria-label',
                isDark
                    ? 'Aktifkan mode terang'
                    : 'Aktifkan mode gelap'
            );

            toggle.title = isDark
                ? 'Aktifkan mode terang'
                : 'Aktifkan mode gelap';
        }

        toggle.addEventListener('click', function () {
            const isDark =
                document.documentElement.dataset.theme === 'dark';

            const nextMode = isDark ? 'light' : 'dark';

            try {
                localStorage.setItem(themeKey, nextMode);
            } catch (error) {}

            applyTheme(nextMode);
        });

        const systemTheme = window.matchMedia(
            '(prefers-color-scheme: dark)'
        );

        systemTheme.addEventListener('change', function () {
            if (getSavedTheme() === 'auto') {
                applyTheme('auto');
            }
        });

        applyTheme(getSavedTheme());
    </script>

</body>
</html>
