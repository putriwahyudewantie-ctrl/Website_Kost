@extends('admin.layouts.app')

@section('title', 'Dashboard Pemilik')
@section('page-title', 'Ringkasan Kost')

@push('styles')
    @vite('resources/css/owner/dashboard.css')
@endpush

@section('content')
@php
    $persentaseKamarTerisi = $totalKamar > 0
        ? min(100, round(($kamarTerisi / $totalKamar) * 100))
        : 0;
    $totalPembayaran = $sudahBayar + $belumBayar;
    $persentasePembayaranLunas = $totalPembayaran > 0
        ? round(($sudahBayar / $totalPembayaran) * 100)
        : 0;
@endphp

<div class="owner-dashboard">
    <section class="owner-hero" aria-labelledby="ownerDashboardTitle">
        <div class="hero-copy">
            <p class="hero-label">Panel pemilik · Pantauan keseluruhan</p>
            <h1 class="hero-title" id="ownerDashboardTitle">
                Halo, {{ auth()->user()->name }}
            </h1>
            <p class="hero-description">
                Pantau operasional tanpa mengubah catatan secara langsung. Anda tetap dapat meninjau, menyetujui, atau menolak usulan perubahan dari admin.
            </p>
        </div>
        <div class="hero-date">{{ now()->format('d F Y') }}</div>
    </section>

    <section aria-labelledby="overviewTitle">
        <div class="section-heading">
            <div>
                <h2 id="overviewTitle">Ringkasan properti</h2>
                <p>Data terkini dari seluruh kamar dan aktivitas kost.</p>
            </div>
        </div>

        <div class="overview-grid">
            <article class="overview-card">
                <div class="overview-card-top">
                    <span class="overview-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m3.5 10 8.5-7 8.5 7v10a1 1 0 0 1-1 1h-15a1 1 0 0 1-1-1z"/><path d="M9 21v-7h6v7"/></svg></span>
                    <span class="overview-hint">Semua unit</span>
                </div>
                <p class="overview-label">Total kamar</p>
                <p class="overview-value">{{ number_format($totalKamar, 0, ',', '.') }}</p>
                <p class="overview-note">{{ number_format($kamarTersedia, 0, ',', '.') }} kamar tersedia</p>
            </article>

            <article class="overview-card">
                <div class="overview-card-top">
                    <span class="overview-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 8h16v12H4z"/><path d="M3 4h18v4H3z"/><path d="M9 13h6"/></svg></span>
                    <span class="overview-hint">{{ $persentaseKamarTerisi }}% terisi</span>
                </div>
                <p class="overview-label">Kamar ditempati</p>
                <p class="overview-value">{{ number_format($kamarTerisi, 0, ',', '.') }}</p>
                <p class="overview-note">{{ number_format($kamarPerbaikan, 0, ',', '.') }} kamar dalam perbaikan</p>
            </article>

            <article class="overview-card">
                <div class="overview-card-top">
                    <span class="overview-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3.5 20v-1.5a5.5 5.5 0 0 1 11 0V20z"/><path d="M16 5.5a3 3 0 0 1 0 5.8M17 14a5 5 0 0 1 3.5 4.8V20h-3"/></svg></span>
                    <span class="overview-hint">Status aktif</span>
                </div>
                <p class="overview-label">Total penghuni</p>
                <p class="overview-value">{{ number_format($totalPenghuni, 0, ',', '.') }}</p>
                <p class="overview-note">Penghuni yang tercatat aktif</p>
            </article>

            <article class="overview-card">
                <div class="overview-card-top">
                    <span class="overview-icon warning" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18"/><path d="M7 15h4"/></svg></span>
                    <span class="overview-hint">Perlu perhatian</span>
                </div>
                <p class="overview-label">Belum dibayar</p>
                <p class="overview-value">{{ number_format($belumBayar, 0, ',', '.') }}</p>
                <p class="overview-note">Transaksi menunggu pembayaran</p>
            </article>

            <article class="overview-card">
                <div class="overview-card-top">
                    <span class="overview-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 20V10"/><path d="M10 20V4"/><path d="M16 20v-7"/><path d="M22 20V7"/><path d="M2 20h21"/></svg></span>
                    <span class="overview-hint">Bulan ini</span>
                </div>
                <p class="overview-label">Pemasukan terkonfirmasi</p>
                <p class="overview-value currency">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</p>
                <p class="overview-note">Dari pembayaran yang sudah lunas</p>
            </article>

            <article class="overview-card">
                <div class="overview-card-top">
                    <span class="overview-icon {{ $aduanAktif > 0 ? 'warning' : '' }}" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"/></svg></span>
                    <span class="overview-hint">{{ $aduanAktif > 0 ? 'Perlu dipantau' : 'Terkendali' }}</span>
                </div>
                <p class="overview-label">Aduan aktif</p>
                <p class="overview-value">{{ number_format($aduanAktif, 0, ',', '.') }}</p>
                <p class="overview-note">Laporan menunggu atau sedang diproses</p>
            </article>

            <article class="overview-card">
                <div class="overview-card-top">
                    <span class="overview-icon {{ $jumlahPersetujuanMenunggu > 0 ? 'warning' : '' }}" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16.5 9"/></svg></span>
                    <span class="overview-hint">{{ $jumlahPersetujuanMenunggu > 0 ? 'Menunggu ditinjau' : 'Tidak ada antrean' }}</span>
                </div>
                <p class="overview-label">Persetujuan perubahan</p>
                <p class="overview-value">{{ number_format($jumlahPersetujuanMenunggu, 0, ',', '.') }}</p>
                <p class="overview-note">Usulan admin untuk tipe, harga, atau fasilitas</p>
            </article>
        </div>
    </section>

    <section aria-label="Status kamar dan pembayaran">
        <div class="monitor-grid">
            <article class="monitor-card">
                <h2 class="monitor-title">Kondisi kamar</h2>
                <p class="monitor-subtitle">Perbandingan tingkat hunian dari seluruh kamar terdaftar.</p>
                <div class="progress-track" role="progressbar" aria-label="Persentase kamar terisi" aria-valuenow="{{ $persentaseKamarTerisi }}" aria-valuemin="0" aria-valuemax="100">
                    <span style="width: {{ $persentaseKamarTerisi }}%"></span>
                </div>
                <div class="monitor-summary">
                    <span class="summary-item"><i class="summary-dot"></i>Terisi <strong>{{ number_format($kamarTerisi, 0, ',', '.') }}</strong></span>
                    <span class="summary-item"><i class="summary-dot available"></i>Tersedia <strong>{{ number_format($kamarTersedia, 0, ',', '.') }}</strong></span>
                    <span class="summary-item"><i class="summary-dot maintenance"></i>Perbaikan <strong>{{ number_format($kamarPerbaikan, 0, ',', '.') }}</strong></span>
                </div>
            </article>

            <article class="monitor-card">
                <h2 class="monitor-title">Status pembayaran</h2>
                <p class="monitor-subtitle">Ringkasan transaksi lunas dan yang masih menunggu pembayaran.</p>
                <div class="progress-track payments" role="progressbar" aria-label="Persentase pembayaran lunas" aria-valuenow="{{ $persentasePembayaranLunas }}" aria-valuemin="0" aria-valuemax="100">
                    <span style="width: {{ $persentasePembayaranLunas }}%"></span>
                </div>
                <div class="monitor-summary">
                    <span class="summary-item"><i class="summary-dot"></i>Lunas <strong>{{ number_format($sudahBayar, 0, ',', '.') }}</strong></span>
                    <span class="summary-item"><i class="summary-dot unpaid"></i>Belum dibayar <strong>{{ number_format($belumBayar, 0, ',', '.') }}</strong></span>
                </div>
            </article>
        </div>
    </section>

    <section aria-labelledby="shortcutsTitle">
        <div class="section-heading">
            <div>
                <h2 id="shortcutsTitle">Akses pantauan</h2>
                <p>Data operasional tidak dapat diubah langsung; usulan perubahan admin dapat ditinjau dan disetujui atau ditolak.</p>
            </div>
        </div>

        <div class="quick-links">
            <a class="quick-link" href="{{ route('admin.kamar') }}">
                <span class="quick-link-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m3.5 10 8.5-7 8.5 7v10a1 1 0 0 1-1 1h-15a1 1 0 0 1-1-1z"/><path d="M9 21v-7h6v7"/></svg></span>
                <span class="quick-link-copy"><strong>Data kamar</strong><span>Lihat status dan detail unit</span></span>
            </a>
            <a class="quick-link" href="{{ route('admin.penghuni') }}">
                <span class="quick-link-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3.5 20v-1.5a5.5 5.5 0 0 1 11 0V20z"/><path d="M16 5.5a3 3 0 0 1 0 5.8M17 14a5 5 0 0 1 3.5 4.8V20h-3"/></svg></span>
                <span class="quick-link-copy"><strong>Data penghuni</strong><span>Pantau penghuni aktif</span></span>
            </a>
            <a class="quick-link" href="{{ route('admin.laporan-keuangan') }}">
                <span class="quick-link-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 20V10"/><path d="M10 20V4"/><path d="M16 20v-7"/><path d="M22 20V7"/><path d="M2 20h21"/></svg></span>
                <span class="quick-link-copy"><strong>Laporan keuangan</strong><span>Tinjau pemasukan kost</span></span>
            </a>
            <a class="quick-link" href="{{ route('admin.layanan-aduan') }}">
                <span class="quick-link-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"/></svg></span>
                <span class="quick-link-copy"><strong>Layanan aduan</strong><span>Pantau laporan penghuni</span></span>
            </a>
            <a class="quick-link" href="{{ route('owner.persetujuan-perubahan') }}">
                <span class="quick-link-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16.5 9"/></svg></span>
                <span class="quick-link-copy"><strong>Persetujuan perubahan</strong><span>{{ number_format($jumlahPersetujuanMenunggu, 0, ',', '.') }} usulan menunggu</span></span>
            </a>
        </div>
    </section>
</div>
@endsection
