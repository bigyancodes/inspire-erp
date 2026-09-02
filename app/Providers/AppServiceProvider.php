<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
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
        Gate::before(function (User $user) {
            if ($user->isSuperuser()) {
                return true;
            }
        });

        Gate::define('access-superuser', fn (User $user) => $user->isSuperuser());
        Gate::define('access-head', fn (User $user) => $user->isHead());
        Gate::define('access-reception', fn (User $user) => $user->isReception());
        Gate::define('access-pro', fn (User $user) => $user->isPro());
        Gate::define('access-documentation', fn (User $user) => $user->isDocumentation());
        Gate::define('access-account', fn (User $user) => $user->isAccount());
    }
}
