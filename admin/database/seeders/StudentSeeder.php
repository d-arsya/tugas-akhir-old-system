<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\StudentAccount;
use App\Models\StudentGrade;
use Illuminate\Database\Seeder;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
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

        $studentGrades = StudentGrade::all();

        foreach ($studentGrades as $index => $studentGrade) {
            Student::create([
                // Account data
                'email'               => $this->faker->email,
                // 'academic_year_id' => 2,
                'academic_year_id'    => 7,
                'is_blocked'          => 0,
                'blocked_at'          => null,
                'nis'                 => now()->format('y') . str_pad($index, 5, "0", STR_PAD_LEFT),
                'student_status'      => $studentGrade->grade_status == 'active' ? 'active': 'inactive',
                'email_verified_at'   => $studentGrade->id % 2 == 0 ? null : now(),
                'password'            => Hash::make('tebar!Dev9'),
            ]);
        }
    }
}
