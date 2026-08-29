<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $smp = DB::table('levels')->where('name', 'Setingkat SMP')->first();
        $sma = DB::table('levels')->where('name', 'Setingkat SMA')->first();
        $pengabdian = DB::table('levels')->where('name', 'Pengabdian')->first();

        $smpId = $smp->id ?? 1;
        $smaId = $sma->id ?? 2;
        $pengabdianId = $pengabdian->id ?? 3;

        DB::table('grades')->insert([
            [
                'level_id' => $smpId,
                'label' => 1,
                'created_at' => now()->subDays(rand(1, 30))->subMonth(rand(1, 11))
            ],
            [
                'level_id' => $smpId,
                'label' => 2,
                'created_at' => now()->subDays(rand(1, 30))->subMonth(rand(1, 11))
            ],
            [
                'level_id' => $smpId,
                'label' => 3,
                'created_at' => now()->subDays(rand(1, 30))->subMonth(rand(1, 11))
            ],
            [
                'level_id' => $smaId,
                'label' => 4,
                'created_at' => now()->subDays(rand(1, 30))->subMonth(rand(1, 11))
            ],
            [
                'level_id' => $smaId,
                'label' => 5,
                'created_at' => now()->subDays(rand(1, 30))->subMonth(rand(1, 11))
            ],
            [
                'level_id' => $smaId,
                'label' => 6,
                'created_at' => now()->subDays(rand(1, 30))->subMonth(rand(1, 11))
            ],
            [
                'level_id' => $pengabdianId,
                'label' => 7,
                'created_at' => now()->subDays(rand(1, 30))->subMonth(rand(1, 11))
            ]
        ]);
    }
}
