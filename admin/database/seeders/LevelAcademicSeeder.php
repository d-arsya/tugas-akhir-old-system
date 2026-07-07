<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Level;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class LevelAcademicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $levels = Level::all();
        $academic_years = AcademicYear::orderBy('year', 'desc')->get();
        foreach ($levels as $key => $level) {
            $data = [];
            foreach ($academic_years as $key => $ay) {
                $data[$ay->id] = ['quota' => 10];
            }

            $level->academicYears()->attach($data);
        }
    }
}
