<?php

namespace Database\Factories;

use App\Models\Alumni;
use App\Models\Regency;
use App\Models\District;
use App\Models\Province;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Factories\Factory;

class AlumniFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Alumni::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $pastAcademicYear = \App\Models\AcademicYear::where('year', '2025/2026')->first() ?? \App\Models\AcademicYear::first();
        $achievements = [
            'Juara 1 MHQ 30 Juz Tingkat Nasional',
            'Lulusan Terbaik Program Tahfidz 30 Juz',
            'Juara 1 Pidato Bahasa Arab Nasional',
            'Juara 1 Karya Tulis Ilmiah Santri'
        ];
        $talents = [
            'Tahfidz Al-Quran 30 Juz', 'Bahasa Arab & Inggris Aktif', 'Khat & Kaligrafi Arab', 'Qari Internasional'
        ];

        return [
            'academic_year_id'         => $pastAcademicYear ? $pastAcademicYear->id : 1,
            'academic_year'            => '2025/2026',
            'nis'                      => '23' . sprintf('%04d', rand(1000, 9999)),
            'graduate_at'              => '2026-06-25 00:00:00',
            'graduate_year'            => '2026-06-25 00:00:00',
            'alumni_email'             => $this->faker->unique()->safeEmail,

            // Personal data
            'fullname'                 => $this->faker->name('female'),
            'shortname'                => $this->faker->firstName('female'),
            'religion'                 => 'islam',
            'gender'                   => 'female',
            'place_of_birth'           => $this->faker->randomElement(['Sukoharjo', 'Surakarta', 'Karanganyar', 'Klaten', 'Boyolali', 'Wonogiri', 'Sragen']),
            'date_of_birth'            => now()->subYears(rand(17, 19))->format('Y-m-d'),
            'nationality'              => 'wni',
            'live_with'                => 'parent',
            'sibling_order'            => 1,
            'number_of_sibling'        => 2,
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
            'school_name'              => 'TMQ Pondok Roja',
            'school_phone'             => 81392104443,
            'school_province_id'       => 33,
            'school_regency_id'        => 3311,
            'school_district_id'       => 3311040,
            'school_address_detail'    => 'Brumbung RT 03/02 Dukuh Sukoharjo',
            'school_postal_code'       => 57552,

            // Identity data
            'weight'                   => rand(45, 58),
            'height'                   => rand(150, 168),
            'blood_type'               => $this->faker->randomElement(['a', 'b', 'ab', 'o']),
            'visual_condition'         => 'normal',
            'hearing_condition'        => 'normal',
            'immunization_given'       => 'complete',
            'reading'                  => 'quran',
            'jilid_chapter'            => 1,
            'quran_memorizing'         => '30 juz',
            'learning_achievment'      => $this->faker->randomElement($achievements),
            'gift'                     => $this->faker->randomElement($talents),

            // Family data
            'father_fullname'          => $this->faker->name('male'),
            'father_religion'          => 'islam',
            'father_nationality'       => 'wni',
            'father_last_education'    => 's1',
            'father_phone'             => 81200000000 + rand(10000, 99999),
            'father_whatsapp'          => 81200000000 + rand(10000, 99999),
            'father_job'               => 'PNS',
            'mother_fullname'          => $this->faker->name('female'),
            'mother_religion'          => 'islam',
            'mother_nationality'       => 'wni',
            'mother_last_education'    => 's1',
            'mother_phone'             => 81300000000 + rand(10000, 99999),
            'mother_whatsapp'          => 81300000000 + rand(10000, 99999),
            'mother_job'               => 'Guru',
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
        ];
    }
}
