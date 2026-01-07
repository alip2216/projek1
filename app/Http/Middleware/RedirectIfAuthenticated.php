<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check()) {

            // ADMIN
            if (auth()->user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            // USER
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
