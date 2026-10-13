<?php

use App\Http\Controllers\KostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\Admin\PenghuniController;
use App\Http\Controllers\Admin\ArsipPembayaranController;
use App\Http\Controllers\Admin\PengingatPembayaranController;
use App\Http\Controllers\Admin\NotifikasiWhatsAppController;
use App\Http\Controllers\Admin\LaporanKeuanganController;

Route::get('/', [KostController::class, 'landing'])->name('landing');

Route::get('/dashboard', [KostController::class, 'dashboard'])->name('dashboard');

Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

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

    Route::get('/penghuni', [PenghuniController::class, 'index'])
        ->name('admin.penghuni');

    Route::get('/penghuni/create', [PenghuniController::class, 'create'])
        ->name('admin.penghuni.create');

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

    Route::put('/penghuni/{id}/nonaktifkan', [PenghuniController::class, 'nonaktifkan'])
        ->name('admin.penghuni.nonaktifkan');

    Route::get('/arsip-penghuni', [PenghuniController::class, 'arsip'])
        ->name('admin.penghuni.arsip');

    Route::get('/arsip-pembayaran', [ArsipPembayaranController::class, 'index'])
        ->name('admin.pembayaran.arsip');

    Route::get('/pengingat-pembayaran', [PengingatPembayaranController::class, 'index'])
        ->name('admin.pengingat-pembayaran');

    Route::get('/notifikasi-whatsapp', [NotifikasiWhatsAppController::class, 'index'])
        ->name('admin.notifikasi-whatsapp');

    Route::get('/laporan-keuangan', [LaporanKeuanganController::class, 'index'])
        ->name('admin.laporan-keuangan');
});