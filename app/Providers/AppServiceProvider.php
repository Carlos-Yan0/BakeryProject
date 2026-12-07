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
        Gate::before(function (User $user, string $ability): ?bool {
            if($ability === 'default_user'){
                return null;
            }

            return $user->role === 'manager' ? true : null;
        });

        Gate::define('default_user', fn(User $operator ,User $target): bool => $target->id !== 1);
        Gate::define('isManager' ,fn (User $user): bool => $user->role === 'manager');
        Gate::define('isCashier' ,fn (User $user): bool => $user->role === 'cashier');
        Gate::define('isStock_clerk' ,fn (User $user): bool => $user->role === 'stock_clerk');
    }
}
