<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PenyewaMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('penyewa')) {
            return redirect()->route('auth.penyewa.login');
        }

        return $next($request);
    }
}