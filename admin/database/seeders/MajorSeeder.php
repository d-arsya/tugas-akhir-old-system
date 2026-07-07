<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MajorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('majors')->insert([
            [
                'level_id'   => '1',
                'name'       => 'IT',
                'desc'       => null,
                'created_at' => now()->subDays(rand(1, 30))->subMonth(rand(1, 30)),
            ],
            [
                'level_id'   => '2',
                'name'       => 'IPA',
                'desc'       => null,
                'created_at' => now()->subDays(rand(1, 30))->subMonth(rand(1, 30)),
            ]
        ]);
    }
}
