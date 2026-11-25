<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\StudentGrade;
use App\Http\Traits\UUIDTraits;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    use UUIDTraits;

    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Student::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $academicYear = \App\Models\AcademicYear::where('is_current', 1)->first() ?? \App\Models\AcademicYear::first();
        static $nisCounter = 1;

        return [
            'email'             => $this->faker->unique()->safeEmail,
            'academic_year_id'  => $academicYear ? $academicYear->id : 2,
            'is_blocked'        => 0,
            'blocked_at'        => null,
            'enabled_2fa'       => false,
            'nis'               => '26' . sprintf('%04d', $nisCounter++),
            'password'          => Hash::make('password'),
            'email_verified_at' => now(),
            'source'            => 'pendaftaran',
            'student_status'    => 'active',
            'remember_token'    => '',
            'created_at'        => now()
        ];
    }

    public function blocked()
    {
        return $this->state([
            'is_blocked' => 1,
            'blocked_at' => now()
        ]);
    }

    /** Configure the model factory. */
    function configure()
    {
        return $this->afterCreating(function (Student $student) {
            $ay = $student->academicYear;
            $yearString = $ay ? $ay->year : '2026/2027';
            $grade = rand(1, 6);
            $level_id = $grade <= 3 ? 1 : 2;

            StudentGrade::factory()->create([
                'student_id'            => $student->id,
                'level_id'              => $level_id,
                'grade'                 => $grade,
                'current_academic_year' => $yearString,
            ]);
        });
    }
}
