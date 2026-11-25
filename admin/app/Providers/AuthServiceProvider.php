<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        \App\Models\User::class => \App\Policies\UserPolicy::class
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Gate::define('do-as-superadmin', function (User $user) {
            return $user->isSuperadmin();
        });

        Gate::define('do-as-admin', function (User $user) {
            return $user->isAdmin();
        });

        Gate::define('do-as-bendahara', function (User $user) {
            return $user->isBendahara();
        });

        Gate::define('do-as-cashier', function (User $user) {
            return $user->isCashier() || $user->isSuperadmin();
        });
    }
}
