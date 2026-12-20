<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('auth-login', function (Request $request) {
            $email = strtolower(trim((string) $request->input('email', '')));

            return [
                Limit::perMinute(10)->by($email.'|'.$request->ip())->response(function () use ($request) {
                    if ($request->expectsJson() || $request->is('api/*')) {
                        return response()->json([
                            'message' => 'Terlalu banyak percobaan login. Coba lagi dalam 1 menit.',
                        ], 429);
                    }

                    return back()->withErrors([
                        'email' => 'Terlalu banyak percobaan login. Silakan tunggu 1 menit lalu coba lagi.',
                    ])->onlyInput('email');
                }),
            ];
        });

        RateLimiter::for('auth-register', function (Request $request) {
            return [
                Limit::perMinute(5)->by($request->ip())->response(function () use ($request) {
                    if ($request->expectsJson() || $request->is('api/*')) {
                        return response()->json([
                            'message' => 'Terlalu banyak percobaan pendaftaran. Silakan tunggu sebentar.',
                        ], 429);
                    }

                    return back()->withErrors([
                        'email' => 'Terlalu banyak percobaan pendaftaran. Coba lagi beberapa saat.',
                    ])->withInput();
                }),
            ];
        });

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(120)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('api-uploads', function (Request $request) {
            return Limit::perMinute(25)->by($request->user()?->id ?: $request->ip());
        });
    }
}
