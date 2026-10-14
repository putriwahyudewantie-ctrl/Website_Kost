
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Penghuni | KostGo</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

    <script>
        (function () {
            let mode = 'auto';
            try {
                mode = localStorage.getItem('KostGo-theme') || 'auto';
            } catch (e) {}

            const dark = mode === 'dark' ||
                (mode === 'auto' &&
                window.matchMedia('(prefers-color-scheme: dark)').matches);

            document.documentElement.dataset.theme =
                dark ? 'dark' : 'light';
        })();
    </script>

    <style>
        :root {
            color-scheme: light;
            --bg: #f4f9f8;
            --card: #ffffff;
            --text: #193f4b;
            --muted: #6c858b;
            --border: #dae9e6;
            --primary: #237f86;
            --input: #f9fcfb;
        }

        :root[data-theme="dark"] {
            color-scheme: dark;
            --bg: #101e29;
            --card: #1b303d;
            --text: #e9f5f4;
            --muted: #afc8ce;
            --border: #354e5b;
            --primary: #8eddd1;
            --input: #172a36;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', Arial, sans-serif;
        }

        .navbar {
            padding: 22px max(24px, calc((100% - 1100px) / 2));
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: 'Manrope', sans-serif;
            font-size: 20px;
            font-weight: 800;
            color: var(--primary);
        }

        .brand-logo {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            background: #238b8c;
            border-radius: 12px;
            color: white;
        }

        .icon {
            width: 21px;
            height: 21px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .theme-toggle {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--card);
            color: var(--text);
            cursor: pointer;
        }

        .theme-toggle:focus-visible,
        input:focus-visible,
        button:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 3px;
        }

        .main {
            min-height: calc(100vh - 100px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 20px 75px;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 22px;
            padding: 42px;
            box-shadow: 0 18px 55px rgba(19, 67, 74, .06);
        }

        .eyebrow {
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        h1 {
            font-family: 'Manrope', sans-serif;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.8px;
            margin: 12px 0 10px;
        }

        .description {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .form-group { margin-bottom: 20px; }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        input {
            display: block;
            width: 100%;
            height: 48px;
            background: var(--input);
            border: 1px solid var(--border);
            border-radius: 11px;
            color: var(--text);
            padding: 0 14px;
            font-family: inherit;
            font-size: 14px;
        }

        input::placeholder { color: var(--muted); }

        .password-wrapper { position: relative; }

        .password-wrapper input { padding-right: 74px; }

        .show-password {
            position: absolute;
            right: 11px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--primary);
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .submit-btn {
            width: 100%;
            height: 49px;
            background: #237f86;
            color: white;
            border: none;
            border-radius: 11px;
            font-family: inherit;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            margin-top: 8px;
        }

        .submit-btn:hover { background: #1b6970; }

        .notice {
            margin-top: 25px;
            border-top: 1px solid var(--border);
            padding-top: 20px;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .notice strong { color: var(--primary); }

        .error-box {
            background: #fff0ee;
            color: #a53733;
            padding: 13px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        :root[data-theme="dark"] .error-box {
            background: #4b292d;
            color: #ffc5bb;
        }

        @media (max-width: 480px) {
            .navbar { padding: 18px; }
            .login-card { padding: 28px 23px; }
            h1 { font-size: 25px; }
        }
    </style>
</head>

<body>

    <svg xmlns="http://www.w3.org/2000/svg" style="display:none">
        <symbol id="home" viewBox="0 0 24 24">
            <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/>
            <path d="M9 21v-8h6v8"/>
        </symbol>
        <symbol id="moon" viewBox="0 0 24 24">
            <path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/>
        </symbol>
        <symbol id="sun" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="4"/>
            <path d="M12 2v2m0 16v2M2 12h2m16 0h2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/>
        </symbol>
    </svg>

    <header class="navbar">
        <div class="brand">
            <span class="brand-logo">
                <svg class="icon"><use href="#home"/></svg>
            </span>
            KostGo
        </div>

        <button type="button" id="themeToggle"
                class="theme-toggle"
                aria-label="Ganti tema"
                title="Ganti tema">
            <svg class="icon">
                <use id="themeIcon" href="#moon"/>
            </svg>
        </button>
    </header>

    <main class="main">
        <section class="login-card">

            <div class="eyebrow">PORTAL PENGHUNI</div>

            <h1>Selamat datang kembali.</h1>

            <p class="description">
                Masuk untuk mengakses informasi kamar,
                layanan penghuni, dan pembayaran kostmu.
            </p>

            @if ($errors->any())
                <div class="error-box" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('tenant.login.submit') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input type="email" id="email" name="email"
                           placeholder="nama@email.com"
                           autocomplete="username"
                           value="{{ old('email') }}"
                           required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="password-wrapper">
                        <input type="password"
                               id="password"
                               name="password"
                               placeholder="Masukkan password"
                               autocomplete="current-password"
                               required>

                        <button type="button"
                                class="show-password"
                                id="showPassword">
                            Lihat
                        </button>
                    </div>
                </div>

                <button class="submit-btn" type="submit">
                    Masuk ke Portal Penghuni
                </button>
            </form>

            <div class="notice">
                Akses khusus penghuni yang sudah terdaftar.
                <br>
                Belum memiliki akun?
                <strong>Hubungi pengelola kost.</strong>
            </div>

        </section>
    </main>

    <script>
        const themeKey = 'KostGo-theme';
        const toggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');

        function getSavedTheme() {
            try {
                return localStorage.getItem(themeKey) || 'auto';
            } catch (e) {
                return 'auto';
            }
        }

        function applyTheme(mode) {
            const systemDark = window.matchMedia(
                '(prefers-color-scheme: dark)'
            ).matches;

            const dark = mode === 'dark' ||
                (mode === 'auto' && systemDark);

            document.documentElement.dataset.theme =
                dark ? 'dark' : 'light';

            themeIcon.setAttribute(
                'href', dark ? '#sun' : '#moon'
            );

            toggle.setAttribute(
                'aria-label',
                dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'
            );

            toggle.title = dark
                ? 'Aktifkan mode terang'
                : 'Aktifkan mode gelap';
        }

        toggle.addEventListener('click', function () {
            const dark =
                document.documentElement.dataset.theme === 'dark';

            const next = dark ? 'light' : 'dark';

            try {
                localStorage.setItem(themeKey, next);
            } catch (e) {}

            applyTheme(next);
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

        const passwordInput = document.getElementById('password');
        const showPassword = document.getElementById('showPassword');

        showPassword.addEventListener('click', function () {
            const visible = passwordInput.type === 'text';

            passwordInput.type = visible ? 'password' : 'text';
            showPassword.textContent = visible ? 'Lihat' : 'Tutup';
        });
    </script>

</body>
</html>
