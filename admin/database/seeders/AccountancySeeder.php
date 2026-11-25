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
        $parentId = DB::table('accountancies')->insertGetId([
            'name'            => 'Pembayaran Santri A',
            'is_parent'       => 1,
            'parent_id'       => null,
            'group'           => null,
            'is_student_cost' => 0,
            'note'            => 'Pos Pembayaran Santri',
            'created_at'      => now()
        ]);

        DB::table('accountancies')->insert([
            [
                'name'            => 'Wakaf Tunai',
                'is_parent'       => 0,
                'parent_id'       => $parentId,
                'group'           => 'income',
                'is_student_cost' => 1,
                'note'            => 'Wakaf pengembangan sarana prasarana',
                'created_at'      => now()
            ],
            [
                'name'            => 'Syahriyah',
                'is_parent'       => 0,
                'parent_id'       => $parentId,
                'group'           => 'income',
                'is_student_cost' => 1,
                'note'            => 'SPP bulanan dan uang makan',
                'created_at'      => now()
            ],
            [
                'name'            => 'Kesantrian',
                'is_parent'       => 0,
                'parent_id'       => $parentId,
                'group'           => 'income',
                'is_student_cost' => 1,
                'note'            => 'Biaya kegiatan dan pembinaan santri',
                'created_at'      => now()
            ],
            [
                'name'            => 'Buku LKS',
                'is_parent'       => 0,
                'parent_id'       => $parentId,
                'group'           => 'income',
                'is_student_cost' => 1,
                'note'            => 'Lembar Kerja Siswa',
                'created_at'      => now()
            ],
            [
                'name'            => 'Kitab',
                'is_parent'       => 0,
                'parent_id'       => $parentId,
                'group'           => 'income',
                'is_student_cost' => 1,
                'note'            => 'Paket kitab kepesantrenan',
                'created_at'      => now()
            ],
            [
                'name'            => 'Seragam',
                'is_parent'       => 0,
                'parent_id'       => $parentId,
                'group'           => 'income',
                'is_student_cost' => 1,
                'note'            => 'Paket seragam santri',
                'created_at'      => now()
            ],
            [
                'name'            => 'Kasur',
                'is_parent'       => 0,
                'parent_id'       => $parentId,
                'group'           => 'income',
                'is_student_cost' => 1,
                'note'            => 'Perlengkapan kasur asrama',
                'created_at'      => now()
            ],
            [
                'name'            => 'Bantal-guling',
                'is_parent'       => 0,
                'parent_id'       => $parentId,
                'group'           => 'income',
                'is_student_cost' => 1,
                'note'            => 'Bantal dan guling asrama',
                'created_at'      => now()
            ],
            [
                'name'            => 'Almari',
                'is_parent'       => 0,
                'parent_id'       => $parentId,
                'group'           => 'income',
                'is_student_cost' => 1,
                'note'            => 'Almari santri asrama',
                'created_at'      => now()
            ]
        ]);
    }
}
