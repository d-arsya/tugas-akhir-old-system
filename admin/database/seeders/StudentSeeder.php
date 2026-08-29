<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\StudentAccount;
use App\Models\StudentGrade;
use Illuminate\Database\Seeder;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    use WithFaker;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $ay2023 = \App\Models\AcademicYear::where('year', '2023/2024')->first();
        $ay2024 = \App\Models\AcademicYear::where('year', '2024/2025')->first();
        $ay2025 = \App\Models\AcademicYear::where('year', '2025/2026')->first();
        $ay2026 = \App\Models\AcademicYear::where('year', '2026/2027')->first();

        // 1. Angkatan 2023 (Enters 2023 -> Alumni 2026)
        if ($ay2023) {
            for ($i = 1; $i <= 6; $i++) {
                $level_id = $i <= 3 ? 1 : 2;
                $student = Student::create([
                    'email'             => "santri2023_{$i}@pondokroja.com",
                    'academic_year_id'  => $ay2023->id,
                    'is_blocked'        => 0,
                    'nis'               => '23000' . $i,
                    'password'          => Hash::make('password'),
                    'email_verified_at' => now(),
                    'source'            => 'pendaftaran',
                    'student_status'    => 'inactive',
                    'created_at'        => '2023-07-01 08:00:00',
                ]);

                // Grade 1 in 2023/2024
                StudentGrade::factory()->create([
                    'student_id'            => $student->id,
                    'level_id'              => $level_id,
                    'grade'                 => 1,
                    'sub_grade'             => ($i % 2 == 0) ? 'B' : 'A',
                    'grade_status'          => 'inactive',
                    'grade_note'            => 'pendaftaran',
                    'current_academic_year' => '2023/2024',
                    'created_at'            => '2023-07-01 08:00:00',
                ]);

                // Grade 2 in 2024/2025
                StudentGrade::factory()->create([
                    'student_id'            => $student->id,
                    'level_id'              => $level_id,
                    'grade'                 => 2,
                    'sub_grade'             => ($i % 2 == 0) ? 'B' : 'A',
                    'grade_status'          => 'inactive',
                    'grade_note'            => 'naik kelas',
                    'current_academic_year' => '2024/2025',
                    'created_at'            => '2024-07-01 08:00:00',
                ]);

                // Grade 3 in 2025/2026 (Lulus)
                StudentGrade::factory()->create([
                    'student_id'            => $student->id,
                    'level_id'              => $level_id,
                    'grade'                 => 3,
                    'sub_grade'             => ($i % 2 == 0) ? 'B' : 'A',
                    'grade_status'          => 'inactive',
                    'grade_note'            => 'lulus',
                    'current_academic_year' => '2025/2026',
                    'created_at'            => '2025-07-01 08:00:00',
                ]);
            }
        }

        // 2. Angkatan 2024 (Enters 2024 -> Class 3 in 2026/2027)
        if ($ay2024) {
            for ($i = 1; $i <= 4; $i++) {
                $student = Student::create([
                    'email'             => "santri2024_{$i}@pondokroja.com",
                    'academic_year_id'  => $ay2024->id,
                    'is_blocked'        => 0,
                    'nis'               => '24000' . $i,
                    'password'          => Hash::make('password'),
                    'email_verified_at' => now(),
                    'source'            => 'pendaftaran',
                    'student_status'    => 'active',
                    'created_at'        => '2024-07-01 08:00:00',
                ]);

                // Grade 1 in 2024/2025
                StudentGrade::factory()->create([
                    'student_id'            => $student->id,
                    'level_id'              => 1,
                    'grade'                 => 1,
                    'sub_grade'             => 'A',
                    'grade_status'          => 'inactive',
                    'grade_note'            => 'pendaftaran',
                    'current_academic_year' => '2024/2025',
                    'created_at'            => '2024-07-01 08:00:00',
                ]);

                // Grade 2 in 2025/2026
                StudentGrade::factory()->create([
                    'student_id'            => $student->id,
                    'level_id'              => 1,
                    'grade'                 => 2,
                    'sub_grade'             => 'A',
                    'grade_status'          => 'inactive',
                    'grade_note'            => 'naik kelas',
                    'current_academic_year' => '2025/2026',
                    'created_at'            => '2025-07-01 08:00:00',
                ]);

                // Grade 3 in 2026/2027 (Active)
                StudentGrade::factory()->create([
                    'student_id'            => $student->id,
                    'level_id'              => 1,
                    'grade'                 => 3,
                    'sub_grade'             => 'A',
                    'grade_status'          => 'active',
                    'grade_note'            => 'naik kelas',
                    'current_academic_year' => '2026/2027',
                    'created_at'            => '2026-07-01 08:00:00',
                ]);
            }
        }

        // 3. Angkatan 2025 (Enters 2025 -> Class 2 in 2026/2027)
        if ($ay2025) {
            for ($i = 1; $i <= 4; $i++) {
                $student = Student::create([
                    'email'             => "santri2025_{$i}@pondokroja.com",
                    'academic_year_id'  => $ay2025->id,
                    'is_blocked'        => 0,
                    'nis'               => '25000' . $i,
                    'password'          => Hash::make('password'),
                    'email_verified_at' => now(),
                    'source'            => 'pendaftaran',
                    'student_status'    => 'active',
                    'created_at'        => '2025-07-01 08:00:00',
                ]);

                // Grade 1 in 2025/2026
                StudentGrade::factory()->create([
                    'student_id'            => $student->id,
                    'level_id'              => 1,
                    'grade'                 => 1,
                    'sub_grade'             => 'B',
                    'grade_status'          => 'inactive',
                    'grade_note'            => 'pendaftaran',
                    'current_academic_year' => '2025/2026',
                    'created_at'            => '2025-07-01 08:00:00',
                ]);

                // Grade 2 in 2026/2027 (Active)
                StudentGrade::factory()->create([
                    'student_id'            => $student->id,
                    'level_id'              => 1,
                    'grade'                 => 2,
                    'sub_grade'             => 'B',
                    'grade_status'          => 'active',
                    'grade_note'            => 'naik kelas',
                    'current_academic_year' => '2026/2027',
                    'created_at'            => '2026-07-01 08:00:00',
                ]);
            }
        }

        // 4. Angkatan 2026 (Enters 2026 -> Class 1 in 2026/2027 - Fresh Cohort)
        if ($ay2026) {
            for ($i = 1; $i <= 6; $i++) {
                $student = Student::create([
                    'email'             => $i == 1 ? 'santri@pondokroja.com' : "santri2026_{$i}@pondokroja.com",
                    'academic_year_id'  => $ay2026->id,
                    'is_blocked'        => 0,
                    'nis'               => '26000' . $i,
                    'password'          => Hash::make('password'),
                    'email_verified_at' => now(),
                    'source'            => 'pendaftaran',
                    'student_status'    => 'active',
                    'created_at'        => '2026-07-01 08:00:00',
                ]);

                // Grade 1 in 2026/2027 (Active)
                StudentGrade::factory()->create([
                    'student_id'            => $student->id,
                    'level_id'              => $i <= 3 ? 1 : 2,
                    'grade'                 => 1,
                    'sub_grade'             => ($i % 2 == 0) ? 'B' : 'A',
                    'grade_status'          => 'active',
                    'grade_note'            => 'pendaftaran',
                    'current_academic_year' => '2026/2027',
                    'created_at'            => '2026-07-01 08:00:00',
                ]);
            }
        }
    }
}
