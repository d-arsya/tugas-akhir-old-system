<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if (str_starts_with(config('app.url'), 'https://') || request()->header('X-Forwarded-Proto') === 'https') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        if (config('app.debug') && (config('app.env') === 'local' || config('app.environment') === 'local')) {
            if (config('mail.dump')) {
                \Illuminate\Support\Facades\Mail::alwaysTo(config('mail.dump'));
            }
        }
    }
}
