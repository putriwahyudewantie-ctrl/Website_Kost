<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0d1425">
    <meta name="description" content="Kelola bisnis kost lebih rapi dengan KostGo. Pantau kamar, tagihan, pembayaran, dan laporan dalam satu tempat.">
    <title>KostGo | Sistem Kasir &amp; Kost Modern</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: dark;
            --page: #070a1b;
            --header: #0e1627;
            --surface: #151f32;
            --surface-hover: #1c2940;
            --text: #f8f9ff;
            --muted: #a8b1c7;
            --subtle: #8490aa;
            --line: rgba(168, 181, 211, .16);
            --purple: #6448f5;
            --green: #19b99a;
        }

        :root[data-theme="light"] {
            color-scheme: light;
            --page: #f6f7fc;
            --header: #fff;
            --surface: #fff;
            --surface-hover: #f0efff;
            --text: #182039;
            --muted: #59647c;
            --subtle: #76819a;
            --line: rgba(39, 49, 77, .14);
            --purple: #5942e8;
            --green: #138c77;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            min-width: 320px;
            margin: 0;
            background: var(--page);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }
        button { color: inherit; font: inherit; }
        a:focus-visible, button:focus-visible, summary:focus-visible {
            outline: 3px solid #9a8cff;
            outline-offset: 4px;
        }
        .site-header {
            position: sticky;
            z-index: 5;
            top: 0;
            height: 84px;
            border-bottom: 1px solid var(--line);
            background: var(--header);
        }
        .header-inner {
            width: min(100% - 48px, 1276px);
            height: 100%;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
        }
        .brand {
            display: inline-flex;
            flex: 0 0 auto;
            align-items: center;
            gap: 12px;
            font-family: Manrope, sans-serif;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -.9px;
        }
        .brand-mark {
            width: 47px;
            height: 47px;
            display: grid;
            place-items: center;
            border-radius: 16px;
            background: linear-gradient(145deg, #a23af3, #563ce8);
            box-shadow: 0 7px 22px rgba(103, 63, 238, .35);
        }
        .brand-mark svg { width: 24px; height: 24px; }
        .brand-caption {
            display: block;
            margin-top: -3px;
            color: var(--subtle);
            font-family: 'DM Sans', sans-serif;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 0;
        }
        .main-nav {
            display: flex;
            align-items: center;
            gap: 32px;
            color: var(--muted);
            font-size: 15px;
            font-weight: 600;
        }
        .main-nav a:hover { color: var(--text); }
        .header-actions { display: flex; align-items: center; gap: 12px; }
        .theme-toggle, .login-button, .register-button {
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--line);
            border-radius: 14px;
        }
        .theme-toggle {
            width: 42px;
            background: transparent;
            color: var(--muted);
            cursor: pointer;
        }
        .theme-toggle svg { width: 19px; height: 19px; }
        .login-button {
            gap: 9px;
            padding: 0 19px;
            border-color: transparent;
            background: linear-gradient(135deg, #6246ef, #5142e9);
            box-shadow: 0 5px 14px rgba(83, 65, 229, .26);
            color: #fff;
            font-weight: 700;
        }
        .login-button svg { width: 17px; height: 17px; }
        .register-button {
            padding: 0 16px;
            border-color: var(--line);
            background: transparent;
            color: var(--text);
            font-weight: 700;
        }
        .register-button:hover {
            border-color: rgba(137, 120, 255, .55);
            background: var(--surface-hover);
        }
        .hero {
            min-height: 600px;
            padding: 48px 24px 30px;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 50% 34%, rgba(120, 42, 141, .23), transparent 47%),
                var(--page);
            text-align: center;
        }
        .hero-content { width: min(100%, 880px); margin: 0 auto; }
        .hero h1 {
            margin: 0 auto 22px;
            font-family: Manrope, sans-serif;
            font-size: clamp(42px, 5.2vw, 66px);
            font-weight: 800;
            letter-spacing: -3.7px;
            line-height: .99;
        }
        .hero h1 span {
            display: block;
            padding-top: 4px;
            background: linear-gradient(95deg, #8585ff 8%, #c473df 88%);
            background-clip: text;
            color: transparent;
            -webkit-background-clip: text;
        }
        .hero-copy {
            max-width: 800px;
            margin: 0 auto;
            color: var(--muted);
            font-size: 18px;
            line-height: 1.6;
        }
        .benefits {
            margin: 24px 0 46px;
            padding: 0;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 14px 26px;
            color: var(--subtle);
            font-size: 13px;
            list-style: none;
        }
        .benefits li { display: inline-flex; align-items: center; gap: 7px; }
        .benefits svg { width: 17px; height: 17px; color: var(--green); }
        .preview-nav {
            width: min(100%, 600px);
            min-height: 72px;
            margin: 0 auto;
            padding: 9px;
            display: flex;
            align-items: center;
            justify-content: space-around;
            gap: 4px;
            border: 1px solid rgba(168, 181, 211, .05);
            border-radius: 19px;
            background: var(--surface);
            box-shadow: 0 18px 55px rgba(0, 0, 0, .2);
        }
        .preview-nav a {
            min-height: 48px;
            padding: 0 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: 13px;
            color: var(--subtle);
            font-size: 14px;
            font-weight: 600;
        }
        .preview-nav a:first-child {
            background: var(--surface-hover);
            color: #9998ff;
        }
        .preview-nav svg { width: 17px; height: 17px; flex: 0 0 auto; }
        .section {
            padding: 88px 24px;
            border-top: 1px solid var(--line);
            scroll-margin-top: 84px;
        }
        .section-inner { width: min(100%, 1040px); margin: 0 auto; }
        .section-kicker {
            margin: 0 0 12px;
            color: #a18cff;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-align: center;
            text-transform: uppercase;
        }
        .section h2 {
            margin: 0 0 34px;
            font-family: Manrope, sans-serif;
            font-size: clamp(30px, 4vw, 42px);
            letter-spacing: -1.5px;
            text-align: center;
        }
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }
        .feature-card {
            padding: 24px;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: var(--surface);
        }
        .feature-icon {
            width: 42px;
            height: 42px;
            margin-bottom: 16px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: rgba(111, 85, 244, .16);
            color: #a18cff;
        }
        .feature-icon svg { width: 21px; height: 21px; }
        .feature-card h3 { margin: 0 0 9px; font-size: 17px; }
        .feature-card p { margin: 0; color: var(--muted); font-size: 14px; line-height: 1.6; }
        .testimonial {
            max-width: 740px;
            margin: 0 auto;
            color: var(--muted);
            font-size: 19px;
            line-height: 1.7;
            text-align: center;
        }
        .testimonial strong { display: block; margin-top: 18px; color: var(--text); font-size: 14px; }
        .faq-list { width: min(100%, 760px); margin: 0 auto; }
        .faq-list details { padding: 19px 0; border-bottom: 1px solid var(--line); }
        .faq-list summary { cursor: pointer; font-weight: 700; }
        .faq-list p { margin: 12px 0 0; color: var(--muted); line-height: 1.6; }
        .site-footer {
            padding: 24px;
            border-top: 1px solid var(--line);
            color: var(--subtle);
            font-size: 13px;
            text-align: center;
        }
        :root[data-theme="light"] .hero { background: radial-gradient(ellipse at 50% 34%, rgba(177, 132, 246, .2), transparent 47%), var(--page); }

        @media (max-width: 760px) {
            .site-header { height: 72px; }
            .header-inner { width: min(100% - 32px, 1276px); gap: 12px; }
            .brand { gap: 9px; font-size: 19px; }
            .brand-mark { width: 41px; height: 41px; border-radius: 14px; }
            .brand-caption { font-size: 9px; }
            .main-nav { display: none; }
            .header-actions { margin-left: auto; }
            .login-button { min-height: 40px; padding: 0 13px; }
            .hero { min-height: 560px; padding: 72px 20px 38px; }
            .hero h1 { max-width: 640px; font-size: clamp(41px, 8vw, 58px); letter-spacing: -2.7px; }
            .hero-copy { font-size: 16px; }
            .benefits { margin-bottom: 38px; gap: 12px 18px; }
            .preview-nav { min-height: auto; flex-wrap: wrap; justify-content: center; }
            .preview-nav a { min-height: 43px; padding: 0 9px; font-size: 12px; }
            .section { padding: 68px 20px; scroll-margin-top: 72px; }
            .feature-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 420px) {
            .header-inner { width: calc(100% - 24px); }
            .brand-caption { display: none; }
            .header-actions { gap: 7px; }
            .theme-toggle { width: 39px; min-height: 39px; }
            .hero { padding-top: 62px; }
            .hero h1 { font-size: 40px; letter-spacing: -2.3px; }
            .benefits { align-items: flex-start; flex-direction: column; width: fit-content; margin-right: auto; margin-left: auto; }
            .preview-nav { border-radius: 15px; }
            .preview-nav a { flex: 1 1 42%; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="#home" aria-label="KostGo, ke halaman utama">
                <span class="brand-mark">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/><path d="M9 21v-8h6v8"/>
                    </svg>
                </span>
                <span>KostGo<span class="brand-caption">Sistem Kasir &amp; Kost Modern</span></span>
            </a>
            <nav class="main-nav" aria-label="Navigasi utama">
                <a href="#home">Home</a>
                <a href="#cara-kerja">Cara Kerja</a>
                <a href="#testimoni">Testimoni</a>
                <a href="#faq">FAQ</a>
            </nav>
            <div class="header-actions">
                <button class="theme-toggle" id="themeToggle" type="button" aria-label="Aktifkan mode terang" title="Aktifkan mode terang">
                    <svg id="themeIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/>
                    </svg>
                </button>
                <a class="register-button" href="{{ route('register') }}">Daftar</a>
                <a class="login-button" href="{{ route('login') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
                    </svg>
                    Login
                </a>
            </div>
        </div>
    </header>

    <main>
        <section class="hero" id="home">
            <div class="hero-content">
                <h1>Kelola Bisnis Kost Lebih Rapi,<span>Tagihan Lancar Tanpa Ribet Nagih</span></h1>
                <p class="hero-copy">Software kasir dan manajemen kos-kosan terlengkap. Pantau status kamar real-time, buat tagihan bulanan + meteran listrik otomatis, cetak kuitansi QRIS, dan kirim pengingat WhatsApp tanpa simpan nomor.</p>
                <ul class="benefits" aria-label="Keuntungan KostGo">
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg>Gratis untuk s/d 5 kamar</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg>Tanpa install aplikasi</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg>Export PDF &amp; Laporan Excel</li>
                </ul>
                <nav class="preview-nav" aria-label="Fitur KostGo">
                    <a href="#status-kamar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 20V6m0 11h18M7 17v-6h11a3 3 0 0 1 3 3v3M7 11V8h8a3 3 0 0 1 3 3"/></svg>Status Kamar</a>
                    <a href="#cara-kerja"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="3" width="12" height="18" rx="2"/><path d="M9 7h6M9 11h1m4 0h1m-6 4h1m4 0h1"/></svg>Kasir &amp; Kwitansi</a>
                    <a href="#cara-kerja"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 3.9a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"/></svg>Notifikasi WA</a>
                    <a href="#cara-kerja"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18M7 14l4-4 4 3 6-7"/><path d="M16 6h5v5"/></svg>Laporan Finansial</a>
                </nav>
            </div>
        </section>

        <section class="section" id="cara-kerja">
            <div class="section-inner">
                <p class="section-kicker">Semua lebih praktis</p>
                <h2 id="status-kamar">Operasional kost dalam satu tempat</h2>
                <div class="feature-grid">
                    <article class="feature-card">
                        <span class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 20V6m0 11h18M7 17v-6h11a3 3 0 0 1 3 3v3M7 11V8h8a3 3 0 0 1 3 3"/></svg></span>
                        <h3>Pantau status kamar</h3>
                        <p>Lihat kamar tersedia dan terisi secara real-time agar pengelolaan hunian lebih tertata.</p>
                    </article>
                    <article class="feature-card">
                        <span class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="3" width="12" height="18" rx="2"/><path d="M9 7h6M9 11h1m4 0h1m-6 4h1m4 0h1"/></svg></span>
                        <h3>Tagihan dan kuitansi</h3>
                        <p>Catat pembayaran dengan rapi, termasuk tagihan bulanan dan pemakaian meteran listrik.</p>
                    </article>
                    <article class="feature-card">
                        <span class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18M7 14l4-4 4 3 6-7"/><path d="M16 6h5v5"/></svg></span>
                        <h3>Laporan lebih jelas</h3>
                        <p>Gunakan ringkasan finansial dan ekspor laporan PDF atau Excel untuk memudahkan pencatatan.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="section" id="testimoni">
            <div class="section-inner">
                <p class="section-kicker">Cerita pengguna</p>
                <h2>Kelola kost dengan lebih tenang</h2>
                <p class="testimonial">“Informasi kamar dan pembayaran jadi lebih mudah dipantau. Tidak perlu lagi mencari catatan tagihan satu per satu.”<strong>Pengelola Kost</strong></p>
            </div>
        </section>

        <section class="section" id="faq">
            <div class="section-inner">
                <p class="section-kicker">Pertanyaan umum</p>
                <h2>FAQ</h2>
                <div class="faq-list">
                    <details>
                        <summary>Apakah KostGo perlu diinstal?</summary>
                        <p>Tidak. KostGo dapat digunakan melalui browser, tanpa memasang aplikasi.</p>
                    </details>
                    <details>
                        <summary>Apakah bisa dipakai untuk kost kecil?</summary>
                        <p>Bisa. KostGo tersedia gratis untuk pengelolaan hingga 5 kamar.</p>
                    </details>
                    <details>
                        <summary>Bagaimana cara mulai menggunakan KostGo?</summary>
                        <p>Masuk melalui tombol Login. Jika belum memiliki akun penghuni, pilih opsi daftar di halaman masuk.</p>
                    </details>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">© {{ date('Y') }} KostGo. Sistem Kasir &amp; Kost Modern.</footer>

    <script>
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');

        function applyTheme(theme) {
            const light = theme === 'light';
            document.documentElement.dataset.theme = light ? 'light' : 'dark';
            themeIcon.innerHTML = light
                ? '<circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/>'
                : '<path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/>';
            themeToggle.setAttribute('aria-label', light ? 'Aktifkan mode gelap' : 'Aktifkan mode terang');
            themeToggle.title = light ? 'Aktifkan mode gelap' : 'Aktifkan mode terang';
            try {
                localStorage.setItem('KostGo-theme', light ? 'light' : 'dark');
            } catch (error) {}
        }

        let savedTheme = 'dark';
        try {
            savedTheme = localStorage.getItem('KostGo-theme') || 'dark';
        } catch (error) {}
        applyTheme(savedTheme);
        themeToggle.addEventListener('click', () => {
            applyTheme(document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark');
        });
    </script>
</body>
</html>
