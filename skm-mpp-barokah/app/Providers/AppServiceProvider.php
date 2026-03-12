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
        /**
         * Rate limiter custom untuk login admin.
         * - max 3 percobaan
         * - lock 5 menit (300 detik)
         * - key berdasarkan email + ip
         */
        RateLimiter::for('admin-login', function (Request $request) {
            $email = (string) $request->input('email', '');
            $ip    = (string) $request->ip();

            // 3 kali dalam 5 menit
            return Limit::perMinutes(5, 3)->by(strtolower($email).'|'.$ip);
        });
    }
}