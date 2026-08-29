<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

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
        config([
            'mail.mailers.smtp.host' => $this->getSettingData()->smtp_host ?? env('MAIL_HOST', 'smtp.mailgun.org'),
            'mail.mailers.smtp.encryption' => $this->getSettingData()->type_of_encryption ?? env('MAIL_ENCRYPTION', 'tls'),
            'mail.mailers.smtp.port' => $this->getSettingData()->smtp_port ?? env('MAIL_PORT', 587),
            'mail.mailers.smtp.username' => $this->getSettingData()->smtp_username ?? env('MAIL_USERNAME'),
            'mail.mailers.smtp.password' => $this->getSettingData()->smtp_password ?? env('MAIL_PASSWORD'),

            'mail.from.name' => $this->getSettingData()->from_name ?? env('MAIL_FROM_NAME')
        ]);

        Schema::defaultStringLength(191); // script khusus ery karena pakai php v7.3

        // Observer
        \App\Models\Student::observe(\App\Observers\UpdateEwalletStatusWhenStudentDeactiveObserver::class);

        if (config('app.debug') && (config('app.env') === 'local' || config('app.environment') === 'local')) {
            if (config('mail.dump')) {
                \Illuminate\Support\Facades\Mail::alwaysTo(config('mail.dump'));
            }
        }
    }

    /**
     * Mengambil data dynamic setting dari DB
     *
     * @return \Illuminate\Support\Collection
     */
    protected function getSettingData()
    {
        try {
            $setting = \App\Models\Setting::first();

            if ($setting) {
                return $setting;
            }
        } catch (\Throwable $th) {
            return new \App\Models\Setting();
        }
    }
}
