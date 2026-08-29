<?php

namespace Database\Seeders;

use App\Models\Regency;
use App\Models\District;
use App\Models\Province;
use App\Models\Registrant;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegistrantSeeder extends Seeder
{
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
        $ay2027 = \App\Models\AcademicYear::where('year', '2027/2028')->first();

        // 1. Historical registrants TA 2023/2024 (Angkatan 2023)
        if ($ay2023) {
            Registrant::factory(6)->create([
                'academic_year_id'     => $ay2023->id,
                'approval_status'      => 'approve',
                'data_validation'      => 'valid',
                'data_validation_note' => 'Berkas lengkap dan terverifikasi',
                'regular_test'         => 'success',
                'created_at'           => '2023-03-15 10:00:00',
            ]);
        }

        // 2. Historical registrants TA 2024/2025
        if ($ay2024) {
            Registrant::factory(4)->create([
                'academic_year_id'     => $ay2024->id,
                'approval_status'      => 'approve',
                'data_validation'      => 'valid',
                'data_validation_note' => 'Berkas lengkap dan terverifikasi',
                'regular_test'         => 'success',
                'created_at'           => '2024-03-15 10:00:00',
            ]);
        }

        // 3. Historical registrants TA 2025/2026
        if ($ay2025) {
            Registrant::factory(4)->create([
                'academic_year_id'     => $ay2025->id,
                'approval_status'      => 'approve',
                'data_validation'      => 'valid',
                'data_validation_note' => 'Berkas lengkap dan terverifikasi',
                'regular_test'         => 'success',
                'created_at'           => '2025-03-15 10:00:00',
            ]);
        }

        // 2. Registrants TA 2026/2027 (Akademik Berjalan)
        if ($ay2026) {
            Registrant::factory(6)->create([
                'academic_year_id'     => $ay2026->id,
                'approval_status'      => 'approve',
                'data_validation'      => 'valid',
                'data_validation_note' => 'Berkas lengkap dan terverifikasi',
                'regular_test'         => 'success',
                'created_at'           => '2026-03-20 09:30:00',
            ]);
        }

        // 3. Active PSB Applicants TA 2027/2028 (PSB Open)
        if ($ay2027) {
            // 4 Approved
            Registrant::factory(4)->create([
                'academic_year_id'     => $ay2027->id,
                'approval_status'      => 'approve',
                'data_validation'      => 'valid',
                'data_validation_note' => 'Berkas lengkap dan lulus tes seleksi',
                'regular_test'         => 'success',
                'created_at'           => now()->subDays(rand(10, 20)),
            ]);

            // 4 Waiting
            Registrant::factory(4)->create([
                'academic_year_id'     => $ay2027->id,
                'approval_status'      => 'wait',
                'data_validation'      => null,
                'data_validation_note' => null,
                'regular_test'         => null,
                'created_at'           => now()->subDays(rand(1, 10)),
            ]);

            // 2 Rejected
            Registrant::factory(2)->create([
                'academic_year_id'     => $ay2027->id,
                'approval_status'      => 'reject',
                'data_validation'      => 'invalid',
                'data_validation_note' => 'Persyaratan administrasi tidak memenuhi ketentuan',
                'regular_test'         => 'failed',
                'created_at'           => now()->subDays(rand(5, 15)),
            ]);

            // Set predictable demo account for active PSB applicant
            $demoPsb = Registrant::where('academic_year_id', $ay2027->id)->where('approval_status', 'approve')->first();
            if ($demoPsb) {
                $demoPsb->update([
                    'email'    => 'santribaru@pondokroja.com',
                    'password' => Hash::make('password')
                ]);
            }
        }
    }
}
