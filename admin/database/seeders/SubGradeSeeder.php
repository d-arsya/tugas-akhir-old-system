<?php

namespace Database\Seeders;

use App\Models\SubGrade;
use Illuminate\Database\Seeder;

class SubGradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        SubGrade::insert([
            [
                'id' => 1,
                'label' => 'A',
                'created_at' => now()
            ],
            [
                'id' => 2,
                'label' => 'B',
                'created_at' => now()
            ],
            [
                'id' => 3,
                'label' => 'C',
                'created_at' => now()
            ],
            [
                'id' => 4,
                'label' => 'D',
                'created_at' => now()
            ]
        ]);
    }
}
