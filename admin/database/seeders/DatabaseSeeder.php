<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(UserSeeder::class);
        $this->call(SettingSeeder::class);
        $this->call(SettingAnncSeeder::class);
        $this->call(SettingFormSeeder::class);
        $this->call(MerchantSeeder::class);
        if (env('APP_ENV') != 'testing') {
            $this->call(ProvinceSeeder::class);
            $this->call(RegencySeeder::class);
            $this->call(DistrictSeeder::class);
            $this->call(VillageSeeder::class);
            $this->call(SettingSchoolSeeder::class);

            $this->call(LevelSeeder::class);
            $this->call(MajorSeeder::class);
            $this->call(AcademicYearSeeder::class);
            $this->call(GradeSeeder::class);
            $this->call(SubGradeSeeder::class);
            $this->call(LevelAcademicSeeder::class);

            // $this->call(StudentGradeSeeder::class);
            $this->call(AlumniSeeder::class);
            $this->call(StudentSeeder::class);
            $this->call(DiseaseHistorySeeder::class);
            $this->call(RegistrantSeeder::class);

            $this->call(AccountancySeeder::class);
            $this->call(StudentCostTermSeeder::class);

            $this->call(StudentCapabilitySeeder::class);
            $this->call(StudentInvoiceSeeder::class);
            $this->call(StudentTransactionSeeder::class);
            $this->call(StudentInvoiceTransactionSeeder::class);

            $this->call(EwalletSeeder::class);
            $this->call(EwalletTransactionSeeder::class);
        }
    }
}
