<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f4f8f7">
    <title>Daftar Akun Penghuni | KostGo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { color-scheme: light; --page:#f4f8f7; --card:#fff; --text:#173a40; --muted:#71858a; --line:#e3ece9; --accent:#168777; --soft:#effaf4; --soft-text:#226143; }
        * { box-sizing:border-box; }
        body { min-height:100vh; margin:0; padding:24px; display:grid; place-items:center; background:radial-gradient(ellipse at 12% 10%,rgba(166,215,197,.2),transparent 34%),var(--page); color:var(--text); font-family:'DM Sans',sans-serif; -webkit-font-smoothing:antialiased; }
        .card { width:min(100%,500px); padding:clamp(28px,6vw,48px); border:1px solid var(--line); border-radius:24px; background:var(--card); box-shadow:0 24px 70px rgba(25,62,59,.1); }
        .brand { display:flex; align-items:center; gap:10px; margin-bottom:32px; color:var(--text); font:800 20px 'Manrope',sans-serif; text-decoration:none; }
        .brand-mark { width:40px; height:40px; display:grid; place-items:center; border-radius:13px; background:#174c4a; color:#b9efce; }
        .brand-mark svg { width:21px; height:21px; }
        .eyebrow { margin-bottom:10px; color:var(--accent); font-size:11px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; }
        h1 { margin:0; font:800 30px 'Manrope',sans-serif; letter-spacing:-1.2px; }
        .intro { margin:10px 0 24px; color:var(--muted); font-size:13px; line-height:1.75; }
        .notice { margin-bottom:20px; padding:12px 14px; border:1px solid #bfe5d2; border-radius:12px; background:var(--soft); color:var(--soft-text); font-size:12px; line-height:1.65; }
        .field { margin-bottom:17px; }
        label { display:block; margin-bottom:7px; font-size:12px; font-weight:700; }
        input { width:100%; height:47px; padding:0 13px; border:1px solid var(--line); border-radius:11px; background:#fbfdfc; color:var(--text); font:13px 'DM Sans',sans-serif; }
        input:focus { outline:3px solid rgba(22,135,119,.15); border-color:var(--accent); }
        .hint,.error { display:block; margin-top:6px; font-size:11px; line-height:1.55; }
        .hint { color:var(--muted); }
        .error { color:#b74a40; }
        button { width:100%; min-height:48px; margin-top:5px; border:0; border-radius:11px; background:var(--accent); color:white; font:700 13px 'DM Sans',sans-serif; cursor:pointer; }
        button:hover { background:#116e62; }
        .footer { margin:20px 0 0; color:var(--muted); font-size:12px; text-align:center; }
        a { color:var(--accent); font-weight:700; text-decoration:none; }
        a:hover { text-decoration:underline; }
        @media (prefers-color-scheme:dark) {
            :root { color-scheme:dark; --page:#101c22; --card:#18282f; --text:#eaf5f1; --muted:#aec2c2; --line:#30434a; --soft:#1d382c; --soft-text:#bce8cd; }
            input { background:#142229; color:var(--text); }
        }
    </style>
</head>
<body>
    <main class="card">
        <a class="brand" href="{{ route('login') }}">
            <span class="brand-mark">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/>
                    <path d="M9 21v-8h6v8"/>
                </svg>
            </span>
            KostGo
        </a>

        <div class="eyebrow">Pendaftaran penghuni</div>
        <h1>Buat akun baru</h1>
        <p class="intro">Isi nama dan username pilihanmu, gunakan alamat Gmail milikmu, lalu buat password sendiri. Kredensial penghuni berbeda dari akun admin dan pemilik.</p>

        <div class="notice">
            Setelah mendaftar, minta admin/pemilik menghubungkan akunmu ke data penghuni aktif. Akun baru belum bisa membuka dashboard sebelum dihubungkan.
        </div>

        @if ($errors->any())
            <div class="notice" role="alert" style="border-color:#f3cfca;background:#fff5f3;color:#9f3c35">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <div class="field">
                <label for="name">Nama lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required maxlength="255">
                @error('name') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="username">Nama akun untuk login</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" autocomplete="username" required minlength="3" maxlength="50" pattern="[A-Za-z0-9_-]+">
                <span class="hint">Bebas, 3–50 karakter: huruf, angka, _ atau -. Nama akun akan otomatis dibuat huruf kecil.</span>
                @error('username') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="email">Email Gmail</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required maxlength="255" pattern="[^@\s]+@gmail\.com" placeholder="nama@gmail.com">
                <span class="hint">Bagian sebelum @gmail.com bebas, misalnya nama atau kombinasi yang kamu pilih. Email harus berakhiran @gmail.com.</span>
                @error('email') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="new-password" required minlength="6">
                <span class="hint">Buat password sendiri, minimal 6 karakter. Password ini tidak harus sama dengan akun admin atau pemilik.</span>
                @error('password') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="password_confirmation">Ulangi password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required minlength="6">
            </div>

            <button type="submit">Daftar akun penghuni</button>
        </form>

        <p class="footer">Sudah punya akun? <a href="{{ route('login') }}">Kembali ke halaman masuk</a></p>
    </main>
</body>
</html>
