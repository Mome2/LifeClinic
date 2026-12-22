<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Navigation\MenuBuilder;
use Illuminate\Support\Facades\Gate;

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
        Gate::before(function ($user, string $ability) {
            if (! $user->is_active) {
                return false;
            }

            // Optional: if you have a super-admin role slug in user_roles
            if ($user->roles()->where('roles.slug', 'super-admin')->exists()) {
                return true;
            }

            return null; // Fall through to Policy / Gate checks
        });
    }
}
