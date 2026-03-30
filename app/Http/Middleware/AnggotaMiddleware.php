<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnggotaMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'anggota') {
            return $next($request);
        }

        return redirect('/')->with('error', 'Akses ditolak. Silakan login sebagai anggota.');
    }
}