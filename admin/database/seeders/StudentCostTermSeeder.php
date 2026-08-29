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

        $academicYears = AcademicYear::all();
        $accountancies = Accountancy::where('is_parent', '!=', 1)->where('is_student_cost', 1)->get();

        $costConfigs = [
            'Syahriyah'     => ['type' => 'option', 'period' => 'monthly', 'month_of' => 1, 'day_of' => 10, 'time_span' => 30, 'amounts' => [800000, 1000000, 1200000]],
            'Wakaf Tunai'   => ['type' => 'option', 'period' => 'once', 'month_of' => null, 'day_of' => null, 'time_span' => 180, 'amounts' => [3000000, 5000000, 7500000]],
            'Kesantrian'    => ['type' => 'maximum', 'period' => 'monthly', 'month_of' => 1, 'day_of' => 10, 'time_span' => 180, 'amounts' => [500000]],
            'Buku LKS'      => ['type' => 'maximum', 'period' => 'monthly', 'month_of' => 1, 'day_of' => 10, 'time_span' => 180, 'amounts' => [350000]],
            'Kitab'         => ['type' => 'maximum', 'period' => 'once', 'month_of' => null, 'day_of' => null, 'time_span' => 30, 'amounts' => [650000]],
            'Seragam'       => ['type' => 'maximum', 'period' => 'once', 'month_of' => null, 'day_of' => null, 'time_span' => 30, 'amounts' => [1250000]],
            'Kasur'         => ['type' => 'maximum', 'period' => 'once', 'month_of' => null, 'day_of' => null, 'time_span' => 30, 'amounts' => [450000]],
            'Bantal-guling' => ['type' => 'maximum', 'period' => 'once', 'month_of' => null, 'day_of' => null, 'time_span' => 30, 'amounts' => [150000]],
            'Almari'        => ['type' => 'maximum', 'period' => 'once', 'month_of' => null, 'day_of' => null, 'time_span' => 30, 'amounts' => [850000]],
        ];

        foreach ($academicYears as $ay) {
            foreach ($accountancies as $index => $acc) {
                $config = $costConfigs[$acc->name] ?? [
                    'type' => 'maximum', 'period' => 'once', 'month_of' => null, 'day_of' => null, 'time_span' => 30, 'amounts' => [500000]
                ];

                $term = StudentCostTerm::create([
                    'accountancy_id'   => $acc->id,
                    'academic_year_id' => $ay->id,
                    'type'             => $config['type'],
                    'period'           => $config['period'],
                    'month_of'         => $config['month_of'],
                    'day_of'           => $config['day_of'],
                    'time_span'        => $config['time_span'],
                    'reminder'         => 10,
                    'grade'            => '1',
                    'applied'          => 1,
                    'created_at'       => $ay->cost_date_start ?? now(),
                    'updated_at'       => now(),
                ]);

                foreach ($config['amounts'] as $amt) {
                    $term->studentCosts()->create([
                        'stuco_term_id' => $term->id,
                        'amount'        => $amt,
                        'created_at'    => $ay->cost_date_start ?? now(),
                        'updated_at'    => now(),
                    ]);
                }
            }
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
