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
            'year'            => '2026/2027',
            'active_kbm'      => '2026-07-01',
            'note'            => 'Tahun Ajaran Aktif 2026/2027',
            'status'          => 1,
            'serial_number'   => '01',
            'type'            => 'reguler',
            'is_current'      => 1,
            'cost_date_start' => '2026-07-01',
            'cost_date_end'   => '2027-06-30',
            'created_at'      => now(),
        ];
    }
}
