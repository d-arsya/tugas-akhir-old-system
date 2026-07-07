<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class AcademicYearFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = AcademicYear::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'year'            => '2020/2021',
            'active_kbm'      => '2020-06-01',
            'note'            => 'Lorem',
            'status'          => 0,
            'serial_number'   => '00001',
            'type'            => 'reguler',
            'is_current'      => 0,
            'cost_date_start' => '2020-06-01',
            'cost_date_end'   => '2021-06-01',
            'created_at'      => Carbon::createFromFormat('Y-m-d H:i:s', '2020-06-01 00:00:00'),
        ];
    }
}
