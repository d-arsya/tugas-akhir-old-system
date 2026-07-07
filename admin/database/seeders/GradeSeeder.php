<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grades')->insert([
            [
                'id' => 1,
                'level_id' => 1,
                'label' => 1,
                'created_at' => now()->subDays(rand(1, 30))->subMonth(rand(1, 30))
            ],
            [
                'id' => 2,
                'level_id' => 1,
                'label' => 2,
                'created_at' => now()->subDays(rand(1, 30))->subMonth(rand(1, 30))
            ],
            [
                'id' => 3,
                'level_id' => 1,
                'label' => 3,
                'created_at' => now()->subDays(rand(1, 30))->subMonth(rand(1, 30))
            ],
            [
                'id' => 4,
                'level_id' => 2,
                'label' => 4,
                'created_at' => now()->subDays(rand(1, 30))->subMonth(rand(1, 30))
            ],
            [
                'id' => 5,
                'level_id' => 2,
                'label' => 5,
                'created_at' => now()->subDays(rand(1, 30))->subMonth(rand(1, 30))
            ],
            [
                'id' => 6,
                'level_id' => 2,
                'label' => 6,
                'created_at' => now()->subDays(rand(1, 30))->subMonth(rand(1, 30))
            ],
            [
                'id' => 7,
                'level_id' => 3,
                'label' => 7,
                'created_at' => now()->subDays(rand(1, 30))->subMonth(rand(1, 30))
            ]
        ]);
    }
}
