<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('levels')->insert([
            [
                'id'         => 3,
                'name'       => 'Pengabdian',
                'status'     => 'hide',
                'created_at' => now()
            ],
            [
                'id'         => 2,
                'name'       => 'Setingkat SMA',
                'status'     => 'show',
                'created_at' => now()
            ],
            [
                'id'         => 1,
                'name'       => 'Setingkat SMP',
                'status'     => 'show',
                'created_at' => now()
            ]
        ]);
    }
}
