<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f4f8f7">
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/favicon.svg') }}">
    <title>Daftar Akun Penghuni | KostGo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/bootstrap.css', 'resources/css/tenant/header.css', 'resources/js/app.js', 'resources/css/tenant/register.css'])
</head>
<body>
    <main class="card">
        <a class="brand" href="{{ route('landing') }}">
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

        <div class="notice">
            Setelah mendaftar, minta admin mencari akunmu berdasarkan nama akun atau email yang digunakan, lalu menautkannya ke data penghuni aktif melalui menu Data Penghuni. Kamu baru bisa masuk ke portal setelah penautan selesai.
        </div>

        @if ($errors->any())
            <div class="notice" role="alert" style="border-color:#f3cfca;background:#fff5f3;color:#9f3c35">
                {{ $errors->first() }}
            </div>
        @endif

        @include('tenant.auth.social-buttons')

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <div class="field">
                <label for="name">Nama lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required maxlength="255">
                @error('name') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="username">Nama akun untuk login</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" autocomplete="username" required minlength="3" maxlength="30" pattern="[A-Za-z0-9_][A-Za-z0-9._]{1,28}[A-Za-z0-9_]">
                <span class="hint">3–30 karakter: huruf, angka, titik, atau garis bawah. Titik tidak boleh di awal/akhir. Hindari nama admin, official, atau support.</span>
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
                <input id="password" name="password" type="password" autocomplete="new-password" required minlength="8" maxlength="32">
                <span class="hint">8–32 karakter tanpa spasi/emoji; wajib berisi huruf besar, huruf kecil, angka, dan simbol. Jangan gunakan nama akun, kata “password”, atau urutan angka yang mudah ditebak.</span>
                @error('password') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="password_confirmation">Ulangi password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required minlength="8" maxlength="32">
            </div>

            <button type="submit">Daftar akun penghuni</button>
        </form>

        <p class="footer">Sudah punya akun? <a href="{{ route('login') }}">Kembali ke halaman masuk</a></p>
    </main>
</body>
</html>
