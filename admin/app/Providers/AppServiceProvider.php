<?php

namespace App\Providers;

use App\Mail\Transport\RestApiTransport;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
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

        // Register the REST API mail transport (SwiftMailer-compatible, Laravel 8)
        Mail::extend('rest-api', function ($app) {
            return new RestApiTransport(
                url: config('mail.mailers.rest-api.url'),
                apiKey: config('mail.mailers.rest-api.api_key'),
                eventDispatcher: $app->make(\Swift_Events_SimpleEventDispatcher::class),
            );
        });

        Schema::defaultStringLength(191); // script khusus ery karena pakai php v7.3

        // Observer
        \App\Models\Student::observe(\App\Observers\UpdateEwalletStatusWhenStudentDeactiveObserver::class);

        if (config('app.debug') && (config('app.env') === 'local' || config('app.environment') === 'local')) {
            if (config('mail.dump')) {
                Mail::alwaysTo(config('mail.dump'));
            }
        }
    }
}
