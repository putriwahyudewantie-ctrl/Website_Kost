<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f5f5">
    <link rel="icon" type="image/png" href="{{ asset('assets/favicon.png') }}">
    <title>Masuk ke Portal Penghuni | KostGo</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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

    @vite(['resources/css/bootstrap.css', 'resources/css/tenant/header.css', 'resources/js/app.js', 'resources/css/tenant/login.css'])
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

                @include('tenant.auth.social-buttons')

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
