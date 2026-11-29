<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Periksa apakah pengguna sudah login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Periksa role pengguna
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Khusus administrator.');
        }

        return $next($request);
    }
}
