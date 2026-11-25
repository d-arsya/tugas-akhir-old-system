<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Setting::create([
            'backup_frequency'   => 1,
            'mail_from_address'  => 'admin@pondokroja.com',
            'from_name'          => 'Pondok Pesantren Roja',
            'smtp_host'          => 'smtp.mailtrap.io',
            'smtp_port'          => '587',
            'type_of_encryption' => 'tls',
            'smtp_username'      => 'smtp_user',
            'smtp_password'      => 'secret',
            'enabled_2fa'        => 0
        ]);
    }
}
