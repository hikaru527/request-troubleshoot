<?php

namespace App\Http\Middleware;

use Closure;

class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        if (session('role') !== 'admin') {
            return redirect()->route('login')->with('error', 'Akses ditolak! Anda bukan admin.');
        }

        return $next($request);
    }
}
