
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Kamar | KOSTGO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        (function () {
            const saved = localStorage.getItem('KostGo-theme')
                ?? localStorage.getItem('kostgo-theme')
                ?? localStorage.getItem('kosthub-theme');

            const preferredDark = window.matchMedia(
                '(prefers-color-scheme: dark)'
            ).matches;

            document.documentElement.dataset.theme =
                saved === 'dark' || saved === 'light'
                    ? saved
                    : (preferredDark ? 'dark' : 'light');
        })();
    </script>

    <style>
        :root {
            font-family: 'DM Sans', sans-serif;
            color-scheme: light;

            --bg: #f3f7f8;
            --surface: #ffffff;
            --surface-soft: #f6f9fa;
            --text: #16333e;
            --muted: #6b808a;
            --border: #dfebec;
            --primary: #167f82;
            --primary-dark: #12686c;
            --primary-soft: #e5f5f2;
            --shadow: 0 15px 50px rgba(18, 56, 65, .055);

            --available-bg: #e8f6f1;
            --available-text: #187d61;
            --occupied-bg: #e9f2fc;
            --occupied-text: #2568a8;
            --repair-bg: #fff3df;
            --repair-text: #a56b18;
        }

        :root[data-theme="dark"] {
            color-scheme: dark;

            --bg: #0d1b25;
            --surface: #152934;
            --surface-soft: #1b3540;
            --text: #edf8f8;
            --muted: #a4bac2;
            --border: #2b4650;
            --primary: #69d2bf;
            --primary-dark: #92e5d4;
            --primary-soft: #1c403f;
            --shadow: 0 18px 50px rgba(0, 0, 0, .13);

            --available-bg: #1a4139;
            --available-text: #8ee3c3;
            --occupied-bg: #1a3850;
            --occupied-text: #a2d4ff;
            --repair-bg: #4a3824;
            --repair-text: #ffdaa1;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }

        button, a {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            width: min(1160px, calc(100% - 40px));
            margin-inline: auto;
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

        .topbar {
            border-bottom: 1px solid var(--border);
            background: var(--surface);
        }

        .topbar-inner {
            min-height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: #167f82;
            color: #ffffff;
        }

        .brand-name {
            font: 800 22px 'Manrope', sans-serif;
            letter-spacing: -.8px;
        }

        .brand-name span {
            color: var(--primary);
        }

        .brand-sub {
            font-size: 11px;
            color: var(--muted);
            letter-spacing: .5px;
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .theme-btn, .back-btn {
            border: 1px solid var(--border);
            background: var(--surface-soft);
            color: var(--text);
            border-radius: 12px;
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .theme-btn {
            width: 42px;
        }

        .back-btn {
            padding: 0 15px;
            font-size: 13px;
            font-weight: 700;
        }

        main {
            padding: 38px 0 72px;
        }

        .eyebrow {
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            color: var(--primary);
        }

        h1, h2, h3, p {
            margin-top: 0;
        }

        h1, h2, h3 {
            font-family: 'Manrope', sans-serif;
        }

        h1 {
            margin: 9px 0;
            font-size: clamp(26px, 4vw, 38px);
            letter-spacing: -1.3px;
        }

        .subtitle {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
        }

        .hero {
            margin-top: 27px;
            padding: 29px;
            border-radius: 22px;
            background: linear-gradient(125deg, #12536b, #178b81);
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .hero::after {
            content: '';
            position: absolute;
            width: 250px;
            height: 250px;
            border: 45px solid rgba(255,255,255,.07);
            border-radius: 50%;
            right: -90px;
            top: -125px;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-label {
            font-size: 12px;
            color: #c4f2e9;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .hero h2 {
            font-size: clamp(24px, 3vw, 33px);
            margin: 9px 0 7px;
            letter-spacing: -1px;
        }

        .hero p {
            color: #e0f4f3;
            margin: 0;
            font-size: 14px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-top: 24px;
        }

        .stat-card {
            padding: 20px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: var(--shadow);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
        }

        .stat-number {
            font: 800 31px 'Manrope', sans-serif;
            margin-top: 9px;
            line-height: 1.25;
        }

        .section {
            margin-top: 33px;
        }

        .section-head {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 15px;
        }

        .section-head h2 {
            margin: 0 0 4px;
            font-size: 20px;
            letter-spacing: -.5px;
        }

        .section-head p {
            color: var(--muted);
            margin: 0;
            font-size: 13px;
        }

        .detail-card {
            border: 1px solid var(--border);
            background: var(--surface);
            border-radius: 20px;
            padding: 24px;
            box-shadow: var(--shadow);
        }

        .room-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
        }

        .room-heading h3 {
            font-size: 24px;
            margin: 0;
        }

        .room-heading p {
            margin: 2px 0 0;
            color: var(--muted);
            font-size: 13px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 17px 30px;
        }

        .detail-item {
            padding-top: 14px;
            border-top: 1px solid var(--border);
        }

        .detail-label {
            display: block;
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 5px;
        }

        .detail-value {
            display: block;
            font-size: 14px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .note {
            margin: 18px 0 0;
            padding: 13px 15px;
            border-radius: 12px;
            background: var(--surface-soft);
            color: var(--muted);
            font-size: 13px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status::before {
            content: '';
            width: 7px;
            height: 7px;
            background: currentColor;
            border-radius: 50%;
        }

        .status-tersedia {
            background: var(--available-bg);
            color: var(--available-text);
        }

        .status-terisi {
            background: var(--occupied-bg);
            color: var(--occupied-text);
        }

        .status-perbaikan {
            background: var(--repair-bg);
            color: var(--repair-text);
        }

        .filter-group {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .filter-btn {
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--muted);
            border-radius: 10px;
            padding: 9px 14px;
            font-size: 12px;
            font-weight: 800;
        }

        .filter-btn.active {
            background: var(--primary-soft);
            border-color: var(--primary);
            color: var(--primary);
        }

        .rooms-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .room-card {
            padding: 19px;
            border: 1px solid var(--border);
            background: var(--surface);
            border-radius: 17px;
            box-shadow: var(--shadow);
        }

        .room-card-head {
            display: flex;
            align-items: start;
            justify-content: space-between;
            gap: 10px;
        }

        .room-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            background: var(--primary-soft);
            color: var(--primary);
            display: grid;
            place-items: center;
        }

        .room-number {
            font: 800 21px 'Manrope', sans-serif;
            margin: 15px 0 3px;
        }

        .room-type {
            color: var(--muted);
            font-size: 12px;
            margin: 0;
        }

        .room-bottom {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 9px;
            margin-top: 21px;
            padding-top: 14px;
            border-top: 1px solid var(--border);
        }

        .room-price {
            font-size: 14px;
            font-weight: 800;
        }

        .room-price-label {
            font-size: 11px;
            color: var(--muted);
        }

        .own-room {
            font-size: 11px;
            color: var(--primary);
            font-weight: 800;
        }

        .empty-state {
            display: none;
            padding: 30px;
            border: 1px dashed var(--border);
            border-radius: 16px;
            color: var(--muted);
            text-align: center;
        }

        footer {
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            padding: 22px;
            border-top: 1px solid var(--border);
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

        @media (max-width: 800px) {
            .rooms-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .section-head {
                align-items: start;
                flex-direction: column;
            }
        }

        @media (max-width: 560px) {
            .container {
                width: min(100% - 28px, 1160px);
            }

            .topbar-inner {
                min-height: 72px;
            }

            .brand-name {
                font-size: 19px;
            }

            .back-label {
                display: none;
            }

            .hero, .detail-card {
                padding: 20px;
            }

            .stats {
                gap: 9px;
            }

            .stat-card {
                padding: 13px;
            }

            .stat-top {
                font-size: 11px;
            }

            .stat-number {
                font-size: 24px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
                gap: 11px;
            }

            .rooms-grid {
                grid-template-columns: 1fr;
            }

            .room-heading {
                align-items: start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <svg xmlns="http://www.w3.org/2000/svg" style="display:none">
        <symbol id="i-house" viewBox="0 0 24 24">
            <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V10Z"/>
            <path d="M9 21v-8h6v8"/>
        </symbol>

        <symbol id="i-arrow-left" viewBox="0 0 24 24">
            <path d="m12 19-7-7 7-7M5 12h14"/>
        </symbol>

        <symbol id="i-moon" viewBox="0 0 24 24">
            <path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/>
        </symbol>

        <symbol id="i-sun" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="4"/>
            <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/>
        </symbol>

        <symbol id="i-door" viewBox="0 0 24 24">
            <path d="M5 21V4a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v17M3 21h18"/>
            <path d="M15 12h.01"/>
        </symbol>

        <symbol id="i-check" viewBox="0 0 24 24">
            <path d="m5 12 4 4L19 6"/>
        </symbol>

        <symbol id="i-tool" viewBox="0 0 24 24">
            <path d="M14.7 6.3a5 5 0 0 0-6.4 6.4L3 17.6 6.4 21l5.3-5.3a5 5 0 0 0 6.4-6.4L15 12l-3-3 2.7-2.7Z"/>
        </symbol>
    </svg>

    <header class="topbar">
        <div class="container topbar-inner">

            <a href="{{ route('tenant.dashboard') }}" class="brand">
                <div class="brand-mark">
                    <svg class="icon" width="23" height="23">
                        <use href="#i-house"></use>
                    </svg>
                </div>

                <div>
                    <div class="brand-name">KOST<span>GO</span></div>
                    <div class="brand-sub">PORTAL PENGHUNI</div>
                </div>
            </a>

            <div class="top-actions">
                <a href="{{ route('tenant.dashboard') }}" class="back-btn">
                    <svg class="icon" width="17" height="17">
                        <use href="#i-arrow-left"></use>
                    </svg>
                    <span class="back-label">Dashboard</span>
                </a>

                <button
                    type="button"
                    class="theme-btn"
                    id="themeToggle"
                    aria-label="Ganti tema tampilan"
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

        <div class="eyebrow">Portal Penghuni / Informasi Kamar</div>

        <h1>Informasi Kamar</h1>

        <p class="subtitle">
            Lihat detail kamar dan informasi hunian di cabang kost kamu.
        </p>

        <section class="hero">
            <div class="hero-content">
                <div class="hero-label">Cabang Hunian Kamu</div>

                <h2>{{ $cabang->nama_cabang }}</h2>

                <p>
                    Halo, {{ $penghuni->nama }}!
                    Berikut informasi kamar di {{ $cabang->nama_cabang }}.
                </p>
            </div>
        </section>

        <section class="stats">

            <div class="stat-card">
                <div class="stat-top">
                    <span>Kamar Tersedia</span>
                    <svg class="icon">
                        <use href="#i-check"></use>
                    </svg>
                </div>
                <div class="stat-number">{{ $jumlahKosong }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span>Kamar Terisi</span>
                    <svg class="icon">
                        <use href="#i-door"></use>
                    </svg>
                </div>
                <div class="stat-number">{{ $jumlahTerisi }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span>Perbaikan</span>
                    <svg class="icon">
                        <use href="#i-tool"></use>
                    </svg>
                </div>
                <div class="stat-number">{{ $jumlahPerbaikan }}</div>
            </div>

        </section>

        <section class="section">
            <div class="section-head">
                <div>
                    <h2>Kamar Saya</h2>
                    <p>Informasi kamar yang terhubung dengan akunmu.</p>
                </div>
            </div>

            <div class="detail-card">

                <div class="room-heading">
                    <div>
                        <h3>Kamar {{ $kamar->nomor_kamar }}</h3>
                        <p>{{ $cabang->nama_cabang }}</p>
                    </div>

                    <span class="status status-{{ $kamar->status }}">
                        {{ match($kamar->status) {
                            'tersedia' => 'Tersedia',
                            'terisi' => 'Terisi',
                            'perbaikan' => 'Perbaikan',
                            default => 'Tidak diketahui'
                        } }}
                    </span>
                </div>

                <div class="detail-grid">

                    <div class="detail-item">
                        <span class="detail-label">Nomor Kamar</span>
                        <span class="detail-value">{{ $kamar->nomor_kamar }}</span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Tipe Kamar</span>
                        <span class="detail-value">{{ $kamar->tipe_kamar ?? '-' }}</span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Harga Kamar</span>
                        <span class="detail-value">
                            Rp {{ number_format((float) $kamar->harga, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Cabang Kost</span>
                        <span class="detail-value">{{ $cabang->nama_cabang }}</span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Nama Penghuni</span>
                        <span class="detail-value">{{ $penghuni->nama }}</span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Tanggal Masuk</span>
                        <span class="detail-value">
                            {{ $penghuni->tanggal_masuk
                                ? \Carbon\Carbon::parse($penghuni->tanggal_masuk)->translatedFormat('d F Y')
                                : '-' }}
                        </span>
                    </div>

                </div>

                @if(!empty($kamar->keterangan))
                    <p class="note">
                        <strong>Keterangan kamar:</strong>
                        {{ $kamar->keterangan }}
                    </p>
                @endif

            </div>
        </section>

        <section class="section">

            <div class="section-head">
                <div>
                    <h2>Daftar Kamar Cabang</h2>
                    <p>
                        Seluruh kamar yang terdaftar di
                        {{ $cabang->nama_cabang }}.
                    </p>
                </div>

                <div class="filter-group" role="group" aria-label="Filter status kamar">
                    <button type="button" class="filter-btn active" data-filter="semua">
                        Semua
                    </button>

                    <button type="button" class="filter-btn" data-filter="tersedia">
                        Tersedia
                    </button>

                    <button type="button" class="filter-btn" data-filter="terisi">
                        Terisi
                    </button>

                    <button type="button" class="filter-btn" data-filter="perbaikan">
                        Perbaikan
                    </button>
                </div>
            </div>

            <div class="rooms-grid" id="roomsGrid">
                @forelse($daftarKamar as $item)

                    <article
                        class="room-card"
                        data-status="{{ $item->status }}"
                    >
                        <div class="room-card-head">

                            <div class="room-icon">
                                <svg class="icon">
                                    <use href="#i-door"></use>
                                </svg>
                            </div>

                            <span class="status status-{{ $item->status }}">
                                {{ match($item->status) {
                                    'tersedia' => 'Tersedia',
                                    'terisi' => 'Terisi',
                                    'perbaikan' => 'Perbaikan',
                                    default => 'Tidak diketahui'
                                } }}
                            </span>

                        </div>

                        <h3 class="room-number">
                            {{ $item->nomor_kamar }}
                        </h3>

                        <p class="room-type">
                            {{ $item->tipe_kamar ?? 'Tipe belum tersedia' }}
                        </p>

                        <div class="room-bottom">
                            <div>
                                <div class="room-price">
                                    Rp {{ number_format((float) $item->harga, 0, ',', '.') }}
                                </div>
                                <div class="room-price-label">Harga kamar</div>
                            </div>

                            @if($item->id == $kamar->id)
                                <span class="own-room">Kamar Kamu</span>
                            @endif
                        </div>
                    </article>

                @empty
                    <p>Belum ada kamar di cabang ini.</p>
                @endforelse
            </div>

            <div class="empty-state" id="emptyState">
                Tidak ada kamar dengan status yang dipilih.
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
            localStorage.setItem('KostGo-theme', next);
        });

        const filterButtons = document.querySelectorAll('.filter-btn');
        const roomCards = document.querySelectorAll('.room-card');
        const emptyState = document.getElementById('emptyState');

        filterButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                const selected = button.dataset.filter;
                let visibleCount = 0;

                filterButtons.forEach(function (item) {
                    item.classList.remove('active');
                    item.setAttribute('aria-pressed', 'false');
                });

                button.classList.add('active');
                button.setAttribute('aria-pressed', 'true');

                roomCards.forEach(function (card) {
                    const visible = selected === 'semua'
                        || card.dataset.status === selected;

                    card.hidden = !visible;

                    if (visible) {
                        visibleCount++;
                    }
                });

                emptyState.style.display =
                    visibleCount === 0 ? 'block' : 'none';
            });
        });
    </script>

</body>
</html>
