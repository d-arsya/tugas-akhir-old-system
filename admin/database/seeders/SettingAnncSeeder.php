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
            // 'success_desc' => 'Selamat kamu DITERIMA sebagai santri di pondok kami.',
            // 'failed_desc' => 'Maaf kamu TIDAK DITERIMA sebagai santri di pondok kami.',
            // 'failed_indent_test_desc' => 'Kamu tidak lolos tes indent. Kamu masih punya kesempatan dengan mengikuti tes regular.',
            // 'date_start' => now()->format('d M Y'),
            // 'date_end' => now()->addDay()->format('d M Y'),
            // 'information' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Nobis, libero? Repudiandae ad, dolores animi vitae explicabo facere sequi officiis? Incidunt explicabo tempora omnis odio voluptates minus obcaecati commodi, magni et?',
            // 'additional_information' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Sequi voluptatem qui tenetur, ducimus reprehenderit totam sunt molestias, accusamus quas quam maxime labore exercitationem ex est iusto doloribus nam, consectetur eum.',
            'created_at' => now()
        ]);
    }
}
