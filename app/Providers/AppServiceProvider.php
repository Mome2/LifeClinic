<?php

namespace App\Providers;

use App\Events\SystemRecordChanged;
use App\Listeners\NotifySystemUsers;
use App\Models\User;
use App\Observers\SystemRecordObserver;
use Illuminate\Support\ServiceProvider;
use App\Services\Navigation\MenuBuilder;
use Illuminate\Support\Facades\Event;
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
        Gate::before(function (User $user, string $ability) {
            if (! $user->is_active) {
                return false;
            }

            return $user->isSuperAdmin() ? true : null;
        });

        Event::listen(SystemRecordChanged::class, NotifySystemUsers::class);

        foreach (array_keys(NotifySystemUsers::RESOURCES) as $model) {
            $model::observe(SystemRecordObserver::class);
        }
    }
}
