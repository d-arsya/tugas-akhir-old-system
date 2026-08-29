<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
            [
                'name'           => 'Pondok ROJA',
                'email'          => 'pondok.roja@gmail.com',
                'password'       => Hash::make('password'),
                'remember_token' => Str::random(10),
                'gender'         => 'male',
                'is_blocked'     => 0,
                'blocked_at'     => null,
                'role'           => 'Superadmin',
                'created_at'     => now()
            ],
            [
                'name'           => 'Admin PSB & Akademik',
                'email'          => 'admin@pondokroja.com',
                'password'       => Hash::make('password'),
                'remember_token' => Str::random(10),
                'gender'         => 'female',
                'is_blocked'     => 0,
                'blocked_at'     => null,
                'role'           => 'Admin',
                'created_at'     => now()
            ],
            [
                'name'           => 'Bendahara Pesantren',
                'email'          => 'bendahara@pondokroja.com',
                'password'       => Hash::make('password'),
                'remember_token' => Str::random(10),
                'gender'         => 'female',
                'is_blocked'     => 0,
                'blocked_at'     => null,
                'role'           => 'Bendahara',
                'created_at'     => now()
            ],
            [
                'name'           => 'Kasir E-Wallet TMQ',
                'email'          => 'kasir@pondokroja.com',
                'password'       => Hash::make('password'),
                'remember_token' => Str::random(10),
                'gender'         => 'male',
                'is_blocked'     => 0,
                'blocked_at'     => null,
                'role'           => 'Kasir E-Wallet',
                'created_at'     => now()
            ]
        ]);
    }
}
