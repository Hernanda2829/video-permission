<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckCustomer
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Pastikan role-nya adalah 'customer'
        if (Auth::user()->role !== 'customer') {
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}
