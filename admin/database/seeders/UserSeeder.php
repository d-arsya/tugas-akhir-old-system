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
            // Sengaja saya kasih email saya untuk keperluan testing diserver. Jangan diganti!!
            // [
            //     'name'           => 'Angelina Doe',
            //     'email'          => 'tebar.development@gmail.com',
            //     'password'       => Hash::make('tebar!Dev9'),
            //     'remember_token' => Str::random(10),
            //     'blocked'        => 0,
            //     'blocked_at'     => NULL,
            //     'role'           => 'Superadmin',
            //     'created_at'     => now()
            // ],
			[
                'name'           => 'Angelina Doe',
                'email'          => 'tebar.development@gmail.com',
                'password'       => Hash::make('tebar!Dev9'),
                'remember_token' => Str::random(10),
                'gender'         => 'female',
                'is_blocked'     => 0,
                'blocked_at'     => NULL,
                'role'           => 'Superadmin',
                'created_at'     => now()
            ],
            [
                'name'           => 'Keanu Reeves',
                'email'          => 'brofitjp@outlook.com',
                'password'       => Hash::make('tebar!Dev9'),
                'remember_token' => Str::random(10),
                'gender'         => 'male',
                'is_blocked'     => 0,
                'blocked_at'     => NULL,
                'role'           => 'Superadmin',
                'created_at'     => now()
            ]
        ]);
    }
}
