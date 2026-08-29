<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MajorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('majors')->insert([
            [
                'id'         => 1,
                'level_id'   => 2,
                'name'       => 'IPA',
                'desc'       => 'Jurusan Ilmu Pengetahuan Alam',
                'created_at' => now(),
            ],
            [
                'id'         => 2,
                'level_id'   => 2,
                'name'       => 'IPS',
                'desc'       => 'Jurusan Ilmu Pengetahuan Sosial',
                'created_at' => now(),
            ]
        ]);
    }
}
