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
        \Illuminate\Pagination\Paginator::useBootstrapFive();

        Gate::define('is-super-admin', function (User $user) {
            return $user->role === 'super_admin';
        });

        // Tambahkan Gate untuk Admin
        Gate::define('is-admin', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('is-pelatih', function (User $user) {
            return $user->role === 'pelatih';
        });

        Gate::define('is-atlet', function (User $user) {
            return $user->role === 'atlet';
        });

        Gate::define('can-manage-news', function ($user) {
            return in_array($user->role, ['super_admin', 'admin']);
        });
    }
}