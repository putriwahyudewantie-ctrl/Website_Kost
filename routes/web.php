
<?php

use Illuminate\Support\Facades\Route;

// Controller halaman utama
use App\Http\Controllers\KostController;

// Controller Admin
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\Admin\PenghuniController;

// Controller Penghuni KOSTGO
use App\Http\Controllers\Tenant\TenantDashboardController;
use App\Http\Controllers\Tenant\TenantAuthController;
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
| Route dari kelompok tetap dipertahankan.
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

});


/*
|--------------------------------------------------------------------------
| PORTAL PENGHUNI KOSTGO
|--------------------------------------------------------------------------
| Berlaku untuk Kost Standar, Kost Eksklusif,
| dan Kost Co-Living.
|--------------------------------------------------------------------------
*/

Route::prefix('penghuni')->name('tenant.')->group(function () {

    // Login
    Route::get('/login', [
        TenantAuthController::class,
        'showLogin'
    ])->name('login');

    Route::post('/login', [
        TenantAuthController::class,
        'login'
    ])->name('login.submit');

    // Logout
    Route::post('/logout', [
        TenantAuthController::class,
        'logout'
    ])->middleware('auth')->name('logout');

    // Halaman khusus penghuni yang sudah login
    Route::middleware('auth')->group(function () {

        // Dashboard penghuni
        Route::get('/dashboard', [
            TenantDashboardController::class,
            'index'
        ])->name('dashboard');

        // Informasi Kamar
        Route::get('/kamar', [
            TenantRoomController::class,
            'index'
        ])->name('rooms.index');

        // Layanan Admin — Form dan riwayat pengaduan
        Route::get('/layanan-admin', [
            TenantComplaintController::class,
            'index'
        ])->name('complaints.index');

        // Layanan Admin — Kirim pengaduan
        Route::post('/layanan-admin', [
            TenantComplaintController::class,
            'store'
        ])->name('complaints.store');

        // Portal Pribadi
        Route::get('/portal-pribadi', [
            TenantProfileController::class,
            'index'
        ])->name('profile.index');

    });

});
