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
        $province         = Province::first();
        $regency          = Regency ::where('province_id', $province->id)->first();
        $district         = District::where('regency_id', $regency->id)->first();
        static $increment = 2;

        return [
            'academic_year_id'         => 2,
            'level_id'                 => rand(1, 2),
            'registrant_id'            => 'PR' . now()->format('Y') . '00000' . $increment++,
            'registration_path'        => $this->faker->randomElement(['reguler', 'indent']),
            'data_validation'          => null,
            'data_validation_note'     => null,
            'indent_test'              => null,
            'regular_test'             => null,
            'test_announcement'        => null,
            'approval_status'          => 'wait',
            'registered_by_admin'      => 1,

            // Account data
            'email'                    => $this->faker->email,
            'is_blocked'               => 0,
            'blocked_at'               => null,
            'password'                 => Hash::make('tebar!Dev9'),
            'enabled_2fa'              => $this->faker->randomElement([1, 0]),
            'email_verified_at'        => null,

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
            'province_id'              => $province->id,
            'regency_id'               => $regency->id,
            'district_id'              => $district->id,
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
            'school_province_id'       => $province->id,
            'school_regency_id'        => $regency->id,
            'school_district_id'       => $district->id,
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
            'family_province_id'       => $province->id,
            'family_regency_id'        => $regency->id,
            'family_district_id'       => $district->id,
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
            'guardian_province_id'     => $province->id,
            'guardian_regency_id'      => $regency->id,
            'guardian_district_id'     => $district->id,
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

            'created_at'               => now()->subDays(rand(1, 30))->subMonth(rand(1, 30))
        ];
    }
}
