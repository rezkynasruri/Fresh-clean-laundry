<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Perisai halaman publik (maksimal 30 request per menit per IP)
        RateLimiter::for('publik', function (Request $request) {
            return Limit::perMinute(30)->by($request->ip());
        });

        // Perisai ketat khusus login (maksimal 5 percobaan per menit per IP)
        RateLimiter::for('login-ketat', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });
    }
}
