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
            'email'         => 'tebar-merchant@mail.com',
            'password'      => bcrypt('123456'),
            'enabled_2fa'   => 0,
            'name'          => 'Tebar Merchant',
            'unique_number' => '2023001',
            'phone'         => '081234567890',
            'photo'         => null,
            'address'       => 'Jl. Palem, RT.05/RW.IX 57552 Cemani Jawa Tengah',
            'merchant_name' => 'Tebar Digital',
        ]);
    }
}
