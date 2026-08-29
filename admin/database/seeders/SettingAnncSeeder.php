<?php

namespace Database\Seeders;

use App\Models\SettingAnncs;
use Illuminate\Database\Seeder;

class SettingAnncSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        SettingAnncs::create([
            'id'                      => 1,
            'success_desc'            => '<p>Barakallahu fiikum,</p><p>Selamat kepada Calon Santriwati Kami nyatakan DITERIMA sebagai Santriwati TMQ Pondok Rooihatul Jannah Tahun Ajaran 2026/2027.</p>',
            'failed_desc'             => '<p>Kepada Calon Santriwati, kami mengucapkan permohonan maaf belum dapat kami terima bergabung di TMQ Pondok Rooihatul Jannah.</p>',
            'failed_indent_test_desc' => '<p>Mohon maaf Peserta Calon Santriwati Tes Indent Belum dapat kami terima dan masih mempunyai kesempatan mengikuti Tes Reguler.</p>',
            'date_start'              => '01/07/2026',
            'date_end'                => '31/07/2026',
            'information'             => '<p>1. Membawa fotokopi Kartu Keluarga (KK)<br>2. Membawa fotokopi Akta Kelahiran<br>3. Membawa pas foto 3x4 (3 lembar)</p>',
            'additional_information'  => '<p>Membawa berkas PIP/KIP jika mempunyai.</p>',
            'created_at'              => now()
        ]);
    }
}
