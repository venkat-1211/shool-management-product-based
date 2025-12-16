<?php

namespace Modules\SuperAdmin\Providers;

use Illuminate\Support\ServiceProvider;

class SuperAdminProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
        $this->loadRoutesFrom(__DIR__.'/../Routes/web.php');
        $this->loadViewsFrom(__DIR__.'/../Resources/Views', 'super-admin');

    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
