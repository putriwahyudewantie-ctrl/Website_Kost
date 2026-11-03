@extends('admin.layouts.app')

@section('title', auth()->user()->role === 'pemilik' ? 'Dashboard Pemilik' : 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')

@php
    $totalKamar = $totalKamar ?? 0;
    $kamarTerisi = $kamarTerisi ?? 0;
    $totalPenghuni = $totalPenghuni ?? 0;
    $belumBayar = $belumBayar ?? 0;
    $sudahBayar = $sudahBayar ?? 0;
    $akunPenghuniBelumTerhubung = $akunPenghuniBelumTerhubung ?? 0;

    $kamarKosong = max(0, $totalKamar - $kamarTerisi);

    $persentaseKamar = $totalKamar > 0
        ? min(100, max(0, ($kamarTerisi / $totalKamar) * 100))
        : 0;

    $totalTransaksi = $sudahBayar + $belumBayar;

    $persentasePembayaran = $totalTransaksi > 0
        ? round(($sudahBayar / $totalTransaksi) * 100)
        : 0;
@endphp

<style>
/* ================================
   DASHBOARD KOSTGO
   Tema Earth Tone
================================ */

.dashboard,
.dashboard * {
    box-sizing: border-box;
}

.dashboard {
    width: 100%;
    max-width: 1440px;
    margin: 0 auto;
    color: var(--text);
}

.dashboard h1,
.dashboard h2,
.dashboard h3,
.dashboard p {
    overflow-wrap: anywhere;
}

/* ================================
   BANNER SAMBUTAN
================================ */

.dashboard .welcome-panel {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    min-height: 190px;
    padding: 30px 32px;
    margin-bottom: 24px;
    overflow: hidden;

    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 18px;
    box-shadow: var(--shadow);
}

.dashboard .welcome-panel::after {
    position: absolute;
    top: -95px;
    right: 8%;
    width: 260px;
    height: 260px;
    content: "";

    border: 1px solid var(--line);
    border-radius: 50%;

    box-shadow:
        0 0 0 28px color-mix(in srgb, var(--line) 25%, transparent),
        0 0 0 58px color-mix(in srgb, var(--line) 15%, transparent);

    pointer-events: none;
}

.dashboard .welcome-content {
    position: relative;
    z-index: 1;
    min-width: 0;
}

.dashboard .welcome-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;

    padding: 7px 12px;
    margin: 0 0 14px;

    color: var(--muted);
    background: var(--page);
    border: 1px solid var(--line);
    border-radius: 999px;

    font-size: 12px;
    font-weight: 700;
}

.dashboard .welcome-dot {
    width: 8px;
    height: 8px;
    flex-shrink: 0;

    background: #84916d;
    border-radius: 50%;
}

.dashboard .welcome-title {
    margin: 0;

    color: var(--text);

    font-size: clamp(23px, 2.4vw, 32px);
    font-weight: 800;
    letter-spacing: -.7px;
    line-height: 1.3;
}

.dashboard .welcome-title span {
    color: var(--muted);
}

.dashboard .welcome-description {
    max-width: 680px;
    margin: 10px 0 0;

    color: var(--muted);

    font-size: 14px;
    line-height: 1.7;
}

.dashboard .welcome-decoration {
    position: relative;
    z-index: 1;

    display: flex;
    align-items: center;
    justify-content: center;

    width: 62px;
    height: 62px;
    flex: 0 0 62px;

    background: var(--page);
    border: 1px solid var(--line);
    border-radius: 16px;

    font-size: 28px;
}

/* ================================
   JUDUL BAGIAN
================================ */

.dashboard .section-heading {
    margin-bottom: 14px;
}

.dashboard .section-eyebrow {
    margin: 0 0 5px;

    color: var(--muted);

    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
}

.dashboard .section-title {
    margin: 0;

    color: var(--text);

    font-size: 21px;
    font-weight: 800;
    line-height: 1.4;
}

.dashboard .section-description {
    margin: 5px 0 0;

    color: var(--muted);

    font-size: 13px;
    line-height: 1.6;
}

/* ================================
   KARTU STATISTIK
================================ */

.dashboard .stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;

    margin-bottom: 26px;
}

.dashboard .stat-card {
    display: flex;
    flex-direction: column;

    min-width: 0;
    min-height: 180px;
    padding: 20px;

    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 16px;
    box-shadow: var(--shadow);

    transition:
        transform .2s ease,
        border-color .2s ease;
}

.dashboard .stat-card:hover {
    transform: translateY(-2px);
    border-color: #a19c86;
}

.dashboard .stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.dashboard .stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 40px;
    height: 40px;
    flex: 0 0 40px;

    background: var(--page);
    border: 1px solid var(--line);
    border-radius: 11px;

    font-size: 19px;
}

.dashboard .stat-tag {
    max-width: 100%;
    padding: 5px 8px;

    color: var(--muted);
    background: var(--page);
    border: 1px solid var(--line);
    border-radius: 7px;

    font-size: 10px;
    font-weight: 700;
    text-align: center;
    line-height: 1.4;
}

.dashboard .stat-label {
    margin: 17px 0 5px;

    color: var(--muted);

    font-size: 12px;
    font-weight: 700;
    line-height: 1.5;
}

.dashboard .stat-number {
    margin: 0;

    color: var(--text);

    font-size: 31px;
    font-weight: 800;
    letter-spacing: -.7px;
    line-height: 1.3;
}

.dashboard .stat-description {
    margin: 7px 0 12px;

    color: var(--muted);

    font-size: 11px;
    line-height: 1.5;
}

.dashboard .stat-progress {
    height: 5px;
    margin-top: auto;
    overflow: hidden;

    background: var(--page);
    border-radius: 20px;
}

.dashboard .stat-progress span {
    display: block;
    height: 100%;

    background: #84916d;
    border-radius: inherit;
}

/* ================================
   NOTIFIKASI AKUN
================================ */

.dashboard .account-notice {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;

    padding: 18px 20px;
    margin-bottom: 26px;

    background: var(--surface);
    border: 1px solid var(--line);
    border-left: 4px solid #a19c78;
    border-radius: 13px;
    box-shadow: var(--shadow);
}

.dashboard .notice-content {
    min-width: 0;
}

.dashboard .notice-title {
    margin: 0;

    color: var(--text);

    font-size: 15px;
    font-weight: 800;
    line-height: 1.5;
}

.dashboard .notice-description {
    margin: 5px 0 0;

    color: var(--muted);

    font-size: 12px;
    line-height: 1.6;
}

.dashboard .notice-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    min-height: 40px;
    padding: 0 15px;
    flex-shrink: 0;

    color: var(--surface-solid);
    background: var(--accent);
    border: 1px solid var(--accent);
    border-radius: 9px;

    font-size: 12px;
    font-weight: 800;
    text-decoration: none;

    transition: background .2s ease;
}

.dashboard .notice-button:hover {
    color: var(--surface-solid);
    background: var(--accent-hover);
}

html[data-theme="dark"] .dashboard .notice-button {
    color: #20211d;
}

.dashboard .account-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;

    padding: 8px 11px;

    color: var(--success-text);
    background: var(--success-bg);
    border-radius: 8px;

    font-size: 11px;
    font-weight: 700;
}

.dashboard .account-status::before {
    width: 7px;
    height: 7px;
    content: "";

    background: #84916d;
    border-radius: 50%;
}

/* ================================
   GRAFIK STATISTIK
================================ */

.dashboard .chart-section {
    margin-bottom: 14px;
}

.dashboard .chart-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    align-items: stretch;
    gap: 18px;
}

.dashboard .chart-card {
    display: flex;
    flex-direction: column;

    min-width: 0;
    padding: 22px;

    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 16px;
    box-shadow: var(--shadow);
}

.dashboard .chart-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
}

.dashboard .chart-heading-content {
    min-width: 0;
}

.dashboard .chart-title {
    margin: 0;

    color: var(--text);

    font-size: 16px;
    font-weight: 800;
    line-height: 1.5;
}

.dashboard .chart-description {
    margin: 5px 0 0;

    color: var(--muted);

    font-size: 12px;
    line-height: 1.6;
}

.dashboard .chart-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 40px;
    height: 40px;
    flex: 0 0 40px;

    background: var(--page);
    border: 1px solid var(--line);
    border-radius: 11px;

    font-size: 18px;
}

.dashboard .chart-container {
    position: relative;

    width: 100%;
    height: 220px;
    margin: 12px 0;
}

.dashboard .chart-center-label {
    position: absolute;
    top: 50%;
    left: 50%;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    width: 42%;

    pointer-events: none;
    text-align: center;
    transform: translate(-50%, -50%);
}

.dashboard .chart-center-label strong {
    color: var(--text);

    font-size: 27px;
    font-weight: 800;
    letter-spacing: -.5px;
    line-height: 1.3;
}

.dashboard .chart-center-label span {
    margin-top: 4px;

    color: var(--muted);

    font-size: 11px;
    line-height: 1.5;
}

.dashboard .chart-summary {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;

    padding-top: 14px;
    margin-top: auto;

    border-top: 1px solid var(--line);
}

.dashboard .chart-summary-item {
    display: grid;
    grid-template-columns: 9px minmax(0, 1fr);
    align-items: center;
    gap: 5px;

    min-width: 0;

    color: var(--muted);

    font-size: 11px;
    line-height: 1.5;
}

.dashboard .chart-summary-item strong {
    grid-column: 2;

    color: var(--text);

    font-size: 18px;
    font-weight: 800;
    line-height: 1.4;
}

.dashboard .legend-dot {
    width: 8px;
    height: 8px;

    grid-row: span 2;

    border-radius: 50%;
}

.dashboard .legend-occupied {
    background: #84916d;
}

.dashboard .legend-available {
    background: #c9c5b9;
}

.dashboard .legend-paid {
    background: #719681;
}

.dashboard .legend-unpaid {
    background: #c58d65;
}

/* ================================
   RESPONSIF LAPTOP
================================ */

@media (max-width: 1100px) {
    .dashboard .stats-grid {
        gap: 12px;
    }

    .dashboard .stat-card {
        padding: 16px;
    }

    .dashboard .stat-number {
        font-size: 27px;
    }

    .dashboard .chart-card {
        padding: 18px;
    }

    .dashboard .chart-container {
        height: 195px;
    }
}

/* ================================
   RESPONSIF TABLET DAN HP
================================ */

@media (max-width: 760px) {
    .dashboard .welcome-panel {
        min-height: 0;
        padding: 22px;
    }

    .dashboard .welcome-description {
        font-size: 13px;
    }

    .dashboard .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .dashboard .stat-card {
        min-height: 155px;
    }

    .dashboard .chart-grid {
        grid-template-columns: 1fr;
    }

    .dashboard .chart-container {
        height: 210px;
    }

    .dashboard .account-notice {
        align-items: flex-start;
        flex-direction: column;
    }

    .dashboard .notice-button {
        width: 100%;
    }
}

/* ================================
   RESPONSIF HP KECIL
================================ */

@media (max-width: 480px) {
    .dashboard .welcome-panel {
        gap: 12px;
        padding: 17px;
        margin-bottom: 20px;
    }

    .dashboard .welcome-title {
        font-size: 21px;
    }

    .dashboard .welcome-description {
        font-size: 12px;
    }

    .dashboard .welcome-decoration {
        width: 42px;
        height: 42px;
        flex-basis: 42px;
        font-size: 21px;
    }

    .dashboard .section-title {
        font-size: 19px;
    }

    .dashboard .stats-grid {
        gap: 9px;
        margin-bottom: 21px;
    }

    .dashboard .stat-card {
        min-height: 148px;
        padding: 13px;
    }

    .dashboard .stat-icon {
        width: 32px;
        height: 32px;
        flex-basis: 32px;
        font-size: 16px;
    }

    .dashboard .stat-tag {
        padding: 4px 6px;
        font-size: 9px;
    }

    .dashboard .stat-label {
        margin-top: 13px;
        font-size: 11px;
    }

    .dashboard .stat-number {
        font-size: 25px;
    }

    .dashboard .stat-description {
        font-size: 10px;
    }

    .dashboard .chart-card {
        padding: 16px;
    }

    .dashboard .chart-container {
        height: 180px;
    }

    .dashboard .chart-title {
        font-size: 15px;
    }

    .dashboard .chart-summary {
        gap: 8px;
    }
}

/* ================================
   AKSESIBILITAS
================================ */

@media (prefers-reduced-motion: reduce) {
    .dashboard .stat-card,
    .dashboard .notice-button {
        transition: none;
    }

    .dashboard .stat-card:hover {
        transform: none;
    }
}
</style>

<div class="dashboard">

    {{-- BANNER SAMBUTAN --}}
    <section class="welcome-panel">
        <div class="welcome-content">

            <p class="welcome-eyebrow">
                <span class="welcome-dot"></span>
                Sistem KostGo Aktif
            </p>

            <h1 class="welcome-title">
                Selamat datang kembali,
                <span>{{ auth()->user()->name }}</span>!
            </h1>

            <p class="welcome-description">
                Berikut ringkasan operasional kost, ketersediaan kamar,
                dan status pembayaran hari ini.
            </p>

        </div>

        <div class="welcome-decoration" aria-hidden="true">
            🏡
        </div>
    </section>

    {{-- STATISTIK UTAMA --}}
    <section>

        <div class="section-heading">
            <p class="section-eyebrow">Ringkasan utama</p>

            <h2 class="section-title">
                Gambaran Kost
            </h2>

            <p class="section-description">
                Pantau kondisi kamar, penghuni, dan pembayaran kost.
            </p>
        </div>

        <div class="stats-grid">

            {{-- TOTAL KAMAR --}}
            <article class="stat-card">

                <div class="stat-top">
                    <div class="stat-icon" aria-hidden="true">🏠</div>
                    <span class="stat-tag">Keseluruhan</span>
                </div>

                <p class="stat-label">Total Kamar</p>

                <h3 class="stat-number">
                    {{ number_format($totalKamar, 0, ',', '.') }}
                </h3>

                <p class="stat-description">
                    Jumlah kamar yang terdaftar.
                </p>

                <div class="stat-progress" aria-hidden="true">
                    <span style="width: 100%"></span>
                </div>

            </article>

            {{-- KAMAR TERISI --}}
            <article class="stat-card">

                <div class="stat-top">
                    <div class="stat-icon" aria-hidden="true">🛏️</div>
                    <span class="stat-tag">Tingkat hunian</span>
                </div>

                <p class="stat-label">Kamar Terisi</p>

                <h3 class="stat-number">
                    {{ number_format($kamarTerisi, 0, ',', '.') }}
                </h3>

                <p class="stat-description">
                    {{ number_format($persentaseKamar, 1, ',', '.') }}%
                    kamar sedang ditempati.
                </p>

                <div class="stat-progress" aria-hidden="true">
                    <span style="width: {{ $persentaseKamar }}%"></span>
                </div>

            </article>

            {{-- TOTAL PENGHUNI --}}
            <article class="stat-card">

                <div class="stat-top">
                    <div class="stat-icon" aria-hidden="true">👥</div>
                    <span class="stat-tag">Aktif</span>
                </div>

                <p class="stat-label">Total Penghuni</p>

                <h3 class="stat-number">
                    {{ number_format($totalPenghuni, 0, ',', '.') }}
                </h3>

                <p class="stat-description">
                    Jumlah penghuni aktif.
                </p>

                <div class="stat-progress" aria-hidden="true">
                    <span style="width: 100%"></span>
                </div>

            </article>

            {{-- TAGIHAN BELUM DIBAYAR --}}
            <article class="stat-card">

                <div class="stat-top">
                    <div class="stat-icon" aria-hidden="true">💳</div>

                    <span class="stat-tag">
                        {{ $belumBayar > 0 ? 'Perlu dipantau' : 'Terkendali' }}
                    </span>
                </div>

                <p class="stat-label">Belum Dibayar</p>

                <h3 class="stat-number">
                    {{ number_format($belumBayar, 0, ',', '.') }}
                </h3>

                <p class="stat-description">
                    Transaksi yang menunggu pembayaran.
                </p>

                <div class="stat-progress" aria-hidden="true">
                    <span style="width: 100%; background: {{ $belumBayar > 0 ? '#c58d65' : '#84916d' }};"></span>
                </div>

            </article>

        </div>
    </section>

    {{-- PEMBERITAHUAN AKUN ADMIN --}}
    @if (auth()->user()->role === 'admin')

        <section class="account-notice">

            <div class="notice-content">

                <p class="section-eyebrow">
                    Administrasi akun
                </p>

                <h2 class="notice-title">
                    {{ number_format($akunPenghuniBelumTerhubung, 0, ',', '.') }}
                    akun belum terhubung
                </h2>

                <p class="notice-description">
                    Hubungkan akun yang sudah mendaftar dengan data penghuni.
                </p>

            </div>

            @if ($akunPenghuniBelumTerhubung > 0)

                <a
                    href="{{ route('admin.penghuni.create') }}"
                    class="notice-button"
                >
                    Hubungkan akun
                    <span aria-hidden="true">↗</span>
                </a>

            @else

                <span class="account-status">
                    Semua akun sudah terhubung
                </span>

            @endif

        </section>

    @endif

    {{-- GRAFIK STATISTIK --}}
    <section class="chart-section">

        <div class="section-heading">

            <p class="section-eyebrow">
                Visualisasi data
            </p>

            <h2 class="section-title">
                Statistik Kost
            </h2>

            <p class="section-description">
                Keterisian kamar dan status pembayaran.
            </p>

        </div>

        <div class="chart-grid">

            {{-- GRAFIK KETERISIAN KAMAR --}}
            <article class="chart-card">

                <div class="chart-header">

                    <div class="chart-heading-content">

                        <h3 class="chart-title">
                            Keterisian Kamar
                        </h3>

                        <p class="chart-description">
                            Perbandingan kamar terisi dan belum terisi.
                        </p>

                    </div>

                    <div class="chart-icon" aria-hidden="true">
                        🏠
                    </div>

                </div>

                <div class="chart-container">

                    <canvas
                        id="kamarChart"
                        aria-label="Grafik keterisian kamar"
                        role="img"
                    ></canvas>

                    <div class="chart-center-label" aria-hidden="true">

                        <strong>
                            {{ number_format($persentaseKamar, 0, ',', '.') }}%
                        </strong>

                        <span>Kamar terisi</span>

                    </div>

                </div>

                <div class="chart-summary">

                    <div class="chart-summary-item">

                        <span class="legend-dot legend-occupied"></span>

                        Kamar terisi

                        <strong>
                            {{ number_format($kamarTerisi, 0, ',', '.') }}
                        </strong>

                    </div>

                    <div class="chart-summary-item">

                        <span class="legend-dot legend-available"></span>

                        Belum terisi

                        <strong>
                            {{ number_format($kamarKosong, 0, ',', '.') }}
                        </strong>

                    </div>

                </div>

            </article>

            {{-- GRAFIK PEMBAYARAN --}}
            <article class="chart-card">

                <div class="chart-header">

                    <div class="chart-heading-content">

                        <h3 class="chart-title">
                            Status Pembayaran
                        </h3>

                        <p class="chart-description">
                            Perbandingan transaksi lunas dan belum dibayar.
                        </p>

                    </div>

                    <div class="chart-icon" aria-hidden="true">
                        💳
                    </div>

                </div>

                <div class="chart-container">

                    <canvas
                        id="pembayaranChart"
                        aria-label="Grafik status pembayaran"
                        role="img"
                    ></canvas>

                    <div class="chart-center-label" aria-hidden="true">

                        <strong>
                            {{ $persentasePembayaran }}%
                        </strong>

                        <span>Sudah dibayar</span>

                    </div>

                </div>

                <div class="chart-summary">

                    <div class="chart-summary-item">

                        <span class="legend-dot legend-paid"></span>

                        Sudah dibayar

                        <strong>
                            {{ number_format($sudahBayar, 0, ',', '.') }}
                        </strong>

                    </div>

                    <div class="chart-summary-item">

                        <span class="legend-dot legend-unpaid"></span>

                        Belum dibayar

                        <strong>
                            {{ number_format($belumBayar, 0, ',', '.') }}
                        </strong>

                    </div>

                </div>

            </article>

        </div>

    </section>

</div>

{{-- LIBRARY CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
(function () {
    function initKostGoCharts() {

        if (typeof Chart === 'undefined') {
            console.error('Chart.js tidak berhasil dimuat.');
            return;
        }

        const kamarCanvas = document.getElementById('kamarChart');
        const pembayaranCanvas = document.getElementById('pembayaranChart');

        if (!kamarCanvas || !pembayaranCanvas) {
            return;
        }

        // Hapus grafik lama jika inisialisasi dijalankan kembali.
        if (Chart.getChart(kamarCanvas)) {
            Chart.getChart(kamarCanvas).destroy();
        }

        if (Chart.getChart(pembayaranCanvas)) {
            Chart.getChart(pembayaranCanvas).destroy();
        }

        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '74%',

            animation: {
                duration: 500
            },

            plugins: {
                legend: {
                    display: false
                },

                tooltip: {
                    backgroundColor: '#292a24',
                    titleColor: '#ffffff',
                    bodyColor: '#ffffff',
                    padding: 10,
                    cornerRadius: 8,
                    displayColors: true
                }
            }
        };

        // Grafik keterisian kamar.
        new Chart(kamarCanvas, {
            type: 'doughnut',

            data: {
                labels: [
                    'Kamar terisi',
                    'Belum terisi'
                ],

                datasets: [{
                    data: [
                        {{ $kamarTerisi }},
                        {{ $kamarKosong }}
                    ],

                    backgroundColor: [
                        '#84916d',
                        '#c9c5b9'
                    ],

                    borderWidth: 0,
                    hoverOffset: 4,
                    spacing: 3,
                    borderRadius: 4
                }]
            },

            options: {
                ...commonOptions,

                plugins: {
                    ...commonOptions.plugins,

                    tooltip: {
                        ...commonOptions.plugins.tooltip,

                        callbacks: {
                            label: function (context) {
                                return context.label + ': ' +
                                    context.raw + ' kamar';
                            }
                        }
                    }
                }
            }
        });

        // Grafik status pembayaran.
        new Chart(pembayaranCanvas, {
            type: 'doughnut',

            data: {
                labels: [
                    'Sudah dibayar',
                    'Belum dibayar'
                ],

                datasets: [{
                    data: [
                        {{ $sudahBayar }},
                        {{ $belumBayar }}
                    ],

                    backgroundColor: [
                        '#719681',
                        '#c58d65'
                    ],

                    borderWidth: 0,
                    hoverOffset: 4,
                    spacing: 3,
                    borderRadius: 4
                }]
            },

            options: {
                ...commonOptions,

                plugins: {
                    ...commonOptions.plugins,

                    tooltip: {
                        ...commonOptions.plugins.tooltip,

                        callbacks: {
                            label: function (context) {
                                return context.label + ': ' +
                                    context.raw + ' transaksi';
                            }
                        }
                    }
                }
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initKostGoCharts,
            { once: true }
        );
    } else {
        initKostGoCharts();
    }
})();
</script>

@endsection