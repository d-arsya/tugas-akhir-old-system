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
        DB::table('academic_years')
            ->insert([
                // [
                //     'id'              => 6,
                //     'year'            => '2018/2019',
                //     'active_kbm'      => '2018-07-01',
                //     'note'            => 'Lorem',
                //     'status'          => 1,
                //     'serial_number'   => '00001',
                //     'type'            => 'reguler',
                //     'is_current'      => 0,
                //     'cost_date_start' => '2018-06-07',
                //     'cost_date_end'   => '2019-06-07',
                //     'created_at'      => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                // ],
                // [
                //     'id'              => 5,
                //     'year'            => '2019/2020',
                //     'active_kbm'      => '2019-07-01',
                //     'note'            => 'Lorem',
                //     'status'          => 1,
                //     'serial_number'   => '00001',
                //     'cost_date_start' => '2019-06-07',
                //     'cost_date_end'   => '2020-06-07',
                //     'type'            => 'reguler',
                //     'is_current'      => 0,
                //     'created_at'      => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                // ],
                // [
                //     'id'              => 4,
                //     'year'            => '2020/2021',
                //     'active_kbm'      => '2020-07-01',
                //     'note'            => 'Lorem',
                //     'status'          => 1,
                //     'serial_number'   => '00001',
                //     'cost_date_start' => '2020-06-07',
                //     'cost_date_end'   => '2021-06-07',
                //     'type'            => 'reguler',
                //     'is_current'      => 0,
                //     'created_at'      => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                // ],
                // [
                //     'id'              => 3,
                //     'year'            => '2021/2022',
                //     'active_kbm'      => '2021-07-01',
                //     'note'            => 'Lorem',
                //     'status'          => 1,
                //     'serial_number'   => '00001',
                //     'cost_date_start' => '2021-06-07',
                //     'cost_date_end'   => '2022-06-07',
                //     'type'            => 'reguler',
                //     'is_current'      => 0,
                //     'created_at'      => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                // ],
                // [
                //     'id'              => 2,
                //     'year'            => '2022/2023',
                //     'active_kbm'      => '2022-07-01',
                //     'note'            => 'Lorem',
                //     'status'          => 1,
                //     'serial_number'   => '00001',
                //     'cost_date_start' => '2022-06-07',
                //     'cost_date_end'   => '2023-06-07',
                //     'type'            => 'reguler',
                //     'is_current'      => 1,
                //     'created_at'      => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                // ],
                // [
                //     'id'              => 1,
                //     'year'            => 'Archive',
                //     'active_kbm'      => '2022-07-01',
                //     'note'            => 'Lorem',
                //     'status'          => 0,
                //     'serial_number'   => '00001',
                //     'cost_date_start' => NULL,
                //     'cost_date_end'   => NULL,
                //     'type'            => 'reguler',
                //     'is_current'      => 0,
                //     'created_at'      => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                // ]
                
                [
                    'id'              => 8,
                    'year'            => '2020/2021',
                    'active_kbm'      => '2020-06-01',
                    'note'            => 'Lorem',
                    'status'          => 0,
                    'serial_number'   => '00001',
                    'type'            => 'reguler',
                    'is_current'      => 0,
                    'cost_date_start' => '2020-06-01',
                    'cost_date_end'   => '2021-06-01',
                    'created_at'      => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                ],
                [
                    'id'              => 7,
                    'year'            => '2021/2022',
                    'active_kbm'      => '2021-06-01',
                    'note'            => 'Lorem',
                    'status'          => 0,
                    'serial_number'   => '00001',
                    'cost_date_start' => '2021-06-01',
                    'cost_date_end'   => '2022-06-01',
                    'type'            => 'reguler',
                    'is_current'      => 1,
                    'created_at'      => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                ],
                [
                    'id'              => 6,
                    'year'            => '2022/2023',
                    'active_kbm'      => '2022-06-01',
                    'note'            => 'Lorem',
                    'status'          => 0,
                    'serial_number'   => '00001',
                    'cost_date_start' => '2022-06-01',
                    'cost_date_end'   => '2023-06-01',
                    'type'            => 'reguler',
                    'is_current'      => 0,
                    'created_at'      => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                ],
                [
                    'id'              => 5,
                    'year'            => '2023/2024',
                    'active_kbm'      => '2023-06-01',
                    'note'            => 'Lorem',
                    'status'          => 1,
                    'serial_number'   => '00001',
                    'cost_date_start' => '2023-06-01',
                    'cost_date_end'   => '2024-06-01',
                    'type'            => 'reguler',
                    'is_current'      => 0,
                    'created_at'      => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                ],
                [
                    'id'              => 4,
                    'year'            => '2024/2025',
                    'active_kbm'      => '2024-06-01',
                    'note'            => 'Lorem',
                    'status'          => 1,
                    'serial_number'   => '00001',
                    'cost_date_start' => '2024-06-01',
                    'cost_date_end'   => '2025-06-01',
                    'type'            => 'reguler',
                    'is_current'      => 0,
                    'created_at'      => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                ],
                [
                    'id'              => 3,
                    'year'            => '2025/2026',
                    'active_kbm'      => '2025-06-01',
                    'note'            => 'Lorem',
                    'status'          => 1,
                    'serial_number'   => '00001',
                    'cost_date_start' => '2025-06-01',
                    'cost_date_end'   => '2026-06-01',
                    'type'            => 'reguler',
                    'is_current'      => 0,
                    'created_at'      => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                ],
                [
                    'id'              => 2,
                    'year'            => '2026/2027',
                    'active_kbm'      => '2026-06-01',
                    'note'            => 'Lorem',
                    'status'          => 1,
                    'serial_number'   => '00001',
                    'cost_date_start' => '2026-06-01',
                    'cost_date_end'   => '2027-06-01',
                    'type'            => 'reguler',
                    'is_current'      => 0,
                    'created_at'      => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                ],
                [
                    'id'              => 1,
                    'year'            => 'Archive',
                    'active_kbm'      => '2020-06-01',
                    'note'            => 'Lorem',
                    'status'          => 0,
                    'serial_number'   => '00001',
                    'cost_date_start' => NULL,
                    'cost_date_end'   => NULL,
                    'type'            => 'reguler',
                    'is_current'      => 0,
                    'created_at'      => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                ]
            ]);
    }
}

