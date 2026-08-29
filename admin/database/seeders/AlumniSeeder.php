<?php

namespace Database\Seeders;

use App\Models\Alumni;
use Illuminate\Database\Seeder;

class AlumniSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $ayGraduation = \App\Models\AcademicYear::where('year', '2025/2026')->first();
        $academicYearId = $ayGraduation ? $ayGraduation->id : 3;

        Alumni::factory(6)->create([
            'academic_year_id' => $academicYearId,
            'academic_year'    => '2025/2026',
            'graduate_year'    => '2026-06-25 00:00:00',
            'graduate_at'      => '2026-06-25 00:00:00',
        ]);
    }
}
