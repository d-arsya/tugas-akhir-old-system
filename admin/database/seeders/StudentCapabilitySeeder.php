<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\Accountancy;
use App\Models\StudentCost;
use Illuminate\Database\Seeder;
use App\Models\StudentCapability;
use Illuminate\Foundation\Testing\WithFaker;

class StudentCapabilitySeeder extends Seeder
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

        $students = Student::latest()->take(5)->get();

        foreach ($students as $index => $student) {
            $student_capability = StudentCapability::create([
                'student_id' => $student->id,
                'approve_date' => now()->subDays(rand(1, 10))->subMonth(rand(1, 30)),
                'status' => 'approve',
                'note' => 'lorem ipsum',
            ]);

            $this->createStudentCostCapability($student_capability);
        }
    }

    /**
     * Membuat data biaya kesanggupan siswa
     */
    protected function createStudentCostCapability(StudentCapability $student_capability): void
    {
        $accountancies = Accountancy::where('is_parent', '!=', 1)->where('is_student_cost', 1)->get();
        $academic_year = $student_capability->students->academicYear;

        foreach ($accountancies as $key => $accountancy) {
            $student_cost_term = $accountancy->academicYears()->firstWhere([
                'academic_year_id' => $academic_year->id
            ])->pivot;

            $student_costs = StudentCost::where([
                'stuco_term_id' => $student_cost_term->id
            ])->pluck('amount')->toArray();

            $data = [];
            $data[$student_capability->id] = ['amount' => $this->faker->randomElement($student_costs)];

            $accountancy->accountancies()->attach($data);
        }
    }
}
