<?php

namespace Database\Seeders;

use App\Models\Accountancy;
use App\Models\AcademicYear;
use App\Models\StudentCostTerm;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\WithFaker;

class StudentCostTermSeeder extends Seeder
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

        $academic_year_id = 7;
        $accountancies = Accountancy::where('is_parent', '!=', 1)->where('is_student_cost', 1)->get();
        foreach ($accountancies as $index => $acc) {
            $periods = $this->faker->randomElement(['once', 'monthly']);
            $id = $index + 1;
            DB::table('student_cost_terms')->insert([
                'id'               => $id,
                'accountancy_id'   => $acc->id,
                'academic_year_id' => $academic_year_id,
                'type'             => $this->faker->randomElement(['maximum', 'option']),
                'reminder'         => 10,
                'grade'            => 1,
                'applied'          => 1
            ] + $this->dynamicData($periods));

            $this->createStudentCost(StudentCostTerm::find($id));
        }
    }

    /**
     * Membuat data biaya santri
     */
    protected function createStudentCost(StudentCostterm $data): void
    {
        if ($data->type == 'maximum') {
            $data->studentCosts()->create([
                'stuco_term_id' => $data->id,
                'amount' => 1000000
            ]);
        } else {
            $data->studentCosts()->createMany([
                [
                    'stuco_term_id' => $data->id,
                    'amount' => 100000
                ],
                [
                    'stuco_term_id' => $data->id,
                    'amount' => 200000
                ],
                [
                    'stuco_term_id' => $data->id,
                    'amount' => 300000
                ],
            ]);
        }
    }

    /**
     * @param  string $periods
     * @return array
     */
    protected function dynamicData(string $periods): array
    {
        if ($periods == 'once') {
            return [
                'period' => $periods,
                'month_of' => NULL,
                'day_of' => NULL,
                'time_span' => now()->diffInDays(now()->addMonth()),
            ];
        }

        if ($periods == 'monthly') {
            $rand = rand(2, 6);
            $date_end = now()->addMonths($rand);
            return [
                'period' => $periods,
                'month_of' => floor($rand / 2),
                'day_of' => rand(1, 30),
                'time_span' => now()->diffInDays($date_end) / 2,
            ];
        }
    }
}
