<?php

namespace App\Providers;

use App\Models\Movie;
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
        Gate::before(function (User $user, string $ability, array $arguments = []) {
            $target = $arguments[0] ?? null;

            if ($target instanceof Movie || $target === Movie::class) {
                return null;
            }

            if ($target instanceof User && in_array($ability, ['update', 'delete'], true)) {
                return null;
            }

            return $user->hasRole('admin') ? true : null;
        });
    }
}
