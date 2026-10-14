
<?php

use Illuminate\Support\Facades\Route;

// Controller halaman utama
use App\Http\Controllers\KostController;

// Controller Admin
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\Admin\PenghuniController;
use App\Http\Controllers\Admin\ArsipPembayaranController;
use App\Http\Controllers\Admin\PengingatPembayaranController;
use App\Http\Controllers\Admin\NotifikasiWhatsAppController;
use App\Http\Controllers\Admin\LaporanKeuanganController;

// Controller Portal Penghuni KOSTGO
use App\Http\Controllers\Tenant\TenantAuthController;
use App\Http\Controllers\Tenant\TenantDashboardController;
use App\Http\Controllers\Tenant\TenantRoomController;
use App\Http\Controllers\Tenant\TenantComplaintController;
use App\Http\Controllers\Tenant\TenantProfileController;


/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA WEBSITE KOSTGO
|--------------------------------------------------------------------------
*/

Route::get('/', [KostController::class, 'landing'])
    ->name('landing');

Route::get('/dashboard', [KostController::class, 'dashboard'])
    ->name('dashboard');


/*
|--------------------------------------------------------------------------
| HALAMAN ADMIN
|--------------------------------------------------------------------------
| Semua route Admin kelompok tetap dipertahankan.
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    // Manajemen kamar
    Route::get('/kamar/create', [KamarController::class, 'create'])
        ->name('admin.kamar.create');

    Route::get('/kamar', [KamarController::class, 'index'])
        ->name('admin.kamar');

    Route::get('/kamar/{id}', [KamarController::class, 'show'])
        ->name('admin.kamar.show');

    Route::post('/kamar', [KamarController::class, 'store'])
        ->name('admin.kamar.store');

    Route::get('/kamar/{id}/edit', [KamarController::class, 'edit'])
        ->name('admin.kamar.edit');

    Route::put('/kamar/{id}', [KamarController::class, 'update'])
        ->name('admin.kamar.update');

    Route::delete('/kamar/{id}', [KamarController::class, 'destroy'])
        ->name('admin.kamar.destroy');

    // Manajemen penghuni
    Route::get('/penghuni', [PenghuniController::class, 'index'])
        ->name('admin.penghuni');

    Route::get('/penghuni/create', [PenghuniController::class, 'create'])
        ->name('admin.penghuni.create');

    Route::post('/penghuni', [PenghuniController::class, 'store'])
        ->name('admin.penghuni.store');

    Route::get('/penghuni/{id}', [PenghuniController::class, 'show'])
        ->name('admin.penghuni.show');

    Route::get('/penghuni/{id}/edit', [PenghuniController::class, 'edit'])
        ->name('admin.penghuni.edit');

    Route::put('/penghuni/{id}', [PenghuniController::class, 'update'])
        ->name('admin.penghuni.update');

    Route::put('/penghuni/{id}/nonaktifkan', [
        PenghuniController::class,
        'nonaktifkan'
    ])->name('admin.penghuni.nonaktifkan');

    // Arsip penghuni
    Route::get('/arsip-penghuni', [
        PenghuniController::class,
        'arsip'
    ])->name('admin.penghuni.arsip');

    // Arsip pembayaran
    Route::get('/arsip-pembayaran', [
        ArsipPembayaranController::class,
        'index'
    ])->name('admin.pembayaran.arsip');

    // Pengingat pembayaran
    Route::get('/pengingat-pembayaran', [
        PengingatPembayaranController::class,
        'index'
    ])->name('admin.pengingat-pembayaran');

    // Notifikasi WhatsApp
    Route::get('/notifikasi-whatsapp', [
        NotifikasiWhatsAppController::class,
        'index'
    ])->name('admin.notifikasi-whatsapp');

    // Laporan keuangan
    Route::get('/laporan-keuangan', [
        LaporanKeuanganController::class,
        'index'
    ])->name('admin.laporan-keuangan');

});


/*
|--------------------------------------------------------------------------
| PORTAL PENGHUNI KOSTGO
|--------------------------------------------------------------------------
| Berlaku untuk penghuni:
| 1. Kost Standar
| 2. Kost Eksklusif
| 3. Kost Co-Living
|--------------------------------------------------------------------------
*/

Route::prefix('penghuni')->name('tenant.')->group(function () {

    // Menampilkan halaman login penghuni
    Route::get('/login', [
        TenantAuthController::class,
        'showLogin'
    ])->name('login');

    // Memproses login penghuni
    Route::post('/login', [
        TenantAuthController::class,
        'login'
    ])->name('login.submit');

    // Logout penghuni
    Route::post('/logout', [
        TenantAuthController::class,
        'logout'
    ])->middleware('auth')->name('logout');

    // Halaman yang hanya bisa dibuka setelah login
    Route::middleware('auth')->group(function () {

        // Dashboard penghuni sesuai cabang
        Route::get('/dashboard', [
            TenantDashboardController::class,
            'index'
        ])->name('dashboard');

        // Informasi kamar penghuni
        Route::get('/kamar', [
            TenantRoomController::class,
            'index'
        ])->name('rooms.index');

        // Halaman layanan pengaduan
        Route::get('/layanan-admin', [
            TenantComplaintController::class,
            'index'
        ])->name('complaints.index');

        // Mengirim pengaduan dan foto bukti
        Route::post('/layanan-admin', [
            TenantComplaintController::class,
            'store'
        ])->name('complaints.store');

        // Portal pribadi penghuni
        Route::get('/portal-pribadi', [
            TenantProfileController::class,
            'index'
        ])->name('profile.index');

    });

});
