<?php

namespace App\Console\Commands;

use App\Models\SettingForm as Model;
use Illuminate\Console\Command;

class SettingForm extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'form:disabled';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Disable semua form';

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
        Model::query()->update([
            'status' => 0,
            'visibility' => 0
        ]);
    }
}
