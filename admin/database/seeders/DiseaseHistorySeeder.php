<?php

namespace Database\Seeders;

use App\Models\DiseaseHistory;
use App\Models\Student;
use Illuminate\Database\Seeder;

class DiseaseHistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $students = Student::all();

        foreach ($students as $key => $student) {
            DiseaseHistory::create([
                'society_id' => $student->id,
                'society' => 'student',
                'disease_name' => 'Maag',
                'disease_status' => 'belum sembuh'
            ]);
        }
    }
}
