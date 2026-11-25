<?php

namespace App\Console;

use App\Models\Setting;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('database:backup')->cron("0 0 */{$this->getBackupFreq()} * *");
        $schedule->command('auth_log:logout')->everyMinute();
        $schedule->command('invoice:duedate')->daily();
    }


    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }

    /**
     * Mengambil frekuensi backup dari database
     *
     * @return string
     */
    protected function getBackupFreq()
    {
        $setting = Setting::first();

        if ($setting) {
            return $setting->backup_frequency;
        }

        return 1;
    }
}
