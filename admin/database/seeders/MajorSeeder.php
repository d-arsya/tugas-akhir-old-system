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
        $levelSma = DB::table('levels')->where('name', 'Setingkat SMA')->first();

        DB::table('majors')->insert([
            [
                'level_id'   => $levelSma->id ?? 2,
                'name'       => 'IPA',
                'desc'       => 'Jurusan Ilmu Pengetahuan Alam',
                'created_at' => now(),
            ],
            [
                'level_id'   => $levelSma->id ?? 2,
                'name'       => 'IPS',
                'desc'       => 'Jurusan Ilmu Pengetahuan Sosial',
                'created_at' => now(),
            ]
        ]);
    }
}
