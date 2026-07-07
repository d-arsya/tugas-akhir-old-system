<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AccountancyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name'            => $this->faker->name(),
            'is_parent'       => 1,
            'parent_id'       => null,
            'group'           => null,
            'is_student_cost' => null,
            'note'            => $this->faker->paragraph()
        ];
    }
}
