<?php

use Illuminate\Support\Facades\Route;

// ==========================================================
// CONTROLLER HALAMAN UTAMA
// ==========================================================

use App\Http\Controllers\KostController;


// ==========================================================
// CONTROLLER ADMIN
// ==========================================================

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\Admin\PenghuniController;
use App\Http\Controllers\Admin\ArsipPembayaranController;
use App\Http\Controllers\Admin\PengingatPembayaranController;
use App\Http\Controllers\Admin\NotifikasiWhatsAppController;
use App\Http\Controllers\Admin\LaporanKeuanganController;
use App\Http\Controllers\Admin\LayananAduanController;


// ==========================================================
// CONTROLLER PORTAL PENGHUNI
// ==========================================================

use App\Http\Controllers\Tenant\TenantAuthController;
use App\Http\Controllers\Tenant\TenantDashboardController;
use App\Http\Controllers\Tenant\TenantRoomController;
use App\Http\Controllers\Tenant\TenantComplaintController;
use App\Http\Controllers\Tenant\TenantProfileController;


// ==========================================================
// HALAMAN UTAMA WEBSITE KOSTGO
// ==========================================================

Route::get('/', [KostController::class, 'landing'])
    ->name('landing');

Route::get('/dashboard', [KostController::class, 'dashboard'])
    ->name('dashboard');


// ==========================================================
// HALAMAN ADMIN
// ==========================================================

Route::prefix('admin')->group(function () {

    // Dashboard admin
    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');


    // ------------------------------------------------------
    // MANAJEMEN KAMAR
    // ------------------------------------------------------

    Route::get('/kamar', [KamarController::class, 'index'])
        ->name('admin.kamar');

    Route::get('/kamar/create', [KamarController::class, 'create'])
        ->name('admin.kamar.create');

    Route::post('/kamar', [KamarController::class, 'store'])
        ->name('admin.kamar.store');

    Route::get('/kamar/{id}/edit', [KamarController::class, 'edit'])
        ->name('admin.kamar.edit');

    Route::put('/kamar/{id}', [KamarController::class, 'update'])
        ->name('admin.kamar.update');

    Route::delete('/kamar/{id}', [KamarController::class, 'destroy'])
        ->name('admin.kamar.destroy');

    Route::get('/kamar/{id}', [KamarController::class, 'show'])
        ->name('admin.kamar.show');


    // ------------------------------------------------------
    // MANAJEMEN PENGHUNI
    // ------------------------------------------------------

    Route::get('/penghuni', [PenghuniController::class, 'index'])
        ->name('admin.penghuni');

    Route::get('/penghuni/create', [PenghuniController::class, 'create'])
        ->name('admin.penghuni.create');

    Route::post('/penghuni', [PenghuniController::class, 'store'])
        ->name('admin.penghuni.store');

    Route::get('/penghuni/{id}/edit', [PenghuniController::class, 'edit'])
        ->name('admin.penghuni.edit');

    Route::put('/penghuni/{id}', [PenghuniController::class, 'update'])
        ->name('admin.penghuni.update');

    Route::get('/penghuni/{id}', [PenghuniController::class, 'show'])
        ->name('admin.penghuni.show');

    Route::put('/penghuni/{id}/nonaktifkan', [
        PenghuniController::class,
        'nonaktifkan',
    ])->name('admin.penghuni.nonaktifkan');


    // ------------------------------------------------------
    // ARSIP PENGHUNI DAN PEMBAYARAN
    // ------------------------------------------------------

    Route::get('/arsip-penghuni', [
        PenghuniController::class,
        'arsip',
    ])->name('admin.penghuni.arsip');

    Route::get('/arsip-pembayaran', [
        ArsipPembayaranController::class,
        'index',
    ])->name('admin.pembayaran.arsip');


    // ------------------------------------------------------
    // PENGINGAT PEMBAYARAN
    // ------------------------------------------------------

    Route::get('/pengingat-pembayaran', [
        PengingatPembayaranController::class,
        'index',
    ])->name('admin.pengingat-pembayaran');


    // ------------------------------------------------------
    // NOTIFIKASI WHATSAPP
    // ------------------------------------------------------

    Route::get('/notifikasi-whatsapp', [
        NotifikasiWhatsAppController::class,
        'index',
    ])->name('admin.notifikasi-whatsapp');


    // ------------------------------------------------------
    // LAPORAN KEUANGAN
    // ------------------------------------------------------

    Route::get('/laporan-keuangan', [
        LaporanKeuanganController::class,
        'index',
    ])->name('admin.laporan-keuangan');


    // ------------------------------------------------------
    // LAYANAN ADUAN ADMIN
    // ------------------------------------------------------

    Route::get('/layanan-aduan', [
        LayananAduanController::class,
        'index',
    ])->name('admin.layanan-aduan');

    Route::patch('/layanan-aduan/{id}/status', [
        LayananAduanController::class,
        'updateStatus',
    ])->name('admin.layanan-aduan.update-status');

});


// ==========================================================
// PORTAL PENGHUNI KOSTGO
// ==========================================================

Route::prefix('penghuni')->name('tenant.')->group(function () {

    // ------------------------------------------------------
    // LOGIN DAN LOGOUT PENGHUNI
    // ------------------------------------------------------

    Route::get('/login', [
        TenantAuthController::class,
        'showLogin',
    ])->name('login');

    Route::post('/login', [
        TenantAuthController::class,
        'login',
    ])->name('login.submit');

    Route::post('/logout', [
        TenantAuthController::class,
        'logout',
    ])->middleware('auth')->name('logout');


    // ------------------------------------------------------
    // HALAMAN PENGHUNI SETELAH LOGIN
    // ------------------------------------------------------

    Route::middleware('auth')->group(function () {

        // Dashboard penghuni
        Route::get('/dashboard', [
            TenantDashboardController::class,
            'index',
        ])->name('dashboard');


        // Informasi kamar penghuni
        Route::get('/kamar', [
            TenantRoomController::class,
            'index',
        ])->name('rooms.index');


        // Layanan pengaduan penghuni
        Route::get('/layanan-admin', [
            TenantComplaintController::class,
            'index',
        ])->name('complaints.index');

        Route::post('/layanan-admin', [
            TenantComplaintController::class,
            'store',
        ])->name('complaints.store');


        // Profil pribadi penghuni
        Route::get('/portal-pribadi', [
            TenantProfileController::class,
            'index',
        ])->name('profile.index');

    });

});