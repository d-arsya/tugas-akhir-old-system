<?php

namespace App\Providers;

use App\Models\SettingForm;
use App\Models\SettingSchool;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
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
        View::composer(['layouts.app', 'auth.layouts.app', 'errors::layout'], function ($view) {
            $view->with([
                'setting_school' => SettingSchool::first()
            ]);
        });

        View::composer(['layouts.sidebar-left'], function ($view) {
            $view->with([
                'unread_transaction' => \App\Models\EwalletTransaction::process()->count()
            ]);
        });

        View::composer([
            'registrant.create.data.personal',
            'registrant.create.data.identity',
            'registrant.create.data.family',
            'registrant.create.data.guardian',
            'registrant.create.data.attachment',
            'student.create.data.personal',
            'student.create.data.identity',
            'student.create.data.family',
            'student.create.data.guardian',
            'student.create.data.attachment',
        ], function ($view) {
            $view->with([
                'setting_forms' => SettingForm::all()
            ]);
        });
    }
}