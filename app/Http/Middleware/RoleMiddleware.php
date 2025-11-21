<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = Auth::user();

        // Kalau belum login, redirect ke login
        if (!$user) {
            return redirect()->route('login');
        }

        // Kalau role cocok, lanjutkan request
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // Kalau role tidak cocok, tolak akses
        abort(403, 'Unauthorized');
    }
}