<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class UserMiddleware
{
    public function handle($request, Closure $next)
    {
        
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        
        if (Auth::user()->is_admin) {
            return redirect('/admin/dashboard');
        }

        return $next($request);
    }
}