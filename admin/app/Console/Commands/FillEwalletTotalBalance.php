<?php

namespace App\Console\Commands;

use App\Models\Ewallet;
use Illuminate\Console\Command;

class FillEwalletTotalBalance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ewallet:fill';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
        foreach (Ewallet::get() as $ewallet) {
            $ewallet->update([
                'ewalletable_name' => $ewallet->ewallet_user_name,
                'total_balance' => $ewallet->total_saldo,
            ]);
        }
    }
}
