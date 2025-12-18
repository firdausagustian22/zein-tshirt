<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->is_active == 0) {
            Auth::logout();
            return redirect()->route('login')->withErrors([
                'email' => 'Akun anda telah dinonaktifkan.'
            ]);
        }
        return $next($request);
    }
}