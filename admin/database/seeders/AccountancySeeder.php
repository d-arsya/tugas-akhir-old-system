<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccountancySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('accountancies')
            ->insert([
                // [
                //     'id' => 10,
                //     'name' => 'Pendaftaran',
                //     'is_parent' => 0,
                //     'parent_id' => '9',
                //     'group' => 'income',
                //     'is_student_cost' => 1,
                //     'note' => 'lorem ipsum',
                //     'created_at' => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                // ],
                // [
                //     'id' => 9,
                //     'name' => 'Almari dan Bantal Guling',
                //     'is_parent' => 0,
                //     'parent_id' => '5',
                //     'group' => 'income',
                //     'is_student_cost' => 1,
                //     'note' => 'lorem ipsum',
                //     'created_at' => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                // ],
                // [
                //     'id' => 8,
                //     'name' => 'Kasur',
                //     'is_parent' => 0,
                //     'parent_id' => '5',
                //     'group' => 'income',
                //     'is_student_cost' => 1,
                //     'note' => 'lorem ipsum',
                //     'created_at' => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                // ],
                // [
                //     'id' => 7,
                //     'name' => 'Kitab',
                //     'is_parent' => 0,
                //     'parent_id' => '5',
                //     'group' => 'income',
                //     'is_student_cost' => 0,
                //     'note' => 'lorem ipsum',
                //     'created_at' => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                // ],
                // [
                //     'id' => 6,
                //     'name' => 'Seragam',
                //     'is_parent' => 0,
                //     'parent_id' => '5',
                //     'group' => 'income',
                //     'is_student_cost' => 1,
                //     'note' => 'lorem ipsum',
                //     'created_at' => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                // ],
                // [
                //     'id' => 5,
                //     'name' => 'Buku LKS',
                //     'is_parent' => '1',
                //     'parent_id' => NULL,
                //     'group' => 'income',
                //     'is_student_cost' => NULL,
                //     'note' => 'lorem ipsum',
                //     'created_at' => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                // ],
                // [
                //     'id' => 4,
                //     'name' => 'Kesantrian',
                //     'is_parent' => 0,
                //     'parent_id' => '3',
                //     'group' => 'income',
                //     'is_student_cost' => 1,
                //     'note' => 'lorem ipsum',
                //     'created_at' => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                // ],
                [
                    'id' => 3,
                    'name' => 'Syahriyah',
                    'is_parent' => 0,
                    'parent_id' => '1',
                    'group' => 'income',
                    'is_student_cost' => 1,
                    'note' => 'lorem ipsum',
                    'created_at' => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                ],
                [
                    'id' => 2,
                    'name' => 'Wakaf Produktif',
                    'is_parent' => 0,
                    'parent_id' => '1',
                    'group' => 'income',
                    'is_student_cost' => 1,
                    'note' => 'lorem ipsum',
                    'created_at' => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                ],
                [
                    'id' => 1,
                    'name' => 'Pembayaran Santri Tipe A',
                    'is_parent' => '1',
                    'parent_id' => NULL,
                    'group' => NULL,
                    'is_student_cost' => 0,
                    'note' => 'lorem ipsum',
                    'created_at' => now()->subDays(rand(1, 10))->subMonth(rand(1, 30))
                ]
            ]);
    }
}
