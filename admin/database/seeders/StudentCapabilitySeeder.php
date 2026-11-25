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

        $students = Student::all();

        foreach ($students as $index => $student) {
            $student_capability = StudentCapability::create([
                'student_id'   => $student->id,
                'approve_date' => now()->subDays(rand(5, 20)),
                'status'       => 'approve',
                'note'         => 'Kesanggupan biaya disetujui oleh orang tua / wali santri',
            ]);

            $this->createStudentCostCapability($student_capability);
        }
    }

    /**
     * Membuat data biaya kesanggupan siswa
     */
    protected function createStudentCostCapability(StudentCapability $student_capability): void
    {
        $academic_year_id = $student_capability->student->academic_year_id;
        $accountancies = Accountancy::where('is_parent', '!=', 1)->where('is_student_cost', 1)->get();

        foreach ($accountancies as $key => $accountancy) {
            $student_cost_term = $accountancy->studentCostTerms()->where('academic_year_id', $academic_year_id)->first();
            if (!$student_cost_term) continue;

            $student_costs = StudentCost::where('stuco_term_id', $student_cost_term->id)->pluck('amount')->toArray();
            if (empty($student_costs)) continue;

            $data = [];
            $data[$student_capability->id] = ['amount' => $this->faker->randomElement($student_costs)];

            $accountancy->accountancies()->attach($data);
        }
    }
}
