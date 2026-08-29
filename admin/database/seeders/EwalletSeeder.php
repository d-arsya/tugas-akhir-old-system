<?php

namespace Database\Seeders;

use App\Models\Ewallet;
use Illuminate\Database\Seeder;

class EwalletSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $students = \App\Models\Student::with('studentGrades')->get();

        foreach ($students as $student) {
            $grade = $student->studentGrades->first();
            $levelName = ($grade && $grade->level_id == 1) ? 'SMP' : 'SMA';
            $gradeNum = $grade ? (string)$grade->grade : '7';

            Ewallet::create([
                'ewalletable_type'        => 'App\Models\Student',
                'ewalletable_id'          => $student->id,
                'unique_id'               => $student->nis ?? ('26' . sprintf('%04d', $student->id)),
                'student_name'            => $grade->fullname ?? 'Santri ' . $student->id,
                'student_grade_level'     => $levelName,
                'student_grade_number'    => $gradeNum,
                'student_father_fullname' => $grade->father_fullname ?? 'Wali Santri',
                'ewalletable_name'        => $grade->fullname ?? 'Santri ' . $student->id,
                'total_balance'           => 350000,
                'pin'                     => '123456',
                'is_active'               => 1,
                'created_at'              => now(),
                'updated_at'              => now(),
            ]);
        }
    }
}
