<?php

namespace App\Providers;

use App\Listeners\NotifySystemUsers;
use App\Models\User;
use App\Observers\SystemRecordObserver;
use App\Services\Navigation\MenuBuilder;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        Gate::before(function (User $user, string $ability) {
            if (! $user->is_active) {
                return false;
            }

            return $user->isSuperAdmin() ? true : null;
        });

        foreach (array_keys(NotifySystemUsers::RESOURCES) as $model) {
            $model::observe(SystemRecordObserver::class);
        }
    }
}
