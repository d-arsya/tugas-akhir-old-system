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
                'name'       => 'Setingkat SMP',
                'status'     => 'show',
                'created_at' => now()
            ],
            [
                'name'       => 'Setingkat SMA',
                'status'     => 'show',
                'created_at' => now()
            ],
            [
                'name'       => 'Pengabdian',
                'status'     => 'hide',
                'created_at' => now()
            ]
        ]);
    }
}
