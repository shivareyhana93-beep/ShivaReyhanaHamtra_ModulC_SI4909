<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    // $role diisi dari route, contoh: ->middleware('role:admin')
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // kalau role user yang login tidak sama, tolak dengan error 403
        if (Auth::user()->role != $role) {
            abort(403, 'Halaman ini hanya untuk ' . $role);
        }

        return $next($request);
    }
}
