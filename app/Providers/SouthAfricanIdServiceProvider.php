<?php

namespace App\Providers;

use App\Services\SouthAfricanIdService;
use Illuminate\Support\ServiceProvider;

class SouthAfricanIdServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(SouthAfricanIdService::class, function () {
            return new SouthAfricanIdService();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
