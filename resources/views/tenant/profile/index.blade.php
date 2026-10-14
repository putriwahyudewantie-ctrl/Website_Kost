
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Pribadi | KOSTGO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        (function () {
            let mode = 'auto';

            try {
                mode = localStorage.getItem('KostGo-theme')
                    || localStorage.getItem('kostgo-theme')
                    || 'auto';
            } catch (error) {}

            const dark = window.matchMedia(
                '(prefers-color-scheme: dark)'
            ).matches;

            document.documentElement.dataset.theme =
                mode === 'dark' || (mode === 'auto' && dark)
                    ? 'dark'
                    : 'light';
        })();
    </script>

    <style>
        :root {
            color-scheme: light;
            --bg: #f5f9f8;
            --surface: #ffffff;
            --surface-soft: #f7faf9;
            --text: #183c49;
            --muted: #6b858d;
            --primary: #237f8c;
            --border: #deebe9;
            --soft: #eaf5f3;
            --shadow: 0 8px 30px rgba(25,76,83,.045);
        }

        :root[data-theme="dark"] {
            color-scheme: dark;
            --bg: #101e29;
            --surface: #1b303d;
            --surface-soft: #213a46;
            --text: #eaf5f5;
            --muted: #adc7ce;
            --primary: #8bd9db;
            --border: #344b59;
            --soft: #254451;
            --shadow: 0 8px 30px rgba(0,0,0,.10);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font: 15px/1.65 'DM Sans', Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        h1, h2, h3, .brand-name, .big-number {
            font-family: 'Manrope', sans-serif;
        }

        h1, h2, h3, p {
            margin-top: 0;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font: inherit;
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

        .nav-inner {
            min-height: 80px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .brand {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .brand-mark {
            width: 43px;
            height: 43px;
            background: #238c8d;
            border-radius: 13px;
            color: white;
            display: grid;
            place-items: center;
        }

        .brand-name {
            font-size: 19px;
            font-weight: 800;
            line-height: 1.3;
        }

        .brand-sub {
            font-size: 12px;
            color: var(--muted);
        }

        .nav-actions {
            display: flex;
            gap: 9px;
            align-items: center;
        }

        .back-btn, .theme-btn {
            min-height: 40px;
            border: 1px solid var(--border);
            border-radius: 11px;
            background: var(--surface);
            color: var(--text);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .back-btn {
            font-size: 13px;
            font-weight: 700;
            padding: 0 14px;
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
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-size: 12px;
            font-weight: 800;
            color: var(--primary);
        }

        h1 {
            margin: 10px 0 6px;
            font-size: clamp(27px, 4vw, 38px);
            letter-spacing: -1px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 14px;
        }

        .hero {
            margin-top: 27px;
            padding: 35px;
            background: linear-gradient(115deg,#205d81,#258e92,#42a98e);
            color: white;
            border-radius: 22px;
            position: relative;
            overflow: hidden;
        }

        .hero:after {
            content: '';
            position: absolute;
            width: 260px;
            height: 260px;
            right: -110px;
            top: -125px;
            border-radius: 50%;
            background: rgba(255,255,255,.07);
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-label {
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #d9f6f0;
            font-weight: 800;
            font-size: 12px;
        }

        .hero h2 {
            font-size: clamp(23px,3vw,31px);
            margin: 10px 0 6px;
        }

        .hero p {
            color: #e1f6f3;
            font-size: 14px;
            margin: 0;
        }

        .branch-chip {
            display: inline-flex;
            gap: 7px;
            align-items: center;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.28);
            border-radius: 30px;
            padding: 7px 14px;
            font-size: 12px;
            font-weight: 700;
            margin-top: 19px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 16px;
            margin-top: 22px;
        }

        .summary-card, .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: var(--shadow);
        }

        .summary-card {
            padding: 20px;
        }

        .summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
        }

        .big-number {
            font-size: clamp(19px,2.5vw,26px);
            font-weight: 800;
            margin-top: 12px;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .summary-note {
            font-size: 12px;
            color: var(--muted);
            margin-top: 6px;
        }

        .section {
            margin-top: 34px;
        }

        .section-heading {
            margin-bottom: 17px;
        }

        .section-heading h2 {
            font-size: 21px;
            letter-spacing: -.5px;
            margin-bottom: 4px;
        }

        .section-heading p {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 0;
        }

        .panel {
            padding: 25px;
        }

        .details {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 0 28px;
        }

        .detail {
            border-bottom: 1px solid var(--border);
            padding: 15px 0;
            min-width: 0;
        }

        .detail-label {
            display: block;
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 4px;
        }

        .detail-value {
            font-size: 14px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .notice {
            background: var(--soft);
            border: 1px solid var(--border);
            padding: 14px 17px;
            border-radius: 12px;
            font-size: 13px;
            color: var(--muted);
            margin-top: 18px;
        }

        .table-scroll {
            overflow-x: auto;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            min-width: 650px;
            font-size: 13px;
        }

        thead {
            background: var(--surface-soft);
            color: var(--muted);
        }

        th {
            text-align: left;
            padding: 14px;
            font-weight: 800;
            font-size: 12px;
        }

        td {
            padding: 16px 14px;
            border-top: 1px solid var(--border);
            vertical-align: middle;
        }

        td strong {
            font-weight: 800;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border-radius: 30px;
            padding: 5px 10px;
            font-weight: 800;
            font-size: 11px;
            white-space: nowrap;
        }

        .status:before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .status-unpaid {
            background: #fff1d9;
            color: #93621d;
        }

        .status-paid {
            background: #ddf5e7;
            color: #19774e;
        }

        .empty {
            text-align: center;
            padding: 38px 20px;
            color: var(--muted);
        }

        .empty-icon {
            display: grid;
            place-items: center;
            margin: 0 auto 14px;
            width: 52px;
            height: 52px;
            border-radius: 15px;
            background: var(--soft);
            color: var(--primary);
        }

        .empty h3 {
            color: var(--text);
            font-size: 16px;
            margin-bottom: 5px;
        }

        .empty p {
            font-size: 13px;
            margin-bottom: 0;
        }

        .small-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            font-size: 13px;
            font-weight: 800;
            margin-top: 15px;
        }

        footer {
            border-top: 1px solid var(--border);
            color: var(--muted);
            text-align: center;
            font-size: 12px;
            padding: 24px;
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

            .summary-grid {
                grid-template-columns: 1fr;
            }

            .details {
                grid-template-columns: 1fr;
            }

            .hero, .panel {
                padding: 21px;
            }

            .hero h2 {
                font-size: 25px;
            }
        }

        @media (max-width: 430px) {
            .back-label {
                display: none;
            }

            .back-btn {
                width: 40px;
                padding: 0;
            }

            .brand-name {
                font-size: 17px;
            }
        }
    </style>
</head>

<body>

    <!-- Ikon garis KOSTGO -->
    <svg xmlns="http://www.w3.org/2000/svg" style="display:none">

        <symbol id="i-house" viewBox="0 0 24 24">
            <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V10Z"/>
            <path d="M9 21v-8h6v8"/>
        </symbol>

        <symbol id="i-arrow" viewBox="0 0 24 24">
            <path d="m12 19-7-7 7-7M5 12h14"/>
        </symbol>

        <symbol id="i-moon" viewBox="0 0 24 24">
            <path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/>
        </symbol>

        <symbol id="i-sun" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="4"/>
            <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/>
        </symbol>

        <symbol id="i-user" viewBox="0 0 24 24">
            <circle cx="12" cy="8" r="4"/>
            <path d="M4 21a8 8 0 0 1 16 0"/>
        </symbol>

        <symbol id="i-wallet" viewBox="0 0 24 24">
            <rect x="3" y="5" width="18" height="15" rx="3"/>
            <path d="M3 9h18M16 15h2"/>
        </symbol>

        <symbol id="i-calendar" viewBox="0 0 24 24">
            <rect x="3" y="5" width="18" height="16" rx="2"/>
            <path d="M7 3v4M17 3v4M3 10h18"/>
        </symbol>

        <symbol id="i-receipt" viewBox="0 0 24 24">
            <path d="M5 3h14v18l-3-2-4 2-4-2-3 2V3Z"/>
            <path d="M9 8h6M9 12h6"/>
        </symbol>

        <symbol id="i-pin" viewBox="0 0 24 24">
            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
            <circle cx="12" cy="10" r="2.5"/>
        </symbol>

        <symbol id="i-bed" viewBox="0 0 24 24">
            <path d="M3 18v-7m18 7v-7M3 14h18v4H3zM5 14V7h14v7"/>
        </symbol>

    </svg>

    <!-- Navigasi -->
    <header class="navbar">
        <div class="container nav-inner">

            <a href="{{ route('tenant.dashboard') }}" class="brand">
                <div class="brand-mark">
                    <svg class="icon"><use href="#i-house"/></svg>
                </div>

                <div>
                    <div class="brand-name">KOSTGO</div>
                    <div class="brand-sub">Portal Penghuni</div>
                </div>
            </a>

            <div class="nav-actions">
                <a href="{{ route('tenant.dashboard') }}" class="back-btn">
                    <svg class="icon"><use href="#i-arrow"/></svg>
                    <span class="back-label">Dashboard</span>
                </a>

                <button
                    id="themeToggle"
                    type="button"
                    class="theme-btn"
                    title="Ganti Dark/Light Mode"
                    aria-label="Ganti tema"
                >
                    <svg class="icon moon-icon">
                        <use href="#i-moon"/>
                    </svg>
                    <svg class="icon sun-icon">
                        <use href="#i-sun"/>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <main class="container">

        <div class="eyebrow">
            Portal Penghuni / Portal Pribadi
        </div>

        <h1>Portal Pribadi</h1>

        <p class="subtitle">
            Kelola dan pantau informasi pribadi serta pembayaran hunianmu.
        </p>

        <!-- Sambutan -->
        <section class="hero">
            <div class="hero-content">

                <div class="hero-label">
                    Akun Penghuni KOSTGO
                </div>

                <h2>Halo, {{ $penghuni->nama }}!</h2>

                <p>
                    Ini adalah ruang pribadimu untuk melihat
                    informasi sewa dan transaksi kost.
                </p>

                <div class="branch-chip">
                    <svg class="icon" style="width:16px;height:16px">
                        <use href="#i-pin"/>
                    </svg>

                    {{ $cabang->nama_cabang }}
                    &middot;
                    Kamar {{ $kamar->nomor_kamar }}
                </div>

            </div>
        </section>

        <!-- Ringkasan -->
        <section class="summary-grid">

            <div class="summary-card">
                <div class="summary-top">
                    <span>Kamar Saya</span>
                    <svg class="icon"><use href="#i-bed"/></svg>
                </div>

                <div class="big-number">
                    {{ $kamar->nomor_kamar }}
                </div>

                <div class="summary-note">
                    {{ $kamar->tipe_kamar ?? 'Tipe kamar belum diisi' }}
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-top">
                    <span>Total Tagihan Tercatat</span>
                    <svg class="icon"><use href="#i-wallet"/></svg>
                </div>

                <div class="big-number">
                    Rp {{ number_format((float) $totalTagihan, 0, ',', '.') }}
                </div>

                <div class="summary-note">
                    {{ $tagihan->count() }} tagihan belum dibayar
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-top">
                    <span>Total Pembayaran Tercatat</span>
                    <svg class="icon"><use href="#i-receipt"/></svg>
                </div>

                <div class="big-number">
                    Rp {{ number_format((float) $totalDibayar, 0, ',', '.') }}
                </div>

                <div class="summary-note">
                    {{ $riwayatPembayaran->count() }} transaksi sudah dibayar
                </div>
            </div>

        </section>

        <!-- Profil -->
        <section class="section">
            <div class="section-heading">
                <h2>Profil Penghuni</h2>
                <p>Data pribadi yang tercatat pada sistem KOSTGO.</p>
            </div>

            <div class="panel">
                <div class="details">

                    <div class="detail">
                        <span class="detail-label">Nama Lengkap</span>
                        <span class="detail-value">
                            {{ $penghuni->nama }}
                        </span>
                    </div>

                    <div class="detail">
                        <span class="detail-label">Email Akun</span>
                        <span class="detail-value">
                            {{ auth()->user()->email }}
                        </span>
                    </div>

                    <div class="detail">
                        <span class="detail-label">Nomor HP</span>
                        <span class="detail-value">
                            {{ $penghuni->no_hp ?: 'Belum diisi' }}
                        </span>
                    </div>

                    <div class="detail">
                        <span class="detail-label">Alamat Asal</span>
                        <span class="detail-value">
                            {{ $penghuni->alamat ?: 'Belum diisi' }}
                        </span>
                    </div>

                    <div class="detail">
                        <span class="detail-label">Status Penghuni</span>
                        <span class="detail-value">
                            {{ $penghuni->status === 'aktif' ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </div>

                    <div class="detail">
                        <span class="detail-label">Cabang Kost</span>
                        <span class="detail-value">
                            {{ $cabang->nama_cabang }}
                        </span>
                    </div>

                </div>
            </div>
        </section>

        <!-- Informasi Sewa -->
        <section class="section">
            <div class="section-heading">
                <h2>Informasi Sewa</h2>
                <p>Rincian kamar dan masa tinggal yang terdaftar.</p>
            </div>

            <div class="panel">

                <div class="details">

                    <div class="detail">
                        <span class="detail-label">Nomor Kamar</span>
                        <span class="detail-value">
                            {{ $kamar->nomor_kamar }}
                        </span>
                    </div>

                    <div class="detail">
                        <span class="detail-label">Tipe Kamar</span>
                        <span class="detail-value">
                            {{ $kamar->tipe_kamar ?? '-' }}
                        </span>
                    </div>

                    <div class="detail">
                        <span class="detail-label">Harga Kamar Tercatat</span>
                        <span class="detail-value">
                            Rp {{ number_format((float) $kamar->harga, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="detail">
                        <span class="detail-label">Status Kamar</span>
                        <span class="detail-value">
                            @switch($kamar->status)
                                @case('tersedia')
                                    Tersedia
                                    @break

                                @case('terisi')
                                    Terisi
                                    @break

                                @case('perbaikan')
                                    Dalam Perbaikan
                                    @break

                                @default
                                    {{ ucfirst($kamar->status) }}
                            @endswitch
                        </span>
                    </div>

                    <div class="detail">
                        <span class="detail-label">Tanggal Masuk</span>
                        <span class="detail-value">
                            {{ $penghuni->tanggal_masuk
                                ? \Carbon\Carbon::parse($penghuni->tanggal_masuk)->translatedFormat('d F Y')
                                : 'Belum ditentukan' }}
                        </span>
                    </div>

                    <div class="detail">
                        <span class="detail-label">Tanggal Keluar Tercatat</span>
                        <span class="detail-value">
                            {{ $penghuni->tanggal_keluar
                                ? \Carbon\Carbon::parse($penghuni->tanggal_keluar)->translatedFormat('d F Y')
                                : 'Belum ditentukan' }}
                        </span>
                    </div>

                </div>

                <div class="notice">
                    Tanggal keluar ditampilkan sesuai database.
                    Jika tanggalnya sudah lewat tetapi statusmu
                    masih aktif, konfirmasikan data sewa kepada admin.
                    Harga kamar juga belum otomatis berarti tagihan
                    sudah diterbitkan.
                </div>

                <a
                    href="{{ route('tenant.rooms.index') }}"
                    class="small-link"
                >
                    Lihat detail Informasi Kamar &rarr;
                </a>

            </div>
        </section>

        <!-- Tagihan -->
        <section class="section">
            <div class="section-heading">
                <h2>Tagihan Belum Dibayar</h2>
                <p>Daftar tagihan yang sudah tercatat di sistem.</p>
            </div>

            <div class="panel">

                @if($tagihan->count() > 0)

                    <div class="table-scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID Tagihan</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($tagihan as $item)
                                    <tr>
                                        <td>#{{ $item->id }}</td>

                                        <td>
                                            {{ $item->tanggal_jatuh_tempo
                                                ? \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->translatedFormat('d M Y')
                                                : '-' }}
                                        </td>

                                        <td>
                                            <strong>
                                                Rp {{ number_format((float) $item->jumlah, 0, ',', '.') }}
                                            </strong>
                                        </td>

                                        <td>
                                            <span class="status status-unpaid">
                                                Belum Bayar
                                            </span>
                                        </td>

                                        <td>
                                            {{ $item->keterangan ?: '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                @else

                    <div class="empty">
                        <div class="empty-icon">
                            <svg class="icon">
                                <use href="#i-wallet"/>
                            </svg>
                        </div>

                        <h3>Belum Ada Tagihan Tercatat</h3>

                        <p>
                            Saat ini belum ada tagihan berstatus
                            belum bayar yang terdaftar atas akunmu.
                        </p>
                    </div>

                @endif

            </div>
        </section>

        <!-- Riwayat Pembayaran -->
        <section class="section">
            <div class="section-heading">
                <h2>Riwayat Pembayaran</h2>
                <p>Transaksi yang tercatat sudah dibayar.</p>
            </div>

            <div class="panel">

                @if($riwayatPembayaran->count() > 0)

                    <div class="table-scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID Transaksi</th>
                                    <th>Tanggal Bayar</th>
                                    <th>Jumlah</th>
                                    <th>Metode</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($riwayatPembayaran as $item)
                                    <tr>
                                        <td>#{{ $item->id }}</td>

                                        <td>
                                            {{ $item->tanggal_bayar
                                                ? \Carbon\Carbon::parse($item->tanggal_bayar)->translatedFormat('d M Y')
                                                : '-' }}
                                        </td>

                                        <td>
                                            <strong>
                                                Rp {{ number_format((float) $item->jumlah, 0, ',', '.') }}
                                            </strong>
                                        </td>

                                        <td>
                                            {{ $item->metode_pembayaran ?: '-' }}
                                        </td>

                                        <td>
                                            <span class="status status-paid">
                                                Sudah Bayar
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="notice">
                        Unduh bukti pembayaran PDF akan tersedia
                        setelah fitur dokumen transaksi diaktifkan.
                    </div>

                @else

                    <div class="empty">
                        <div class="empty-icon">
                            <svg class="icon">
                                <use href="#i-receipt"/>
                            </svg>
                        </div>

                        <h3>Belum Ada Riwayat Pembayaran</h3>

                        <p>
                            Transaksi pembayaranmu akan tampil di sini
                            setelah dicatat oleh pengelola.
                        </p>
                    </div>

                @endif

            </div>
        </section>

    </main>

    <footer>
        &copy; {{ date('Y') }} KOSTGO.
        Portal Penghuni — {{ $cabang->nama_cabang }}
    </footer>

    <script>
        const themeToggle = document.getElementById('themeToggle');

        themeToggle.addEventListener('click', function () {
            const current = document.documentElement.dataset.theme;
            const next = current === 'dark' ? 'light' : 'dark';

            document.documentElement.dataset.theme = next;

            try {
                localStorage.setItem('KostGo-theme', next);
            } catch (error) {}
        });
    </script>

</body>
</html>
