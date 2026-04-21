<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     */
    protected $policies = [
        //
    ];

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Gate untuk settings (hanya pemilik)
        Gate::define('manage-settings', function (User $user) {
            return $user->peran === 'pemilik';
        });

        // Gate untuk laporan
        Gate::define('view-reports', function (User $user) {
            return $user->peran === 'pemilik';
        });

        // Gate untuk kelola pengguna
        Gate::define('manage-users', function (User $user) {
            return $user->peran === 'pemilik';
        });
    }
}
