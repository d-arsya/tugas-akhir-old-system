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

        $province = \App\Models\Province::first();
        $regency  = $province ? \App\Models\Regency::where('province_id', $province->id)->first() : null;
        $district = $regency ? \App\Models\District::where('regency_id', $regency->id)->first() : null;

        SettingSchool::create([
            'id'           => 1,
            'name'         => 'TMQ (TARBIYYATU MUHAFFIZHATIL QUR\'AN) PONDOK ROJA',
            'slogan'       => 'Siapapun Berhak Menjadi Apapun Dalam Bingkai Al-Qur\'an',
            'phone'        => 81392104443,
            'province_id'  => 33,
            'regency_id'   => 3311,
            'district_id'  => 3311040,
            'full_address' => 'Brumbung RT 03/02 Kelurahan Dukuh',
            'created_at'   => now()
        ]);
    }
}
