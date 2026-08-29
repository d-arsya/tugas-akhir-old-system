<?php

namespace Database\Seeders;

use App\Models\Accountancy;
use App\Models\StudentCapability;
use Illuminate\Database\Seeder;
use Illuminate\Foundation\Testing\WithFaker;

class StudentCostCapabilitySeeder extends Seeder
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
        $student_caps = StudentCapability::all();
        $accounts = Accountancy::where('is_parent', '!=', 1)->get();

        foreach ($accounts as $key => $acc) {
            $data = [];
            foreach ($student_caps as $key => $student_cap) {
                $data[$student_cap->id] = ['amount' => $this->faker->randomElement([10000, 20000, 30000, 40000, 50000])];
            }

            $acc->accountancies()->attach($data);
        }
    }
}
