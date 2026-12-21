<?php

namespace Webkul\Requirement\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class RequirementServiceProvider extends ServiceProvider
{
    /**
     * Register package services into the container.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap package services.
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'requirement');

        $this->loadTranslationsFrom(__DIR__.'/../Resources/lang', 'requirement');

        Route::middleware(['web', 'shop'])->group(__DIR__.'/../Routes/web.php');
    }
}
