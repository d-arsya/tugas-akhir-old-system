<?php

namespace App\Providers;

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
        if (config('app.debug') && (config('app.env') === 'local' || config('app.environment') === 'local')) {
            if (config('mail.dump')) {
                \Illuminate\Support\Facades\Mail::alwaysTo(config('mail.dump'));
            }
        }
    }
}
