<?php

namespace App\Providers;

use App\Database\PatientMySqlConnector;
use App\Models\User;
use App\View\Composers\AppComposer;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind('db.connector.mysql', PatientMySqlConnector::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (! $this->app->runningInConsole()) {
            View::composer(['components.navbar', 'components.footer', 'components.layouts.app'], AppComposer::class);
        }

        Gate::define('viewPulse', function (User $user) {
            return $user->email == 'superadmin@admin.com';
        });
    }
}
