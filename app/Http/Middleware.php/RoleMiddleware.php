<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // cek login user
        if (!session()->has('user')) {
            return redirect()->route('auth.user.login');
        }

        $user = session('user');

        // kalau role tidak sesuai
        if (!in_array($user->role, $roles)) {
            abort(403, 'Anda tidak memiliki akses');
        }

        return $next($request);
    }
}