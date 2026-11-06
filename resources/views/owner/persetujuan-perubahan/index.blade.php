@extends('admin.layouts.app')

@section('title', 'Persetujuan Perubahan Kamar')
@section('page-title', 'Persetujuan Perubahan')

@section('content')
@push('styles')
    @vite('resources/css/owner/persetujuan-perubahan/index.css')
@endpush

<div class="approval-page">
    <header class="approval-heading">
        <div>
            <h1>Persetujuan perubahan kamar</h1>
            <p>Tinjau dan setujui atau tolak usulan tipe, harga, dan fasilitas dari admin. Perubahan hanya diterapkan setelah disetujui; Anda tidak mengubah catatan operasional secara langsung.</p>
        </div>
        <span class="approval-count">{{ number_format($jumlahMenunggu, 0, ',', '.') }} menunggu</span>
    </header>

    <nav class="approval-filters" aria-label="Filter permintaan perubahan">
        <a class="approval-filter {{ $filter === 'pending' ? 'active' : '' }}"
           href="{{ route('owner.persetujuan-perubahan') }}"
           @if ($filter === 'pending') aria-current="page" @endif>
            Menunggu ({{ number_format($jumlahMenunggu, 0, ',', '.') }})
        </a>
        <a class="approval-filter {{ $filter === 'history' ? 'active' : '' }}"
           href="{{ route('owner.persetujuan-perubahan', ['filter' => 'history']) }}"
           @if ($filter === 'history') aria-current="page" @endif>
            Riwayat selesai
        </a>
    </nav>

    @if (session('success'))
        <div class="approval-alert success" role="status">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="approval-alert error" role="alert">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="approval-alert error" role="alert">{{ $errors->first() }}</div>
    @endif

    <div class="approval-list">
        @forelse ($permintaan as $item)
            @php
                $oldData = $item->data_lama;
                $newData = $item->data_baru;
                $isPending = $item->status === 'menunggu';
            @endphp
            <article class="approval-card">
                <header class="approval-card-header">
                    <div>
                        <h2 class="approval-room">
                            {{ $item->kamar?->nomor_kamar ?? 'Kamar dihapus' }}
                            @if ($item->kamar)
                                <span class="text-muted fw-medium">· {{ $item->kamar->tipe_kamar }}</span>
                            @endif
                        </h2>
                        <p class="approval-meta">
                            Diajukan {{ $item->created_at?->format('d/m/Y H:i') ?? '-' }}
                            oleh {{ $item->pemohon?->name ?? 'Admin' }}
                        </p>
                    </div>
                    <span class="approval-status {{ $item->status }}">{{ $item->status }}</span>
                </header>

                <div class="approval-diff">
                    <div class="approval-field">
                        <span>Tipe kamar</span>
                        <div class="approval-values">
                            <del>{{ $oldData['tipe_kamar'] }}</del>
                            <strong>{{ $newData['tipe_kamar'] }}</strong>
                        </div>
                    </div>
                    <div class="approval-field">
                        <span>Harga per bulan</span>
                        <div class="approval-values">
                            <del>Rp {{ number_format((float) $oldData['harga'], 0, ',', '.') }}</del>
                            <strong>Rp {{ number_format((float) $newData['harga'], 0, ',', '.') }}</strong>
                        </div>
                    </div>
                    <div class="approval-field">
                        <span>Fasilitas / keterangan</span>
                        <div class="approval-values">
                            <del>{{ $oldData['keterangan'] ?: 'Belum ada' }}</del>
                            <strong>{{ $newData['keterangan'] ?: 'Dihapus' }}</strong>
                        </div>
                    </div>
                </div>

                @if ($isPending && $item->kamar)
                    <div class="approval-actions">
                        <form method="POST" action="{{ route('owner.persetujuan-perubahan.approve', $item->id) }}">
                            @csrf
                            <button class="approval-button approve" type="submit"
                                    onclick="return confirm('Setujui dan terapkan perubahan kamar ini?')">
                                Setujui perubahan
                            </button>
                        </form>

                        <form class="approval-reject" method="POST"
                              action="{{ route('owner.persetujuan-perubahan.reject', $item->id) }}">
                            @csrf
                            <textarea name="catatan_pemilik" maxlength="1000"
                                      placeholder="Catatan penolakan (opsional)"></textarea>
                            <button class="approval-button reject" type="submit"
                                    onclick="return confirm('Tolak permintaan perubahan kamar ini?')">
                                Tolak
                            </button>
                        </form>
                    </div>
                @elseif (!$isPending)
                    <p class="approval-review-note">
                        {{ ucfirst($item->status) }}
                        {{ $item->peninjau?->name ? 'oleh '.$item->peninjau->name : '' }}
                        {{ $item->ditinjau_pada?->format('d/m/Y H:i') ? '· '.$item->ditinjau_pada->format('d/m/Y H:i') : '' }}
                        @if ($item->catatan_pemilik)
                            <br>Catatan: {{ $item->catatan_pemilik }}
                        @endif
                    </p>
                @endif
            </article>
        @empty
            <div class="approval-empty">
                <strong>{{ $filter === 'history' ? 'Belum ada riwayat persetujuan' : 'Tidak ada usulan yang menunggu' }}</strong>
                {{ $filter === 'history' ? 'Usulan yang telah disetujui atau ditolak akan tampil di sini.' : 'Usulan perubahan dari admin akan muncul di sini untuk ditinjau.' }}
            </div>
        @endforelse
    </div>

    @if ($permintaan->hasPages())
        <div class="approval-pagination">{{ $permintaan->links() }}</div>
    @endif
</div>
@endsection
