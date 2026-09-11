<?php

use App\Http\Controllers\KostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KostController::class, 'landing'])->name('landing');
Route::get('/dashboard', [KostController::class, 'dashboard'])->name('dashboard');

