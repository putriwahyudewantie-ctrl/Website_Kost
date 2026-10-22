<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f5f5">
    <title>Masuk ke Portal Penghuni | KostGo</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        (() => {
            let mode = 'light';
            try {
                mode = localStorage.getItem('KostGo-theme-v2') || 'light';
            } catch (error) {}

            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.dataset.theme =
                mode === 'dark' || (mode === 'auto' && prefersDark) ? 'dark' : 'light';
        })();
    </script>

    <style>
        :root {
            color-scheme: light;
            --page: #d8d4ca;
            --surface: rgba(250, 249, 244, .92);
            --text: #20211d;
            --muted: #51534b;
            --line: rgba(32, 33, 29, .2);
            --input: rgba(255, 255, 255, .78);
            --accent: #25251f;
            --accent-hover: #424239;
            --panel: #171717;
            --panel-text: #ffffff;
            --panel-muted: #d0d0d0;
            --ring: rgba(32, 33, 29, .14);
            --shadow: 0 28px 80px rgba(0, 0, 0, .2);
        }

        :root[data-theme="dark"] {
            color-scheme: dark;
            --page: #292922;
            --surface: rgba(43, 45, 36, .84);
            --text: #fff;
            --muted: #e1e1d8;
            --line: rgba(255, 255, 255, .26);
            --input: rgba(255, 255, 255, .14);
            --accent: #f2eee4;
            --accent-hover: #ddd6c7;
            --panel: #101010;
            --panel-text: #ffffff;
            --panel-muted: #d0d0d0;
            --ring: rgba(255, 255, 255, .18);
            --shadow: 0 28px 80px rgba(0, 0, 0, .25);
        }

        * { box-sizing: border-box; }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            padding: 24px;
            display: grid;
            place-items: center;
            background:
                linear-gradient(rgba(20, 20, 12, .12), rgba(20, 20, 12, .2)),
                url('/assets/kost-background.png') center / cover no-repeat fixed;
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
            width: min(100%, 470px);
            animation: arrive .6s ease both;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 14px;
            background: rgba(255, 255, 255, .12);
            color: #ffffff;
        }

        .brand-mark svg { width: 22px; height: 22px; }

        .form-panel {
            position: relative;
            min-height: 0;
            padding: 70px 32px 27px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 26px;
            background: var(--surface);
            color: var(--text);
            box-shadow: var(--shadow);
            -webkit-backdrop-filter: blur(22px);
            backdrop-filter: blur(22px);
        }

        :root[data-theme="dark"] body {
            background-image:
                linear-gradient(rgba(18, 18, 12, .25), rgba(18, 18, 12, .34)),
                url('/assets/kost-background.png');
        }

        .form-top {
            position: absolute;
            top: 20px;
            right: 20px;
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
            margin: 0 auto;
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
            margin: 11px 0 18px;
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
            border: 1px solid #e5e5e5;
            border-radius: 12px;
            background: #f1f1f1;
            color: #333;
            font-size: 12px;
            line-height: 1.6;
        }

        :root[data-theme="dark"] .status-box {
            border-color: #555;
            background: #41483a;
            color: #f1f1e8;
        }

        :root[data-theme="dark"] .error-box {
            border-color: #69423e;
            background: #38282a;
            color: #ffc4ba;
        }

        .form-group { margin-bottom: 15px; }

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
            color: #55574f;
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
            box-shadow: 0 9px 20px rgba(0, 0, 0, .12);
            transition: transform .2s ease, background .2s ease, box-shadow .2s ease;
        }

        :root[data-theme="dark"] .submit-btn { color: #20211d; }

        .submit-btn:hover {
            transform: translateY(-1px);
            background: var(--accent-hover);
            box-shadow: 0 12px 24px rgba(0, 0, 0, .18);
        }

        .submit-btn svg { width: 17px; height: 17px; }

        .form-note {
            margin: 14px 0 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
            text-align: center;
        }

        .form-note strong { color: var(--text); font-weight: 700; }

        .login-brand {
            position: absolute;
            top: 19px;
            left: 22px;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--text);
            font-family: 'Manrope', sans-serif;
            font-size: 18px;
            font-weight: 800;
            text-decoration: none;
        }
        .login-brand .brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 11px;
            background: rgba(32, 33, 29, .08);
        }
        .login-brand .brand-mark svg { width: 18px; height: 18px; }

        @keyframes arrive {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 760px) {
            body { padding: 18px; }
            .form-panel { padding: 68px 30px 25px; }
            .form-top { top: 18px; right: 18px; gap: 11px; }
            .back-link span { display: none; }
        }

        @media (max-width: 420px) {
            body { padding: 10px; }
            .form-panel { padding: 66px 23px 22px; border-radius: 22px; }
            .login-brand { top: 18px; left: 18px; }
            .form-top { top: 17px; right: 14px; }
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
        <section class="form-panel" aria-labelledby="login-title">
            <a class="login-brand" href="{{ route('landing') }}" aria-label="KostGo, kembali ke beranda">
                <span class="brand-mark">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/>
                        <path d="M9 21v-8h6v8"/>
                    </svg>
                </span>
                KostGo
            </a>

            <div class="form-top">
                <a class="back-link" href="{{ route('landing') }}">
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
        const themeKey = 'KostGo-theme-v2';
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');

        function savedTheme() {
            try {
                return localStorage.getItem(themeKey) || 'light';
            } catch (error) {
                return 'light';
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
