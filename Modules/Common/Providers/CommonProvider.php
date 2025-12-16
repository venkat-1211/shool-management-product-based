<?php

namespace Modules\Common\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Modules\Common\Exceptions\Handler;

class CommonProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(
            ExceptionHandler::class,
            Handler::class
        );

        $this->loadViewsFrom(__DIR__.'/../Resources/Views', 'common');

    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
