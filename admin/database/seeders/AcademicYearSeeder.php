<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AcademicYearSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('academic_years')->insert([
            [
                'id'              => 1,
                'year'            => '2023/2024',
                'active_kbm'      => '2023-07-01',
                'note'            => 'Tahun Ajaran 2023/2024 (Selesai)',
                'status'          => 0,
                'serial_number'   => '001',
                'cost_date_start' => '2023-07-01',
                'cost_date_end'   => '2024-06-30',
                'type'            => 'reguler',
                'is_current'      => 0,
                'created_at'      => now()->subMonths(36)
            ],
            [
                'id'              => 2,
                'year'            => '2024/2025',
                'active_kbm'      => '2024-07-01',
                'note'            => 'Tahun Ajaran 2024/2025 (Selesai)',
                'status'          => 0,
                'serial_number'   => '001',
                'cost_date_start' => '2024-07-01',
                'cost_date_end'   => '2025-06-30',
                'type'            => 'reguler',
                'is_current'      => 0,
                'created_at'      => now()->subMonths(24)
            ],
            [
                'id'              => 3,
                'year'            => '2025/2026',
                'active_kbm'      => '2025-07-01',
                'note'            => 'Tahun Ajaran 2025/2026 (Selesai - Kelulusan Alumni 2026)',
                'status'          => 0,
                'serial_number'   => '001',
                'cost_date_start' => '2025-07-01',
                'cost_date_end'   => '2026-06-30',
                'type'            => 'reguler',
                'is_current'      => 0,
                'created_at'      => now()->subMonths(12)
            ],
            [
                'id'              => 4,
                'year'            => '2026/2027',
                'active_kbm'      => '2026-07-01',
                'note'            => 'SISTEM AKADEMIK BERJALAN TA 2026/2027',
                'status'          => 1,
                'serial_number'   => '01',
                'cost_date_start' => '2026-07-01',
                'cost_date_end'   => '2027-06-30',
                'type'            => 'reguler',
                'is_current'      => 1,
                'created_at'      => now()->subMonths(2)
            ],
            [
                'id'              => 5,
                'year'            => '2027/2028',
                'active_kbm'      => '2027-07-01',
                'note'            => 'SISTEM PENERIMAAN SANTRI BARU TMQ PONDOK ROJA TA 2027/2028',
                'status'          => 1,
                'serial_number'   => '001',
                'cost_date_start' => '2027-07-01',
                'cost_date_end'   => '2028-06-30',
                'type'            => 'reguler',
                'is_current'      => 0,
                'created_at'      => now()
            ]
        ]);
    }
}

