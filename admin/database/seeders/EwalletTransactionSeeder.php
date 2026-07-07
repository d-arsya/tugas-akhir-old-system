<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;
use App\Models\EwalletTransaction;
use App\Http\Services\EwalletService;
use App\Models\Ewallet;

class EwalletTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        EwalletTransaction::factory(5)->create();
        EwalletTransaction::factory(5)->process()->create();
    }
}
