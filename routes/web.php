<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ArsipPembayaranController;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\Admin\LaporanKeuanganController;
use App\Http\Controllers\Admin\LayananAduanController;
use App\Http\Controllers\Admin\NotifikasiWhatsAppController;
use App\Http\Controllers\Admin\PenghuniController;
use App\Http\Controllers\Admin\PengingatPembayaranController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\Tenant\TenantComplaintController;
use App\Http\Controllers\Tenant\TenantDashboardController;
use App\Http\Controllers\Tenant\TenantProfileController;
use App\Http\Controllers\Tenant\TenantRoomController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
    Route::get('/daftar', [SessionController::class, 'registration'])->name('register');
    Route::post('/daftar', [SessionController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.store');
});

Route::get('/', fn () => view('welcome'))->name('landing');
Route::get('/landing', fn () => redirect()->route('landing'));
Route::get('/penghuni/login', fn () => redirect()->route('login'))->name('tenant.login');
Route::get('/admin/daftar', fn () => redirect()
    ->route('login')
    ->with('status', 'Pendaftaran akun admin tidak tersedia. Masuk menggunakan akun admin yang sudah disiapkan.'))
    ->name('admin.register');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [SessionController::class, 'dashboard'])->name('dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::middleware('role:admin')->group(function () {
            Route::get('/dashboard', [AdminController::class, 'dashboard'])
                ->name('dashboard');

            Route::get('/kamar/create', [KamarController::class, 'create'])->name('kamar.create');
            Route::post('/kamar', [KamarController::class, 'store'])->name('kamar.store');
            Route::get('/kamar/{id}/edit', [KamarController::class, 'edit'])->name('kamar.edit');
            Route::put('/kamar/{id}', [KamarController::class, 'update'])->name('kamar.update');
            Route::delete('/kamar/{id}', [KamarController::class, 'destroy'])->name('kamar.destroy');

            Route::get('/penghuni/create', [PenghuniController::class, 'create'])->name('penghuni.create');
            Route::post('/penghuni', [PenghuniController::class, 'store'])->name('penghuni.store');
            Route::get('/penghuni/{id}/edit', [PenghuniController::class, 'edit'])->name('penghuni.edit');
            Route::put('/penghuni/{id}', [PenghuniController::class, 'update'])->name('penghuni.update');
            Route::put('/penghuni/{id}/nonaktifkan', [
                PenghuniController::class,
                'nonaktifkan',
            ])->name('penghuni.nonaktifkan');

            Route::get('/notifikasi-whatsapp', [NotifikasiWhatsAppController::class, 'index'])
                ->name('notifikasi-whatsapp');
            Route::patch('/layanan-aduan/{id}/status', [
                LayananAduanController::class,
                'updateStatus',
            ])->name('layanan-aduan.update-status');
        });

        Route::middleware('role:admin,pemilik')->group(function () {
            Route::get('/kamar', [KamarController::class, 'index'])->name('kamar');
            Route::get('/kamar/{id}', [KamarController::class, 'show'])->name('kamar.show');

            Route::get('/penghuni', [PenghuniController::class, 'index'])->name('penghuni');
            Route::get('/penghuni/{id}', [PenghuniController::class, 'show'])->name('penghuni.show');
            Route::get('/arsip-penghuni', [PenghuniController::class, 'arsip'])
                ->name('penghuni.arsip');

            Route::get('/arsip-pembayaran', [ArsipPembayaranController::class, 'index'])
                ->name('pembayaran.arsip');
            Route::get('/pengingat-pembayaran', [PengingatPembayaranController::class, 'index'])
                ->name('pengingat-pembayaran');
            Route::get('/laporan-keuangan', [LaporanKeuanganController::class, 'index'])
                ->name('laporan-keuangan');
            Route::get('/layanan-aduan', [LayananAduanController::class, 'index'])
                ->name('layanan-aduan');
        });
    });

    Route::get('/pemilik/dashboard', [AdminController::class, 'dashboard'])
        ->middleware('role:pemilik')
        ->name('owner.dashboard');

    Route::prefix('penghuni')
        ->name('tenant.')
        ->middleware('role:tenant')
        ->group(function () {
            Route::get('/dashboard', [TenantDashboardController::class, 'index'])
                ->name('dashboard');
            Route::get('/kamar', [TenantRoomController::class, 'index'])
                ->name('rooms.index');
            Route::get('/layanan-admin', [TenantComplaintController::class, 'index'])
                ->name('complaints.index');
            Route::post('/layanan-admin', [TenantComplaintController::class, 'store'])
                ->name('complaints.store');
            Route::get('/portal-pribadi', [TenantProfileController::class, 'index'])
                ->name('profile.index');
        });
});
