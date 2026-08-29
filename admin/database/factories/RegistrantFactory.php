<?php

namespace Database\Factories;

use App\Models\District;
use App\Models\Province;
use App\Models\Regency;
use App\Models\Registrant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class RegistrantFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Registrant::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition ()
    {
        $academicYear     = \App\Models\AcademicYear::where('is_current', 1)->first() ?? \App\Models\AcademicYear::first();
        static $increment = 1;

        $provinces = [33, 34, 35];
        $schools = [
            'SD Muhammadiyah 1 Sukoharjo', 'MIN 4 Baki Sukoharjo', 'SDIT Al Firdaus Surakarta',
            'MIT Lailatul Qodar Kenep', 'SDI Amanah Ummah Surakarta', 'SDN 03 Lempong Karanganyar',
            'SDIT Al Hadi Mojolaban', 'Kuttab Harun Ar Rasyid Surakarta', 'SDIT Nurul Istiqlal Klaten'
        ];
        $achievements = [
            'Juara 1 MHQ (Musabaqah Hifdzil Quran) 5 Juz',
            'Juara 2 Pidato Bahasa Arab Tingkat Kabupaten',
            'Juara 1 Cerdas Cermat PAI',
            'Juara 3 Musabaqah Tilawatil Quran (MTQ)',
            'Juara 1 Olimpiade Sains Matematika SD/MI'
        ];
        $talents = [
            'Tahfidz Al-Quran', 'Kaligrafi & Khat Arab', 'Qiraah & Tilawah', 'Public Speaking & Pidato', 'Bahasa Arab'
        ];
        $jobs = ['PNS / Guru', 'Wiraswasta', 'Karyawan Swasta', 'Pedagang', 'Dokter / Nakes', 'Dosen'];

        return [
            'academic_year_id'         => $academicYear ? $academicYear->id : 2,
            'level_id'                 => rand(1, 2),
            'registrant_id'            => 'PR2026' . sprintf('%04d', $increment++),
            'registration_path'        => $this->faker->randomElement(['reguler', 'indent']),
            'data_validation'          => $this->faker->randomElement(['valid', 'valid', null]),
            'data_validation_note'     => null,
            'indent_test'              => null,
            'regular_test'             => $this->faker->randomElement(['success', 'success', null]),
            'test_announcement'        => null,
            'approval_status'          => $this->faker->randomElement(['approve', 'approve', 'wait', 'reject']),
            'registered_by_admin'      => 1,

            // Account data
            'email'                    => $this->faker->unique()->safeEmail,
            'is_blocked'               => 0,
            'blocked_at'               => null,
            'password'                 => Hash::make('password'),
            'enabled_2fa'              => 0,

            // Personal data
            'fullname'                 => $this->faker->name('female'),
            'shortname'                => $this->faker->firstName('female'),
            'religion'                 => 'islam',
            'gender'                   => 'female',
            'place_of_birth'           => $this->faker->randomElement(['Sukoharjo', 'Surakarta', 'Karanganyar', 'Klaten', 'Boyolali', 'Wonogiri', 'Sragen']),
            'date_of_birth'            => now()->subYears(rand(12, 15))->format('Y-m-d'),
            'nationality'              => 'wni',
            'live_with'                => 'parent',
            'sibling_order'            => rand(1, 3),
            'number_of_sibling'        => rand(2, 4),
            'parent_status'            => 'father&mother',
            'child_status'             => 'biological_child',
            'phone'                    => 81234567890 + rand(1000, 9999),
            'province_id'              => 33,
            'regency_id'               => 3311,
            'district_id'              => 3311040,
            'village'                  => 'Dukuh',
            'sub_village'              => 'Brumbung',
            'rt'                       => '03',
            'rw'                       => '02',
            'street'                   => 'Jl. Pesantren Roja No. ' . rand(1, 50),
            'nisn'                     => '00' . rand(10000000, 99999999),
            'nik'                      => '331104' . rand(1000000000, 9999999999),
            'kip'                      => null,
            'ksp'                      => null,
            'certificate_number'       => 'DN-03/' . rand(100000, 999999),
            'school_name'              => $this->faker->randomElement($schools),
            'school_phone'             => 81200000000 + rand(1000, 9999),
            'school_province_id'       => 33,
            'school_regency_id'        => 3311,
            'school_district_id'       => 3311040,
            'school_address_detail'    => 'Sukoharjo, Jawa Tengah',
            'school_postal_code'       => 57552,

            // Identity data
            'weight'                   => rand(40, 55),
            'height'                   => rand(145, 165),
            'blood_type'               => $this->faker->randomElement(['a', 'b', 'ab', 'o']),
            'visual_condition'         => 'normal',
            'hearing_condition'        => 'normal',
            'immunization_given'       => 'complete',
            'reading'                  => 'quran',
            'jilid_chapter'            => rand(1, 5),
            'quran_memorizing'         => $this->faker->randomElement(['3 juz', '5 juz', '10 juz', 'Juz Amma']),
            'learning_achievment'      => $this->faker->randomElement($achievements),
            'gift'                     => $this->faker->randomElement($talents),

            // Family data
            'father_fullname'          => $this->faker->name('male'),
            'father_religion'          => 'islam',
            'father_nationality'       => 'wni',
            'father_last_education'    => $this->faker->randomElement(['s1', 'sma', 'diploma', 's2']),
            'father_phone'             => 81200000000 + rand(10000, 99999),
            'father_whatsapp'          => 81200000000 + rand(10000, 99999),
            'father_job'               => $this->faker->randomElement($jobs),
            'mother_fullname'          => $this->faker->name('female'),
            'mother_religion'          => 'islam',
            'mother_nationality'       => 'wni',
            'mother_last_education'    => $this->faker->randomElement(['s1', 'sma', 'diploma']),
            'mother_phone'             => 81300000000 + rand(10000, 99999),
            'mother_whatsapp'          => 81300000000 + rand(10000, 99999),
            'mother_job'               => $this->faker->randomElement(['Ibu Rumah Tangga', 'Guru', 'PNS', 'Wiraswasta']),
            'family_province_id'       => 33,
            'family_regency_id'        => 3311,
            'family_district_id'       => 3311040,
            'family_village'           => 'Dukuh',
            'family_sub_village'       => 'Brumbung',
            'family_rt'                => '03',
            'family_rw'                => '02',
            'family_street'            => 'Jl. Pesantren Roja No. ' . rand(1, 50),

            // Guardian data
            'guardian_fullname'        => null,
            'guardian_religion'        => null,
            'guardian_nationality'     => null,
            'guardian_last_education'  => null,
            'guardian_phone'           => null,
            'guardian_whatsapp'        => null,
            'guardian_job'             => null,
            'guardian_province_id'     => null,
            'guardian_regency_id'      => null,
            'guardian_district_id'     => null,
            'guardian_village'         => null,
            'guardian_sub_village'     => null,
            'guardian_rt'              => null,
            'guardian_rw'              => null,
            'guardian_street'          => null,

            // Attachment data
            'attach_certificate'       => null,
            'attach_photo'             => null,
            'attach_family_card'       => null,
            'attach_ksp'               => null,
            'attach_kip'               => null,
            'attach_report_card'       => null,
            'attach_birth_certificate' => null,

            'created_at'               => now()->subDays(rand(1, 30))
        ];
    }
}
