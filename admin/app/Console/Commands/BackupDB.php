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
        $driver = config('database.default');

        if ($driver === 'pgsql') {
            $conn = config('database.connections.pgsql');
            \Spatie\DbDumper\Databases\PostgreSql::create()
                ->setDbName($conn['database'])
                ->setUserName($conn['username'])
                ->setPassword($conn['password'])
                ->setHost($conn['host'])
                ->setPort($conn['port'])
                ->dumpToFile(Storage::path('public/' . $db_name));
        } else {
            $conn = config('database.connections.mysql');
            \Spatie\DbDumper\Databases\MySql::create()
                ->setDbName($conn['database'])
                ->setUserName($conn['username'])
                ->setPassword($conn['password'])
                ->setHost($conn['host'])
                ->setPort($conn['port'])
                ->addExtraOption('--skip-ssl')
                ->dumpToFile(Storage::path('public/' . $db_name));
        }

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
