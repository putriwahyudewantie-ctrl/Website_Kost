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

@push('styles')
    @vite('resources/css/admin/dashboard.css')
@endpush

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
                    <span class="w-100"></span>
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
                    <span class="w-100"></span>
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
                    <span class="w-100 {{ $belumBayar > 0 ? 'stat-progress-warning' : '' }}"></span>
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