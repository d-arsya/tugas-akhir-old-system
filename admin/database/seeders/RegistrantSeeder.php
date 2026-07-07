<?php

namespace Database\Seeders;

use App\Models\Regency;
use App\Models\District;
use App\Models\Province;
use App\Models\Registrant;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegistrantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Registrant::factory(10)->create();

        $registrants = Registrant::take(2)->get();

        foreach ($registrants as $key => $registrant) {
            $registrant->update([
                'email'     => $key == 0 ? 'tebar.development@gmail.com' : 'brofitjp@outlook.com',
                'password'  => Hash::make('tebar!Dev9')
            ]);
        }
    }
}
