<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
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
        Paginator::useBootstrapFive();
        Paginator::useBootstrapFour();
        Gate::define('role', function ($user,$permissions) {
            return $user->hasPermissions($permissions);
        });
        Gate::define('update', function ($user,$permissions) {
            return $user->hasPermissions($permissions);
        });
    }
}
