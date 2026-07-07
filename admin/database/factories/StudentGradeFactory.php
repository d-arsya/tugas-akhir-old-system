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
        $regency  = 3301;
        $district = 3301010;
        static $a = 1;
        $level_id = rand(1, 2);
        $filePath = public_path('storage');

        return [
            'id'                       => $a,
            'level_id'                 => 1,
            'grade'                    => 1,
            'major_name'               => 'IT',
            'sub_grade'                => 'Mawar',
            'grade_status'             => 'active',
            'grade_note'               => $this->faker->randomElement(['pendaftaran']), // ['pendaftaran', 'naik kelas', 'tinggal kelas', 'keluar', 'mutasi', 'kenaikan kelas', 'lulus']
            'prev_grade_note'          => null,
            'dropout_note'             => null,
            'current_academic_year'    => '2021/2022',

            // Account data
            'student_id'               => $a++,

            // Personal data
            'fullname'                 => $this->faker->name,
            'shortname'                => $this->faker->lastName,
            'religion'                 => 'islam',
            'gender'                   => $this->faker->randomElement(['male', 'female']),
            'place_of_birth'           => $this->faker->address,
            'date_of_birth'            => now()->subYears(rand(16, 18)),
            'nationality'              => 'wni',
            'live_with'                => 'parent',
            'sibling_order'            => 1,
            'number_of_sibling'        => 2,
            'parent_status'            => 'orphan',
            'child_status'             => 'adopted_child',
            'phone'                    => 12345678,
            'province_id'              => $province,
            'regency_id'               => $regency,
            'district_id'              => $district,
            'village'                  => 'Plumbon',
            'sub_village'              => 'Watusambang',
            'rt'                       => '04',
            'rw'                       => '06',
            'street'                   => 'Jl. Kenangan',
            'nisn'                     => $this->faker->uuid,
            'nik'                      => $this->faker->uuid,
            'kip'                      => $this->faker->uuid,
            'ksp'                      => $this->faker->uuid,
            'certificate_number'       => $this->faker->uuid,
            'school_name'              => 'SMA N Karangpandan',
            'school_phone'             => 12345678,
            'school_province_id'       => $province,
            'school_regency_id'        => $regency,
            'school_district_id'       => $district,
            'school_address_detail'    => $this->faker->address,
            'school_postal_code'       => 55076,

            // Identity data
            'weight'                   => 50,
            'height'                   => 170,
            'blood_type'               => 'o',
            'visual_condition'         => 'normal',
            'hearing_condition'        => 'normal',
            'immunization_given'       => 'complete',
            'reading'                  => 'quran',
            'jilid_chapter'            => 1,
            'quran_memorizing'         => '30 juz',
            'learning_achievment'      => 'Juara 1 lomba makan',
            'gift'                     => 'Tampan',

            // Family data
            'father_fullname'          => $this->faker->name,
            'father_religion'          => 'islam',
            'father_nationality'       => 'wni',
            'father_last_education'    => 'smp',
            'father_phone'             => 12345678,
            'father_whatsapp'          => 12345678,
            'father_job'               => 'PNS',
            'mother_fullname'          => $this->faker->name,
            'mother_religion'          => 'islam',
            'mother_nationality'       => 'wni',
            'mother_last_education'    => 'smp',
            'mother_phone'             => 12345678,
            'mother_whatsapp'          => 12345678,
            'mother_job'               => 'PNS',
            'family_province_id'       => $province,
            'family_regency_id'        => $regency,
            'family_district_id'       => $district,
            'family_village'           => 'Plumbon',
            'family_sub_village'       => 'Watusambang',
            'family_rt'                => '04',
            'family_rw'                => '06',
            'family_street'            => 'Jl. Kenangan',

            // Guardian data
            'guardian_fullname'        => $this->faker->name,
            'guardian_religion'        => 'islam',
            'guardian_nationality'     => 'wni',
            'guardian_last_education'  => 'smp',
            'guardian_phone'           => 12345678,
            'guardian_whatsapp'        => 12345678,
            'guardian_job'             => 'PNS',
            'guardian_province_id'     => $province,
            'guardian_regency_id'      => $regency,
            'guardian_district_id'     => $district,
            'guardian_village'         => 'Plumbon',
            'guardian_sub_village'     => 'Watusambang',
            'guardian_rt'              => '04',
            'guardian_rw'              => '06',
            'guardian_street'          => 'Jl. Kenangan',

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
