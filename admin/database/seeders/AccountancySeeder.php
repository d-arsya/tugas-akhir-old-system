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
        DB::table('accountancies')->insert([
            [
                'id'              => 1,
                'name'            => 'Pembayaran Santri A',
                'is_parent'       => 1,
                'parent_id'       => null,
                'group'           => null,
                'is_student_cost' => 0,
                'note'            => 'Pos Pembayaran Santri',
                'created_at'      => now()
            ],
            [
                'id'              => 2,
                'name'            => 'Wakaf Tunai',
                'is_parent'       => 0,
                'parent_id'       => '1',
                'group'           => 'income',
                'is_student_cost' => 1,
                'note'            => 'Wakaf pengembangan sarana prasarana',
                'created_at'      => now()
            ],
            [
                'id'              => 4,
                'name'            => 'Syahriyah',
                'is_parent'       => 0,
                'parent_id'       => '1',
                'group'           => 'income',
                'is_student_cost' => 1,
                'note'            => 'SPP bulanan dan uang makan',
                'created_at'      => now()
            ],
            [
                'id'              => 8,
                'name'            => 'Kesantrian',
                'is_parent'       => 0,
                'parent_id'       => '1',
                'group'           => 'income',
                'is_student_cost' => 1,
                'note'            => 'Biaya kegiatan dan pembinaan santri',
                'created_at'      => now()
            ],
            [
                'id'              => 9,
                'name'            => 'Buku LKS',
                'is_parent'       => 0,
                'parent_id'       => '1',
                'group'           => 'income',
                'is_student_cost' => 1,
                'note'            => 'Lembar Kerja Siswa',
                'created_at'      => now()
            ],
            [
                'id'              => 10,
                'name'            => 'Kitab',
                'is_parent'       => 0,
                'parent_id'       => '1',
                'group'           => 'income',
                'is_student_cost' => 1,
                'note'            => 'Paket kitab kepesantrenan',
                'created_at'      => now()
            ],
            [
                'id'              => 11,
                'name'            => 'Seragam',
                'is_parent'       => 0,
                'parent_id'       => '1',
                'group'           => 'income',
                'is_student_cost' => 1,
                'note'            => 'Paket seragam santri',
                'created_at'      => now()
            ],
            [
                'id'              => 12,
                'name'            => 'Kasur',
                'is_parent'       => 0,
                'parent_id'       => '1',
                'group'           => 'income',
                'is_student_cost' => 1,
                'note'            => 'Perlengkapan kasur asrama',
                'created_at'      => now()
            ],
            [
                'id'              => 13,
                'name'            => 'Bantal-guling',
                'is_parent'       => 0,
                'parent_id'       => '1',
                'group'           => 'income',
                'is_student_cost' => 1,
                'note'            => 'Bantal dan guling asrama',
                'created_at'      => now()
            ],
            [
                'id'              => 14,
                'name'            => 'Almari',
                'is_parent'       => 0,
                'parent_id'       => '1',
                'group'           => 'income',
                'is_student_cost' => 1,
                'note'            => 'Almari santri asrama',
                'created_at'      => now()
            ]
        ]);
    }
}
