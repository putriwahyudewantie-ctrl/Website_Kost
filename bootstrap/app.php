<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))

    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware): void {

        /*
        |--------------------------------------------------------------------------
        | PENGALIHAN LOGIN PENGHUNI
        |--------------------------------------------------------------------------
        | Jika penghuni mencoba mengakses halaman yang dilindungi
        | tanpa login, arahkan ke halaman login penghuni.
        |
        | Pengaturan ini hanya berlaku untuk URL penghuni.
        |--------------------------------------------------------------------------
        */

        $middleware->redirectGuestsTo(function (Request $request) {

            if ($request->is('penghuni/dashboard')
                || $request->is('penghuni/dashboard/*')) {

                return route('tenant.login');
            }

            // Untuk halaman lain yang membutuhkan login,
            // gunakan halaman login umum jika tersedia.
            if (\Illuminate\Support\Facades\Route::has('login')) {
                return route('login');
            }

            // Fallback sementara selama login umum belum dibuat.
            return url('/');
        });

    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })

    ->create();
