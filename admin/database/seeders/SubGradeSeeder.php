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
                'label' => 'Mawar',
                'created_at' => now()
            ]
        ]);
    }
}
