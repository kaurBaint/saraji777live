<?php

namespace App\Providers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Fix cURL error 60: SSL certificate problem - use HTTP client that skips SSL verify
        // when calling external APIs (e.g. sarra777.in). For production with valid certs, remove this.
        Http::macro('api', function () {
            return Http::withOptions(['verify' => false]);
        });
    }
}
