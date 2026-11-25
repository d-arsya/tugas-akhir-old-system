<?php

namespace Database\Seeders;

use App\Models\StudentCost;
use App\Models\StudentCostTerm;
use Illuminate\Database\Seeder;
use Illuminate\Foundation\Testing\WithFaker;

class StudentCostSeeder extends Seeder
{
    use WithFaker;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->setUpFaker();

        $student_cost_term = StudentCostTerm::all();

        foreach ($student_cost_term as $index => $stuco) {
            StudentCost::create([
                'stuco_term_id' => $stuco->id,
                'amount' => $this->faker->randomElement([100000, 200000, 300000, 400000, 500000])
            ]);
        }
    }
}
