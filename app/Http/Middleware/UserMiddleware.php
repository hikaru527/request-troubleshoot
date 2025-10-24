<?php

namespace App\Http\Middleware;

use Closure;

class UserMiddleware
{
    public function handle($request, Closure $next)
    {
        if (session('role') !== 'user') {
            return redirect()->route('login')->with('error', 'Akses ditolak! Anda bukan user.');
        }

        return $next($request);
    }
}
