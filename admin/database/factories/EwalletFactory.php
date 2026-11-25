<?php

namespace Database\Factories;

use App\Http\Services\EwalletService;
use App\Http\Traits\UUIDTraits;
use App\Models\Ewallet;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class EwalletFactory extends Factory
{
    use UUIDTraits;

    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Ewallet::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'ewalletable_type' => 'App\Models\Student',
            'ewalletable_id'   => Student::first() ? Student::first()->id : Student::factory()->create()->id,
            'student_name'     => $this->faker->name,
            'student_grade_level' => 'SMA',
            'student_grade_number' => '10',
            'student_father_fullname' => $this->faker->name,
            'ewalletable_name' => $this->faker->name,
            'total_balance'    => 0,
            'pin'              => '123456',
            'is_active'        => 1,
            'created_at'       => now(),
        ];
    }

    public function inactive()
    {
        return $this->state([
            'is_active' => 0
        ]);
    }

    function configure()
    {
        return $this->afterCreating(function ($model) {
            $model->update([
                'unique_id' => $model->ewalletable->nis,
            ]);
        });
    }
}
