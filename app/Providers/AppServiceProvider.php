<?php

namespace App\Providers;

use App\Http\Middleware\ApiAuthentication;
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
        // Register API Authentication Middleware
        $this->app['router']->aliasMiddleware('api.auth', ApiAuthentication::class);
    }
}
