
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Admin | KOSTGO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        (function () {
            let saved = null;

            try {
                saved = localStorage.getItem('KostGo-theme')
                    || localStorage.getItem('kostgo-theme')
                    || localStorage.getItem('kosthub-theme');
            } catch (error) {}

            const systemDark = window.matchMedia(
                '(prefers-color-scheme: dark)'
            ).matches;

            document.documentElement.dataset.theme =
                saved === 'dark' ||
                (saved !== 'light' && systemDark)
                    ? 'dark'
                    : 'light';
        })();
    </script>

    <style>
        :root {
            color-scheme: light;
            --bg: #f5f9f8;
            --surface: #ffffff;
            --soft: #eaf5f3;
            --text: #183c49;
            --muted: #6b858d;
            --primary: #237f8c;
            --border: #deebe9;
            --input: #ffffff;
            --shadow: 0 8px 30px rgba(25,76,83,.045);
        }

        :root[data-theme="dark"] {
            color-scheme: dark;
            --bg: #101e29;
            --surface: #1b303d;
            --soft: #254451;
            --text: #eaf5f5;
            --muted: #adc7ce;
            --primary: #8bd9db;
            --border: #344b59;
            --input: #152a36;
            --shadow: 0 8px 30px rgba(0,0,0,.10);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font: 15px/1.65 'DM Sans', Arial, sans-serif;
        }

        h1, h2, h3, .brand-name, .stat-number {
            font-family: 'Manrope', sans-serif;
        }

        h1, h2, h3, p {
            margin-top: 0;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button, input, textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        .icon {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        .container {
            width: min(1120px, calc(100% - 40px));
            margin-inline: auto;
        }

        .navbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
        }

        .navbar-inner {
            min-height: 80px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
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
            background: #238c8d;
            color: white;
            border-radius: 13px;
        }

        .brand-name {
            font-size: 19px;
            font-weight: 800;
            line-height: 1.3;
        }

        .brand-subtitle {
            font-size: 12px;
            color: var(--muted);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .back-btn, .theme-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 40px;
            border: 1px solid var(--border);
            border-radius: 11px;
            color: var(--text);
            background: var(--surface);
        }

        .back-btn {
            padding: 0 15px;
            font-size: 13px;
            font-weight: 700;
        }

        .theme-btn {
            width: 40px;
        }

        .back-btn:hover, .theme-btn:hover {
            background: var(--soft);
        }

        :focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 3px;
        }

        main {
            padding: 36px 0 70px;
        }

        .eyebrow {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1.4px;
            font-weight: 800;
            color: var(--primary);
        }

        .page-title {
            margin: 10px 0 7px;
            font-size: clamp(27px, 4vw, 37px);
            font-weight: 800;
            letter-spacing: -1px;
        }

        .subtitle {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
        }

        .banner {
            position: relative;
            overflow: hidden;
            margin-top: 27px;
            padding: 34px;
            border-radius: 22px;
            background: linear-gradient(115deg, #205d81, #258e92, #42a98e);
            color: #ffffff;
        }

        .banner::after {
            content: '';
            position: absolute;
            width: 240px;
            height: 240px;
            right: -95px;
            top: -105px;
            background: rgba(255,255,255,.07);
            border-radius: 50%;
            pointer-events: none;
        }

        .banner-content {
            position: relative;
            z-index: 1;
        }

        .banner-label {
            color: #dafbf1;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .banner h2 {
            margin: 9px 0 7px;
            font-size: clamp(22px, 3vw, 30px);
            letter-spacing: -.7px;
        }

        .banner p {
            margin: 0;
            color: #e2f6f4;
            font-size: 14px;
            max-width: 600px;
        }

        .banner-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 18px;
            padding: 7px 13px;
            border: 1px solid rgba(255,255,255,.28);
            background: rgba(255,255,255,.14);
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0,1fr));
            gap: 16px;
            margin-top: 23px;
        }

        .stat-card, .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: var(--shadow);
        }

        .stat-card {
            padding: 20px;
        }

        .stat-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 700;
            color: var(--muted);
        }

        .stat-number {
            margin-top: 8px;
            font-size: 31px;
            font-weight: 800;
            line-height: 1.3;
        }

        .section {
            margin-top: 34px;
        }

        .section-title {
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -.5px;
            margin-bottom: 5px;
        }

        .section-desc {
            color: var(--muted);
            margin-bottom: 17px;
            font-size: 14px;
        }

        .panel {
            padding: 27px;
        }

        .form-grid {
            display: grid;
            gap: 20px;
        }

        .field {
            display: grid;
            gap: 8px;
        }

        .field label {
            font-size: 13px;
            font-weight: 800;
        }

        .field input[type="text"],
        .field textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid var(--border);
            border-radius: 12px;
            outline: none;
            background: var(--input);
            color: var(--text);
            font-size: 14px;
        }

        .field input:focus, .field textarea:focus {
            border-color: var(--primary);
        }

        .field textarea {
            min-height: 150px;
            resize: vertical;
        }

        .field input::placeholder,
        .field textarea::placeholder {
            color: var(--muted);
            opacity: .8;
        }

        .hint {
            font-size: 12px;
            color: var(--muted);
        }

        .error {
            font-size: 12px;
            color: #d35e5e;
            font-weight: 700;
        }

        /* UPLOAD FOTO */

        .upload-box {
            position: relative;
            border: 1.5px dashed var(--border);
            border-radius: 16px;
            background: var(--input);
            padding: 28px 20px;
            text-align: center;
            transition: border-color .2s, background .2s;
        }

        .upload-box:hover,
        .upload-box.drag-over {
            border-color: var(--primary);
            background: var(--soft);
        }

        .upload-symbol {
            width: 56px;
            height: 56px;
            display: grid;
            place-items: center;
            margin: 0 auto 12px;
            border-radius: 15px;
            background: var(--soft);
            color: var(--primary);
        }

        .upload-symbol .icon {
            width: 27px;
            height: 27px;
        }

        .upload-title {
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .upload-description {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 15px;
        }

        .file-input {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
        }

        .file-input:focus-visible + .choose-photo {
            outline: 2px solid var(--primary);
            outline-offset: 4px;
        }

        .choose-photo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 17px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--surface);
            color: var(--text);
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
        }

        .choose-photo:hover {
            border-color: var(--primary);
        }

        .preview {
            display: none;
            margin-top: 16px;
            padding: 15px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: var(--soft);
        }

        .preview.visible {
            display: block;
        }

        .preview img {
            display: block;
            width: 100%;
            max-width: 440px;
            max-height: 300px;
            object-fit: contain;
            border-radius: 11px;
            margin: 0 auto 13px;
            background: var(--surface);
        }

        .preview-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .file-name {
            color: var(--muted);
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .remove-photo {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 8px 12px;
            color: var(--text);
            font-size: 12px;
            font-weight: 800;
        }

        .remove-photo:hover {
            border-color: #d35e5e;
            color: #d35e5e;
        }

        .submit-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 13px 21px;
            border: 0;
            border-radius: 12px;
            background: #21878b;
            color: #ffffff;
            font-size: 13px;
            font-weight: 800;
            transition: background .2s, transform .2s;
        }

        .submit-btn:hover {
            background: #176b71;
            transform: translateY(-2px);
        }

        .submit-btn:disabled {
            cursor: wait;
            opacity: .7;
        }

        .notice {
            padding: 15px 17px;
            border-radius: 12px;
            margin-bottom: 19px;
            font-size: 13px;
            font-weight: 700;
        }

        .notice-success {
            background: #e3f6eb;
            color: #146d4b;
            border: 1px solid #bde8d0;
        }

        .notice-error {
            background: #fff0ee;
            color: #a94338;
            border: 1px solid #ffd3cd;
        }

        /* RIWAYAT PENGADUAN */

        .history-list {
            display: grid;
            gap: 14px;
        }

        .history-card {
            padding: 22px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 17px;
            box-shadow: var(--shadow);
        }

        .history-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
        }

        .history-head h3 {
            margin: 0 0 5px;
            font-size: 16px;
            overflow-wrap: anywhere;
        }

        .history-date {
            font-size: 12px;
            color: var(--muted);
        }

        .history-text {
            margin: 17px 0 0;
            color: var(--muted);
            font-size: 14px;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .history-photo {
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid var(--border);
        }

        .photo-label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 11px;
            color: var(--text);
            font-size: 12px;
            font-weight: 800;
        }

        .history-photo img {
            display: block;
            width: auto;
            max-width: 100%;
            max-height: 340px;
            object-fit: contain;
            border-radius: 12px;
            border: 1px solid var(--border);
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            flex-shrink: 0;
            padding: 6px 11px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
        }

        .status::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .status-menunggu {
            background: #fff2d9;
            color: #916114;
        }

        .status-diproses {
            background: #e3f0ff;
            color: #2469a5;
        }

        .status-selesai {
            background: #e1f5e9;
            color: #18784e;
        }

        .empty-state {
            text-align: center;
            padding: 48px 24px;
            background: var(--surface);
            border: 1px dashed var(--border);
            border-radius: 18px;
        }

        .empty-state .icon {
            width: 33px;
            height: 33px;
            color: var(--primary);
            margin-bottom: 12px;
        }

        .empty-state h3 {
            margin-bottom: 5px;
            font-size: 16px;
        }

        .empty-state p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
        }

        footer {
            border-top: 1px solid var(--border);
            padding: 23px;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
        }

        .sun-icon {
            display: none;
        }

        :root[data-theme="dark"] .moon-icon {
            display: none;
        }

        :root[data-theme="dark"] .sun-icon {
            display: block;
        }

        @media (max-width: 700px) {
            .container {
                width: calc(100% - 28px);
            }

            .stats {
                gap: 10px;
            }

            .stat-card {
                padding: 14px;
            }

            .stat-label {
                font-size: 11px;
            }

            .stat-number {
                font-size: 25px;
            }

            .banner {
                padding: 25px;
            }

            .panel {
                padding: 19px;
            }

            .history-head {
                flex-direction: column;
                gap: 10px;
            }
        }

        @media (max-width: 430px) {
            .back-label {
                display: none;
            }

            .navbar-inner {
                min-height: 72px;
            }

            .brand-name {
                font-size: 17px;
            }

            .back-btn {
                width: 40px;
                padding: 0;
            }
        }
    </style>
</head>

<body>

    <!-- KUMPULAN IKON SVG -->
    <svg xmlns="http://www.w3.org/2000/svg" style="display:none">

        <symbol id="i-home" viewBox="0 0 24 24">
            <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V10Z"/>
            <path d="M9 21v-8h6v8"/>
        </symbol>

        <symbol id="i-back" viewBox="0 0 24 24">
            <path d="m12 19-7-7 7-7M5 12h14"/>
        </symbol>

        <symbol id="i-moon" viewBox="0 0 24 24">
            <path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/>
        </symbol>

        <symbol id="i-sun" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="4"/>
            <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/>
        </symbol>

        <symbol id="i-headset" viewBox="0 0 24 24">
            <path d="M3 14v-3a9 9 0 0 1 18 0v3"/>
            <rect x="2" y="13" width="4" height="7" rx="2"/>
            <rect x="18" y="13" width="4" height="7" rx="2"/>
            <path d="M20 20a5 5 0 0 1-5 3h-3"/>
        </symbol>

        <symbol id="i-send" viewBox="0 0 24 24">
            <path d="m22 2-7 20-4-9-9-4Z"/>
            <path d="M22 2 11 13"/>
        </symbol>

        <symbol id="i-clipboard" viewBox="0 0 24 24">
            <rect x="5" y="4" width="14" height="18" rx="2"/>
            <path d="M9 4.5h6M9 10h6M9 14h6"/>
        </symbol>

        <symbol id="i-pin" viewBox="0 0 24 24">
            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
            <circle cx="12" cy="10" r="2.5"/>
        </symbol>

        <symbol id="i-image" viewBox="0 0 24 24">
            <rect x="3" y="3" width="18" height="18" rx="3"/>
            <circle cx="8.5" cy="8.5" r="1.5"/>
            <path d="m21 15-5-5L5 21"/>
        </symbol>

        <symbol id="i-image-plus" viewBox="0 0 24 24">
            <rect x="3" y="3" width="18" height="18" rx="3"/>
            <circle cx="8.5" cy="8.5" r="1.5"/>
            <path d="m3 17 6-6 8 8"/>
            <path d="M16 7h4M18 5v4"/>
        </symbol>

        <symbol id="i-trash" viewBox="0 0 24 24">
            <path d="M3 6h18M8 6V4h8v2M6 6l1 15h10l1-15"/>
            <path d="M10 10v7M14 10v7"/>
        </symbol>

    </svg>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="container navbar-inner">

            <a href="{{ route('tenant.dashboard') }}" class="brand">
                <div class="brand-logo">
                    <svg class="icon">
                        <use href="#i-home"></use>
                    </svg>
                </div>

                <div>
                    <div class="brand-name">KOSTGO</div>
                    <div class="brand-subtitle">Portal Penghuni</div>
                </div>
            </a>

            <div class="nav-actions">
                <a href="{{ route('tenant.dashboard') }}" class="back-btn">
                    <svg class="icon">
                        <use href="#i-back"></use>
                    </svg>
                    <span class="back-label">Dashboard</span>
                </a>

                <button
                    id="themeToggle"
                    type="button"
                    class="theme-btn"
                    aria-label="Ganti tema"
                    title="Ganti Dark/Light Mode"
                >
                    <svg class="icon moon-icon">
                        <use href="#i-moon"></use>
                    </svg>

                    <svg class="icon sun-icon">
                        <use href="#i-sun"></use>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <main class="container">

        <div class="eyebrow">
            Portal Penghuni / Layanan Admin
        </div>

        <h1 class="page-title">Layanan Admin</h1>

        <p class="subtitle">
            Sampaikan kendala hunianmu dan pantau perkembangan laporan.
        </p>

        <!-- BANNER CABANG -->
        <section class="banner">
            <div class="banner-content">

                <div class="banner-label">
                    Pusat Bantuan Penghuni
                </div>

                <h2>Halo, {{ $penghuni->nama }}!</h2>

                <p>
                    Ada kerusakan fasilitas, masalah kamar,
                    atau kendala lainnya? Kirim laporan lengkap
                    dengan foto agar pengelola lebih mudah
                    memahami masalahmu.
                </p>

                <div class="banner-chip">
                    <svg class="icon" style="width:16px;height:16px">
                        <use href="#i-pin"></use>
                    </svg>

                    {{ $cabang->nama_cabang }}
                    &middot;
                    Kamar {{ $kamar->nomor_kamar }}
                </div>

            </div>
        </section>

        <!-- STATISTIK -->
        <section class="stats">

            <div class="stat-card">
                <div class="stat-label">
                    <span>Menunggu</span>
                    <svg class="icon">
                        <use href="#i-clipboard"></use>
                    </svg>
                </div>

                <div class="stat-number">
                    {{ $jumlahMenunggu }}
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-label">
                    <span>Diproses</span>
                    <svg class="icon">
                        <use href="#i-headset"></use>
                    </svg>
                </div>

                <div class="stat-number">
                    {{ $jumlahDiproses }}
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-label">
                    <span>Selesai</span>
                    <svg class="icon">
                        <use href="#i-clipboard"></use>
                    </svg>
                </div>

                <div class="stat-number">
                    {{ $jumlahSelesai }}
                </div>
            </div>

        </section>

        <!-- FORMULIR PENGADUAN -->
        <section class="section">

            <h2 class="section-title">Buat Pengaduan Baru</h2>

            <p class="section-desc">
                Jelaskan masalah yang kamu alami.
                Kamu juga bisa melampirkan satu foto bukti.
            </p>

            <div class="panel">

                @if(session('success'))
                    <div class="notice notice-success" role="status">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="notice notice-error" role="alert">
                        Ada informasi yang perlu diperbaiki.
                        Periksa kembali formulir di bawah.
                    </div>
                @endif

                <form
                    id="complaintForm"
                    action="{{ route('tenant.complaints.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="form-grid"
                >
                    @csrf

                    <!-- JUDUL -->
                    <div class="field">
                        <label for="judul">
                            Judul Pengaduan
                        </label>

                        <input
                            type="text"
                            id="judul"
                            name="judul"
                            maxlength="150"
                            minlength="5"
                            required
                            value="{{ old('judul') }}"
                            placeholder="Contoh: AC kamar bocor"
                        >

                        @error('judul')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- ISI -->
                    <div class="field">
                        <label for="isi_pengaduan">
                            Jelaskan Kendala
                        </label>

                        <textarea
                            id="isi_pengaduan"
                            name="isi_pengaduan"
                            minlength="10"
                            maxlength="3000"
                            required
                            placeholder="Ceritakan kendala yang dialami, lokasi masalah, dan sejak kapan terjadi..."
                        >{{ old('isi_pengaduan') }}</textarea>

                        <span class="hint">
                            Minimal 10 karakter, maksimal 3.000 karakter.
                        </span>

                        @error('isi_pengaduan')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- UPLOAD FOTO -->
                    <div class="field">
                        <label for="foto_bukti">
                            Foto Bukti Pengaduan
                            <span class="hint">(Opsional)</span>
                        </label>

                        <div class="upload-box" id="uploadBox">

                            <div class="upload-symbol">
                                <svg class="icon">
                                    <use href="#i-image-plus"></use>
                                </svg>
                            </div>

                            <div class="upload-title">
                                Tambahkan Foto Kendala
                            </div>

                            <p class="upload-description">
                                Pilih atau seret foto ke sini.
                                JPG, JPEG, PNG, atau WebP.
                                Maksimal 2 MB.
                            </p>

                            <input
                                type="file"
                                id="foto_bukti"
                                name="foto_bukti"
                                class="file-input"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                aria-describedby="photoHelp"
                            >

                            <label for="foto_bukti" class="choose-photo">
                                <svg class="icon" style="width:17px;height:17px">
                                    <use href="#i-image"></use>
                                </svg>

                                Pilih Foto
                            </label>

                            <div id="photoHelp" class="hint" style="margin-top:12px">
                                Maksimal satu foto untuk setiap laporan.
                            </div>
                        </div>

                        <!-- PREVIEW FOTO -->
                        <div class="preview" id="photoPreview">

                            <img
                                id="previewImage"
                                alt="Pratinjau foto bukti pengaduan"
                            >

                            <div class="preview-footer">
                                <span class="file-name" id="selectedFileName"></span>

                                <button
                                    type="button"
                                    class="remove-photo"
                                    id="removePhoto"
                                >
                                    <svg class="icon" style="width:16px;height:16px">
                                        <use href="#i-trash"></use>
                                    </svg>

                                    Hapus Pilihan
                                </button>
                            </div>
                        </div>

                        <span
                            class="error"
                            id="photoClientError"
                            role="alert"
                            style="display:none"
                        ></span>

                        @error('foto_bukti')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- TOMBOL KIRIM -->
                    <div>
                        <button
                            type="submit"
                            class="submit-btn"
                            id="submitButton"
                        >
                            <svg class="icon">
                                <use href="#i-send"></use>
                            </svg>

                            Kirim Pengaduan
                        </button>
                    </div>

                </form>
            </div>
        </section>

        <!-- RIWAYAT -->
        <section class="section">

            <h2 class="section-title">Riwayat Pengaduan</h2>

            <p class="section-desc">
                Pantau status dan lihat kembali laporan yang pernah kamu kirim.
            </p>

            @if($pengaduan->count() > 0)

                <div class="history-list">

                    @foreach($pengaduan as $item)

                        <article class="history-card">

                            <div class="history-head">

                                <div>
                                    <h3>{{ $item->judul }}</h3>

                                    <div class="history-date">
                                        Dikirim:
                                        {{ $item->created_at
                                            ? \Carbon\Carbon::parse($item->created_at)
                                                ->translatedFormat('d F Y, H:i')
                                            : '-' }}
                                    </div>
                                </div>

                                <span class="status status-{{ $item->status }}">

                                    @switch($item->status)
                                        @case('menunggu')
                                            Menunggu
                                            @break

                                        @case('diproses')
                                            Diproses
                                            @break

                                        @case('selesai')
                                            Selesai
                                            @break

                                        @default
                                            {{ ucfirst($item->status) }}
                                    @endswitch

                                </span>
                            </div>

                            <p class="history-text">{{ $item->isi_pengaduan }}</p>

                            <!-- FOTO RIWAYAT -->
                            @if(!empty($item->foto_bukti))

                                <div class="history-photo">
                                    <div class="photo-label">
                                        <svg class="icon" style="width:17px;height:17px">
                                            <use href="#i-image"></use>
                                        </svg>

                                        Foto Bukti
                                    </div>

                                    <a
                                        href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->foto_bukti) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        title="Lihat foto ukuran penuh"
                                    >
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->foto_bukti) }}"
                                            alt="Foto bukti pengaduan: {{ $item->judul }}"
                                            loading="lazy"
                                        >
                                    </a>

                                    <div class="hint" style="margin-top:9px">
                                        Klik foto untuk melihat ukuran penuh.
                                    </div>
                                </div>

                            @endif

                        </article>

                    @endforeach

                </div>

            @else

                <div class="empty-state">
                    <svg class="icon">
                        <use href="#i-clipboard"></use>
                    </svg>

                    <h3>Belum Ada Pengaduan</h3>

                    <p>
                        Laporan yang kamu kirim nantinya
                        akan muncul di sini.
                    </p>
                </div>

            @endif

        </section>
    </main>

    <footer>
        &copy; {{ date('Y') }} KOSTGO.
        Portal Penghuni — {{ $cabang->nama_cabang }}
    </footer>

    <script>
        // DARK / LIGHT MODE
        const themeToggle = document.getElementById('themeToggle');

        themeToggle.addEventListener('click', function () {
            const current = document.documentElement.dataset.theme;
            const next = current === 'dark' ? 'light' : 'dark';

            document.documentElement.dataset.theme = next;

            try {
                localStorage.setItem('KostGo-theme', next);
            } catch (error) {}
        });

        // UPLOAD DAN PREVIEW FOTO
        const fileInput = document.getElementById('foto_bukti');
        const uploadBox = document.getElementById('uploadBox');
        const photoPreview = document.getElementById('photoPreview');
        const previewImage = document.getElementById('previewImage');
        const selectedFileName = document.getElementById('selectedFileName');
        const removePhoto = document.getElementById('removePhoto');
        const photoClientError = document.getElementById('photoClientError');
        const complaintForm = document.getElementById('complaintForm');
        const submitButton = document.getElementById('submitButton');

        const maxFileSize = 2 * 1024 * 1024;
        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        let previewUrl = null;

        function showPhotoError(message) {
            photoClientError.textContent = message;
            photoClientError.style.display = 'block';
        }

        function clearPhotoError() {
            photoClientError.textContent = '';
            photoClientError.style.display = 'none';
        }

        function resetPhoto() {
            fileInput.value = '';
            previewImage.removeAttribute('src');
            photoPreview.classList.remove('visible');
            selectedFileName.textContent = '';

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            clearPhotoError();
        }

        function handlePhoto(file) {
            resetPhoto();

            if (!file) {
                return;
            }

            if (!allowedTypes.includes(file.type)) {
                showPhotoError(
                    'Format foto harus JPG, JPEG, PNG, atau WebP.'
                );
                return;
            }

            if (file.size > maxFileSize) {
                showPhotoError(
                    'Ukuran foto maksimal 2 MB. Silakan pilih foto yang lebih kecil.'
                );
                return;
            }

            // Saat file berasal dari drag-and-drop, input harus
            // diisi agar foto benar-benar ikut terkirim.
            const transfer = new DataTransfer();
            transfer.items.add(file);
            fileInput.files = transfer.files;

            previewUrl = URL.createObjectURL(file);
            previewImage.src = previewUrl;

            const fileSizeMB = (file.size / (1024 * 1024))
                .toFixed(2);

            selectedFileName.textContent =
                file.name + ' (' + fileSizeMB + ' MB)';

            photoPreview.classList.add('visible');
        }

        fileInput.addEventListener('change', function () {
            const file = this.files[0];

            handlePhoto(file);
        });

        removePhoto.addEventListener('click', function () {
            resetPhoto();
        });

        // DRAG & DROP
        ['dragenter', 'dragover'].forEach(function (eventName) {
            uploadBox.addEventListener(eventName, function (event) {
                event.preventDefault();
                uploadBox.classList.add('drag-over');
            });
        });

        ['dragleave', 'drop'].forEach(function (eventName) {
            uploadBox.addEventListener(eventName, function (event) {
                event.preventDefault();
                uploadBox.classList.remove('drag-over');
            });
        });

        uploadBox.addEventListener('drop', function (event) {
            const file = event.dataTransfer.files[0];

            handlePhoto(file);
        });

        // CEGAH PENGIRIMAN BERULANG KARENA DOUBLE-CLICK
        complaintForm.addEventListener('submit', function () {
            submitButton.disabled = true;
            submitButton.textContent = 'Mengirim Pengaduan...';
        });

        window.addEventListener('pageshow', function () {
            submitButton.disabled = false;
            submitButton.textContent = 'Kirim Pengaduan';
        });
    </script>

</body>
</html>
