<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CekLogin
{
    // middleware = "satpam" yang mengecek request SEBELUM masuk ke controller
    public function handle(Request $request, Closure $next)
    {
        // kalau belum login, tolak dan arahkan ke halaman login
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login dulu untuk membuka halaman tiket.');
        }

        // kalau sudah login, lanjutkan ke controller (TiketController)
        return $next($request);
    }
}
