<?php

namespace Database\Seeders;

use Faker\Provider\Lorem;
use App\Models\SettingSchool;
use Illuminate\Database\Seeder;
use Faker\Provider\id_ID\Address;

class SettingSchoolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = \Faker\Factory::create('id_ID');

        SettingSchool::create([
            // 'name'         => 'PONDOK ROJA',
            // 'slogan'       => 'Tagline Goes Here',
            // 'phone'        => '084229466996',
            // 'province_id'  => 14,
            // 'regency_id'   => 1403,
            // 'district_id'  => 1403021,
            // 'full_address' => (new Address($faker))->address(),
            'created_at'   => now()
        ]);
    }
}
