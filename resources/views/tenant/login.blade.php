<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f4f8f7">
    <title>Masuk ke Portal Penghuni | KostGo</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        (() => {
            let mode = 'auto';
            try {
                mode = localStorage.getItem('KostGo-theme') || 'auto';
            } catch (error) {}

            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.dataset.theme =
                mode === 'dark' || (mode === 'auto' && prefersDark) ? 'dark' : 'light';
        })();
    </script>

    <style>
        :root {
            color-scheme: light;
            --page: #f4f8f7;
            --surface: #ffffff;
            --text: #173a40;
            --muted: #71858a;
            --line: #e3ece9;
            --input: #fbfdfc;
            --accent: #168777;
            --accent-hover: #116e62;
            --panel: #123e40;
            --panel-text: #f3fffa;
            --panel-muted: #b8d4ca;
            --ring: rgba(22, 135, 119, .16);
            --shadow: 0 28px 80px rgba(25, 62, 59, .12);
        }

        :root[data-theme="dark"] {
            color-scheme: dark;
            --page: #101c22;
            --surface: #18282f;
            --text: #eaf5f1;
            --muted: #aec2c2;
            --line: #30434a;
            --input: #142229;
            --accent: #79d1b5;
            --accent-hover: #9be2c9;
            --panel: #102f32;
            --panel-text: #f3fffa;
            --panel-muted: #b8d4ca;
            --ring: rgba(121, 209, 181, .16);
            --shadow: 0 28px 80px rgba(0, 0, 0, .28);
        }

        * { box-sizing: border-box; }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            padding: 30px;
            display: grid;
            place-items: center;
            background:
                radial-gradient(ellipse at 12% 10%, rgba(166, 215, 197, .2), transparent 34%),
                var(--page);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        button, input { font: inherit; }

        button:focus-visible, a:focus-visible, input:focus-visible {
            outline: 3px solid var(--accent);
            outline-offset: 3px;
        }

        .login-shell {
            width: min(100%, 1080px);
            min-height: 650px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            border: 1px solid rgba(223, 235, 230, .8);
            border-radius: 28px;
            background: var(--surface);
            box-shadow: var(--shadow);
            animation: arrive .6s ease both;
        }

        .welcome-panel {
            position: relative;
            min-height: 650px;
            padding: 42px 46px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 94% 7%, rgba(130, 204, 163, .25), transparent 32%),
                linear-gradient(145deg, #174c4a 0%, #123e40 52%, #102f35 100%);
            color: var(--panel-text);
        }

        .welcome-panel::before,
        .welcome-panel::after {
            position: absolute;
            content: '';
            border: 1px solid rgba(228, 255, 240, .12);
            border-radius: 50%;
            pointer-events: none;
        }

        .welcome-panel::before {
            width: 440px;
            height: 440px;
            right: -215px;
            top: 70px;
        }

        .welcome-panel::after {
            width: 335px;
            height: 335px;
            right: -165px;
            top: 122px;
        }

        .brand {
            position: relative;
            z-index: 1;
            display: inline-flex;
            width: fit-content;
            align-items: center;
            gap: 11px;
            color: inherit;
            font-family: 'Manrope', sans-serif;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -.7px;
            text-decoration: none;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 14px;
            background: rgba(255, 255, 255, .12);
            color: #b9efce;
        }

        .brand-mark svg { width: 22px; height: 22px; }

        .welcome-copy {
            position: relative;
            z-index: 1;
            max-width: 390px;
            margin-top: 65px;
        }

        .welcome-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #b9e9d0;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.7px;
            text-transform: uppercase;
        }

        .welcome-kicker::before {
            width: 19px;
            height: 1px;
            background: #9ed9b8;
            content: '';
        }

        .welcome-copy h1 {
            margin: 16px 0 14px;
            font-family: 'Manrope', sans-serif;
            font-size: clamp(34px, 4vw, 47px);
            font-weight: 700;
            letter-spacing: -2.3px;
            line-height: 1.12;
        }

        .welcome-copy p {
            max-width: 345px;
            margin: 0;
            color: var(--panel-muted);
            font-size: 14px;
            line-height: 1.8;
        }

        .illustration {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 400px;
            margin: 16px auto 0;
            filter: drop-shadow(0 24px 28px rgba(6, 28, 27, .22));
        }

        .panel-footer {
            position: relative;
            z-index: 1;
            margin-top: auto;
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--panel-muted);
            font-size: 12px;
        }

        .secure-mark {
            width: 29px;
            height: 29px;
            display: grid;
            flex: 0 0 auto;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .17);
            border-radius: 9px;
            color: #c5efd6;
        }

        .secure-mark svg { width: 15px; height: 15px; }

        .form-panel {
            position: relative;
            padding: 42px clamp(30px, 5.4vw, 66px);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-top {
            position: absolute;
            top: 30px;
            right: 32px;
            display: flex;
            align-items: center;
            gap: 17px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: color .2s ease;
        }

        .back-link:hover { color: var(--accent); }
        .back-link svg { width: 15px; height: 15px; }

        .theme-toggle {
            width: 37px;
            height: 37px;
            display: grid;
            place-items: center;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: var(--surface);
            color: var(--muted);
            cursor: pointer;
            transition: border-color .2s ease, color .2s ease, transform .2s ease;
        }

        .theme-toggle:hover {
            transform: translateY(-1px);
            border-color: var(--accent);
            color: var(--accent);
        }

        .theme-toggle svg { width: 17px; height: 17px; }

        .form-content {
            width: 100%;
            max-width: 370px;
            margin: 33px auto 0;
        }

        .form-kicker {
            margin-bottom: 13px;
            color: var(--accent);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .form-content h2 {
            margin: 0;
            font-family: 'Manrope', sans-serif;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -1.45px;
            line-height: 1.2;
        }

        .form-intro {
            margin: 11px 0 28px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.75;
        }

        .error-box {
            margin-bottom: 20px;
            padding: 12px 14px;
            border: 1px solid #f3cfca;
            border-radius: 12px;
            background: #fff5f3;
            color: #9f3c35;
            font-size: 12px;
            line-height: 1.6;
        }

        .status-box {
            margin-bottom: 20px;
            padding: 12px 14px;
            border: 1px solid #bfe5d2;
            border-radius: 12px;
            background: #effaf4;
            color: #226143;
            font-size: 12px;
            line-height: 1.6;
        }

        :root[data-theme="dark"] .status-box {
            border-color: #365e4d;
            background: #1d382c;
            color: #bce8cd;
        }

        :root[data-theme="dark"] .error-box {
            border-color: #69423e;
            background: #38282a;
            color: #ffc4ba;
        }

        .form-group { margin-bottom: 18px; }

        .field-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
            color: var(--text);
            font-size: 12px;
            font-weight: 700;
        }

        .field-wrap { position: relative; }

        .field-icon {
            position: absolute;
            top: 50%;
            left: 14px;
            width: 17px;
            height: 17px;
            transform: translateY(-50%);
            color: #8ba09f;
            pointer-events: none;
        }

        .field-wrap input {
            width: 100%;
            height: 49px;
            padding: 0 15px 0 42px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: var(--input);
            color: var(--text);
            font-size: 13px;
            transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
        }

        .field-wrap input::placeholder { color: #9aa9a8; }

        .field-wrap input:focus {
            outline: none;
            border-color: var(--accent);
            background: var(--surface);
            box-shadow: 0 0 0 4px var(--ring);
        }

        .field-wrap input[aria-invalid="true"] { border-color: #d77b70; }
        .password-wrap input { padding-right: 72px; }

        .field-error {
            display: block;
            margin-top: 7px;
            color: #b74a40;
            font-size: 11px;
            line-height: 1.5;
        }

        :root[data-theme="dark"] .field-error { color: #ffaaa0; }

        .show-password {
            position: absolute;
            top: 50%;
            right: 12px;
            padding: 5px;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: var(--accent);
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .submit-btn {
            width: 100%;
            min-height: 49px;
            margin-top: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 0;
            border-radius: 12px;
            background: var(--accent);
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 9px 20px rgba(22, 135, 119, .18);
            transition: transform .2s ease, background .2s ease, box-shadow .2s ease;
        }

        :root[data-theme="dark"] .submit-btn { color: #102e2c; }

        .submit-btn:hover {
            transform: translateY(-1px);
            background: var(--accent-hover);
            box-shadow: 0 12px 24px rgba(22, 135, 119, .24);
        }

        .submit-btn svg { width: 17px; height: 17px; }

        .form-note {
            margin: 20px 0 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
            text-align: center;
        }

        .form-note strong { color: var(--text); font-weight: 700; }

        .mobile-brand { display: none; }

        @keyframes arrive {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 760px) {
            body { padding: 18px; }
            .login-shell {
                width: min(100%, 520px);
                min-height: 0;
                grid-template-columns: 1fr;
                border-radius: 23px;
            }
            .welcome-panel { display: none; }
            .form-panel { min-height: 600px; padding: 35px 36px; }
            .mobile-brand {
                position: absolute;
                top: 27px;
                left: 30px;
                display: inline-flex;
                align-items: center;
                gap: 9px;
                color: var(--text);
                font-family: 'Manrope', sans-serif;
                font-size: 17px;
                font-weight: 800;
                text-decoration: none;
            }
            .mobile-brand .brand-mark {
                width: 34px;
                height: 34px;
                border: 0;
                border-radius: 11px;
                background: #174c4a;
                color: #b9efce;
            }
            .mobile-brand .brand-mark svg { width: 18px; height: 18px; }
            .form-top { top: 25px; right: 25px; gap: 11px; }
            .back-link span { display: none; }
            .form-content { margin-top: 40px; }
        }

        @media (max-width: 420px) {
            body { padding: 10px; }
            .form-panel { min-height: 570px; padding: 28px 23px; }
            .mobile-brand { top: 21px; left: 21px; }
            .form-top { top: 19px; right: 18px; }
            .form-content h2 { font-size: 29px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>
    <main class="login-shell">
        <aside class="welcome-panel" aria-label="Informasi portal KostGo">
            <a class="brand" href="{{ route('login') }}" aria-label="KostGo, kembali ke halaman masuk">
                <span class="brand-mark">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/>
                        <path d="M9 21v-8h6v8"/>
                    </svg>
                </span>
                KostGo
            </a>

            <div class="welcome-copy">
                <div class="welcome-kicker">Portal KostGo</div>
                <h1>Nyaman tinggal.<br>Praktis mengurus.</h1>
                <p>Semua kebutuhan kostmu ada di satu tempat. Masuk dan lanjutkan harimu dengan lebih tenang.</p>
            </div>

            <svg class="illustration" viewBox="0 0 420 260" fill="none" role="img" aria-label="Ilustrasi rumah kost yang nyaman">
                <ellipse cx="212" cy="231" rx="174" ry="17" fill="#0A292B" fill-opacity=".34"/>
                <path d="M58 218h304" stroke="#A9D8BE" stroke-opacity=".42" stroke-width="2" stroke-linecap="round"/>
                <path d="M92 213V107l107-69 107 69v106H92Z" fill="#F4E8CE"/>
                <path d="M77 109 199 28l122 81-10 14-112-74-112 74-10-14Z" fill="#C9825F"/>
                <path d="M177 213v-64c0-12 10-22 22-22s22 10 22 22v64" fill="#547A6A"/>
                <path d="M105 119h52v47h-52z" fill="#9FCBC0"/>
                <path d="M105 141h52M131 119v47" stroke="#F4E8CE" stroke-width="5"/>
                <path d="M241 119h52v47h-52z" fill="#9FCBC0"/>
                <path d="M241 141h52M267 119v47" stroke="#F4E8CE" stroke-width="5"/>
                <path d="M187 166h24" stroke="#D8C5A7" stroke-width="2"/>
                <circle cx="211" cy="169" r="2" fill="#EACB8B"/>
                <path d="M68 214c1-20 12-34 27-34s26 14 27 34" fill="#6AA27C"/>
                <path d="M74 199c-10-8-12-17-6-23 9 1 15 8 15 18M101 197c1-12 7-19 16-18 4 8 1 17-8 23" fill="#89BC8C"/>
                <path d="M292 214c1-23 13-39 29-39s28 16 29 39" fill="#6AA27C"/>
                <path d="M299 197c-11-8-13-17-6-24 9 2 15 9 15 19M326 195c1-12 7-19 16-18 4 8 1 17-8 23" fill="#89BC8C"/>
                <path d="M325 62c8-8 18-7 24 0-8 7-17 7-24 0ZM346 62c8-8 18-7 24 0-8 7-17 7-24 0Z" fill="#C4E4C6" fill-opacity=".78"/>
                <circle cx="345" cy="62" r="2.5" fill="#E9D6A9"/>
                <path d="M64 68c6-6 14-5 18 0-6 5-13 5-18 0ZM81 68c6-6 14-5 18 0-6 5-13 5-18 0Z" fill="#C4E4C6" fill-opacity=".65"/>
                <circle cx="81" cy="68" r="2" fill="#E9D6A9"/>
            </svg>

            <div class="panel-footer">
                <span class="secure-mark">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2"/>
                    </svg>
                </span>
                Privasi dan keamanan akunmu selalu kami jaga.
            </div>
        </aside>

        <section class="form-panel" aria-labelledby="login-title">
            <a class="mobile-brand" href="{{ route('login') }}" aria-label="KostGo, kembali ke halaman masuk">
                <span class="brand-mark">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/>
                        <path d="M9 21v-8h6v8"/>
                    </svg>
                </span>
                KostGo
            </a>

            <div class="form-top">
                <a class="back-link" href="{{ route('login') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m15 18-6-6 6-6"/>
                        <path d="M20 12H9"/>
                    </svg>
                    <span>Kembali ke beranda</span>
                </a>
                <button type="button" class="theme-toggle" id="themeToggle" aria-label="Aktifkan mode gelap" title="Aktifkan mode gelap">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path id="themeIcon" d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/>
                    </svg>
                </button>
            </div>

            <div class="form-content">
                <div class="form-kicker">Selamat datang kembali</div>
                <h2 id="login-title">Masuk ke akunmu</h2>
                <p class="form-intro">Masuk sebagai penghuni, admin, atau pemilik menggunakan nama akun atau email terdaftar.</p>

                @if (session('status'))
                    <div class="status-box" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="error-box" role="alert" aria-live="polite">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}">
                    @csrf

                    <div class="form-group">
                        <label class="field-label" for="login">Nama akun atau email</label>
                        <div class="field-wrap">
                            <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                <path d="m3 7 9 6 9-6"/>
                            </svg>
                            <input type="text" id="login" name="login"
                                   placeholder="Nama akun atau nama@email.com"
                                   autocomplete="username"
                                   value="{{ old('login') }}"
                                   @if ($errors->has('login')) aria-invalid="true" aria-describedby="login-error" @endif
                                   required autofocus>
                        </div>
                        @if ($errors->has('login'))
                            <span id="login-error" class="field-error">{{ $errors->first('login') }}</span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label class="field-label" for="password">Password</label>
                        <div class="field-wrap password-wrap">
                            <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="4" y="10" width="16" height="11" rx="2"/>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2"/>
                            </svg>
                            <input type="password" id="password" name="password"
                                   placeholder="Masukkan password"
                                   autocomplete="current-password"
                                   required>
                            <button type="button" class="show-password" id="showPassword" aria-controls="password" aria-pressed="false">Lihat</button>
                        </div>
                    </div>

                    <button class="submit-btn" type="submit">
                        Masuk ke portal
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14m-6-6 6 6-6 6"/>
                        </svg>
                    </button>
                </form>

                <p class="form-note">
                    Penghuni baru? <a href="{{ route('register') }}"><strong>Daftar akun penghuni</strong></a><br>
                    Akun penghuni perlu dihubungkan admin ke data hunian aktif.
                </p>
            </div>
        </section>
    </main>

    <script>
        const themeKey = 'KostGo-theme';
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');

        function savedTheme() {
            try {
                return localStorage.getItem(themeKey) || 'auto';
            } catch (error) {
                return 'auto';
            }
        }

        function applyTheme(mode) {
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const dark = mode === 'dark' || (mode === 'auto' && prefersDark);

            document.documentElement.dataset.theme = dark ? 'dark' : 'light';
            themeIcon.setAttribute(
                'd',
                dark
                    ? 'M12 3v2m0 14v2M3 12h2m14 0h2m-3.36-6.36-1.42 1.42M7.78 16.22l-1.42 1.42m0-11.32 1.42 1.42m8.44 8.44 1.42 1.42M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z'
                    : 'M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z'
            );
            themeToggle.setAttribute('aria-label', dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
            themeToggle.title = dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap';
        }

        themeToggle.addEventListener('click', function () {
            const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
            try {
                localStorage.setItem(themeKey, next);
            } catch (error) {}
            applyTheme(next);
        });

        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function () {
            if (savedTheme() === 'auto') applyTheme('auto');
        });

        const passwordInput = document.getElementById('password');
        const showPassword = document.getElementById('showPassword');

        showPassword.addEventListener('click', function () {
            const visible = passwordInput.type === 'text';
            passwordInput.type = visible ? 'password' : 'text';
            showPassword.textContent = visible ? 'Lihat' : 'Sembunyikan';
            showPassword.setAttribute('aria-pressed', String(!visible));
        });

        applyTheme(savedTheme());
    </script>
</body>
</html>
