<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Navigation\MenuBuilder;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(MenuBuilder::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
