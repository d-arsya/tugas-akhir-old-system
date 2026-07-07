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
        $academicYear = \App\Models\AcademicYear::exceptArchive()->first() ?? \App\Models\AcademicYear::factory()->create();

        return [
            'email'             => $this->faker->unique()->safeEmail,
            'academic_year_id'  => $academicYear->id,
            'is_blocked'        => 0,
            'blocked_at'        => null,
            'enabled_2fa'       => false,
            'nis'               => $this->generateMasterId($academicYear->id),
            'password'          => Hash::make('tebar!Dev9'),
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
            StudentGrade::factory()->create([
                'student_id' => $student->id,
                'grade'   => 1
            ]);
        });
    }
}
