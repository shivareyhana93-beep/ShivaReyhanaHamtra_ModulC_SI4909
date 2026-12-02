<?php
// CONTOH Laravel 11/12: di project asli, cukup tambahkan $middleware->alias(...)
// di dalam bagian withMiddleware (jangan timpa seluruh file).

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // nama pendek middleware yang dipakai di routes/tiket.php
        $middleware->alias([
            'ceklogin' => \App\Http\Middleware\CekLogin::class, // wajib login
            'role'     => \App\Http\Middleware\CekRole::class,  // cek admin / peserta
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
