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
                'label' => 'A',
                'created_at' => now()
            ],
            [
                'label' => 'B',
                'created_at' => now()
            ],
            [
                'label' => 'C',
                'created_at' => now()
            ],
            [
                'label' => 'D',
                'created_at' => now()
            ]
        ]);
    }
}
