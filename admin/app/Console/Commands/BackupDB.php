<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use App\Notifications\EmailBackup;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class BackupDB extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'database:backup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command to backup database';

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
        $db_name = config('app.name') . '_' . formatDate(now(), 'd_m_Y_H_i_s') . '.sql';

        \Spatie\DbDumper\Databases\MySql::create()
            ->setDbName(config('database.connections.mysql.database'))
            ->setUserName(config('database.connections.mysql.username'))
            ->setPassword(config('database.connections.mysql.password'))
            ->setHost(config('database.connections.mysql.host'))
            ->setPort(config('database.connections.mysql.port'))
            ->addExtraOption('--skip-ssl')
            ->dumpToFile(Storage::path('public/' . $db_name));

        $this->sendEmailBackup(Storage::path('public/' . $db_name));

        File::delete(Storage::path('public/' . $db_name));
    }

    /**
     * Mengirim file sql ke email superadmin
     *
     * @param  mixed $attachment
     *
     * @return void
     */
    protected function sendEmailBackup($attachment)
    {
        try {
            $superadmin = User::where('role', 'Superadmin')->firstOrFail();

            $superadmin->notify(new EmailBackup($attachment));
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
        }
    }
}
