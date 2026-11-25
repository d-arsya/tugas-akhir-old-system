<?php

namespace App\Providers;

use App\Models\SettingSchool;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer(['layouts.app', 'auth.layouts.app', 'errors.layout', 'errors::layout'], function ($view) {
            $view->with([
                'setting_school' => SettingSchool::first()
            ]);
        });
    }
}
