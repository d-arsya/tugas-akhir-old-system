<?php

namespace Database\Seeders;

use Faker\Factory as Faker;
use App\Models\Merchant;
use App\Models\User;
use Illuminate\Database\Seeder;

class MerchantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Merchant::create([
            'id'            => 1,
            'name'          => 'Toko Pondok Roja',
            'email'         => 'bisniscenter.roja@gmail.com',
            'password'      => bcrypt('password'),
            'enabled_2fa'   => 0,
            'unique_number' => '2026001',
            'phone'         => '085229851421',
            'photo'         => null,
            'address'       => 'Brumbung Dukuh Sukoharjo',
            'merchant_name' => 'Toko Pondok Roja',
            'gender'        => 'male',
            'is_blocked'    => 0,
            'created_at'    => now()
        ]);

        Merchant::create([
            'id'            => 2,
            'name'          => 'OPH ROJA 1',
            'email'         => 'ophroja1@gmail.com',
            'password'      => bcrypt('password'),
            'enabled_2fa'   => 0,
            'unique_number' => '2026002',
            'phone'         => '082226252767',
            'photo'         => null,
            'address'       => 'Pondok Roja Pusat',
            'merchant_name' => 'OPH Roja 1',
            'gender'        => 'female',
            'is_blocked'    => 0,
            'created_at'    => now()
        ]);

        Merchant::create([
            'id'            => 3,
            'name'          => 'Koperasi Santri Putri',
            'email'         => 'koperasi.putri@gmail.com',
            'password'      => bcrypt('password'),
            'enabled_2fa'   => 0,
            'unique_number' => '2026003',
            'phone'         => '081234567891',
            'photo'         => null,
            'address'       => 'Kompleks Asrama Putri Pondok Roja',
            'merchant_name' => 'Koperasi Santri Putri',
            'gender'        => 'female',
            'is_blocked'    => 0,
            'created_at'    => now()
        ]);
    }
}
