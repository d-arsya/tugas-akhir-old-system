<?php

namespace Database\Factories;

use App\Models\StudentGrade;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentGradeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = StudentGrade::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $province = 33;
        $regency  = 3311;
        $district = 3311040;
        static $a = 1;
        $grade = rand(1, 6);
        $level_id = $grade <= 3 ? 1 : 2;

        $schools = [
            'SD Muhammadiyah 1 Sukoharjo', 'MIN 4 Baki Sukoharjo', 'SDIT Al Firdaus Surakarta',
            'MIT Lailatul Qodar Kenep', 'SDI Amanah Ummah Surakarta', 'SDN 03 Lempong Karanganyar',
            'SDIT Al Hadi Mojolaban', 'Kuttab Harun Ar Rasyid Surakarta', 'SMP IT Nur Hidayah Surakarta'
        ];
        $achievements = [
            'Juara 1 MHQ 5 Juz Tingkat Karesidenan',
            'Juara 2 Pidato Bahasa Arab',
            'Juara 1 Cerdas Cermat PAI',
            'Juara 1 Musabaqah Hifdzil Hadits',
            'Juara 1 Kaligrafi Islam'
        ];
        $talents = [
            'Tahfidz Al-Quran', 'Kaligrafi & Khat Arab', 'Qiraah & Tilawah', 'Pidato Bahasa Arab & Inggris', 'Bela Diri Tapak Suci'
        ];

        return [
            'id'                       => $a,
            'level_id'                 => $level_id,
            'grade'                    => $grade,
            'major_name'               => $level_id == 2 ? $this->faker->randomElement(['IPA', 'IPS']) : null,
            'sub_grade'                => $this->faker->randomElement(['A', 'B', 'C']),
            'grade_status'             => 'active',
            'grade_note'               => $this->faker->randomElement(['pendaftaran', 'naik kelas', 'santri lama']),
            'prev_grade_note'          => null,
            'dropout_note'             => null,
            'current_academic_year'    => '2026/2027',
            'source'                   => 'pendaftaran',

            // Account data
            'student_id'               => $a++,

            // Personal data
            'fullname'                 => $this->faker->name('female'),
            'shortname'                => $this->faker->firstName('female'),
            'religion'                 => 'islam',
            'gender'                   => 'female',
            'place_of_birth'           => $this->faker->randomElement(['Sukoharjo', 'Surakarta', 'Karanganyar', 'Klaten', 'Boyolali', 'Wonogiri', 'Sragen']),
            'date_of_birth'            => now()->subYears(rand(12, 17))->format('Y-m-d'),
            'nationality'              => 'wni',
            'live_with'                => 'parent',
            'sibling_order'            => rand(1, 3),
            'number_of_sibling'        => rand(2, 4),
            'parent_status'            => 'father&mother',
            'child_status'             => 'biological_child',
            'phone'                    => 81234567890 + rand(1000, 9999),
            'province_id'              => $province,
            'regency_id'               => $regency,
            'district_id'              => $district,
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
            'school_province_id'       => $province,
            'school_regency_id'        => $regency,
            'school_district_id'       => $district,
            'school_address_detail'    => 'Sukoharjo, Jawa Tengah',
            'school_postal_code'       => 57552,

            // Identity data
            'weight'                   => rand(42, 56),
            'height'                   => rand(148, 168),
            'blood_type'               => $this->faker->randomElement(['a', 'b', 'ab', 'o']),
            'visual_condition'         => 'normal',
            'hearing_condition'        => 'normal',
            'immunization_given'       => 'complete',
            'reading'                  => 'quran',
            'jilid_chapter'            => rand(1, 5),
            'quran_memorizing'         => $this->faker->randomElement(['5 juz', '10 juz', '15 juz', '30 juz']),
            'learning_achievment'      => $this->faker->randomElement($achievements),
            'gift'                     => $this->faker->randomElement($talents),

            // Family data
            'father_fullname'          => $this->faker->name('male'),
            'father_religion'          => 'islam',
            'father_nationality'       => 'wni',
            'father_last_education'    => $this->faker->randomElement(['s1', 'sma', 'diploma', 's2']),
            'father_phone'             => 81200000000 + rand(10000, 99999),
            'father_whatsapp'          => 81200000000 + rand(10000, 99999),
            'father_job'               => $this->faker->randomElement(['PNS', 'Wiraswasta', 'Karyawan Swasta', 'Guru', 'Pedagang']),
            'mother_fullname'          => $this->faker->name('female'),
            'mother_religion'          => 'islam',
            'mother_nationality'       => 'wni',
            'mother_last_education'    => $this->faker->randomElement(['s1', 'sma', 'diploma']),
            'mother_phone'             => 81300000000 + rand(10000, 99999),
            'mother_whatsapp'          => 81300000000 + rand(10000, 99999),
            'mother_job'               => $this->faker->randomElement(['Ibu Rumah Tangga', 'Guru', 'PNS', 'Wiraswasta']),
            'family_province_id'       => $province,
            'family_regency_id'        => $regency,
            'family_district_id'       => $district,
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
