<?php

namespace App\Console\Commands;

use App\Models\AuthenticationLog;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SetStatusToLogout extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auth_log:logout';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mengganti status login ke logout jika sudah lebih dari waktu session expired';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        info("Cron job jalan");
        $auth_logs = AuthenticationLog::query()
            ->where('login_at', '<=', now()->startOfDay())
            ->where('login_status', 'Logged In')
            ->where(function ($query) {
                $query->where('remember_me', '0')
                    ->orWhereNull('remember_me');
            })->get();

        foreach ($auth_logs as $auth_log) {
            $auth_log->duration = Carbon::parse($auth_log->login_at)->diffAsCarbonInterval();
            $auth_log->login_status = "Logged Out";
            $auth_log->logout_at = now();
            $auth_log->save();
        }
    }
}
