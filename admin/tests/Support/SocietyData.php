<?php

namespace Tests\Support;

use App\Models\Regency;
use App\Models\District;
use App\Models\Province;
use Illuminate\Support\Arr;
use Illuminate\Http\UploadedFile;
use Illuminate\Foundation\Testing\WithFaker;

trait SocietyData
{
    use WithFaker;

    /**
     * Data dummy personal
     *
     * @param  array $except [key data yang ingin di kecualikan]
     * @return array
     */
    public function personalData(array $except = [])
    {
        return collect([
            'fullname' => $this->faker->name,
            'shortname' => $this->faker->lastName,
            'religion' => getReligionName(rand(1, 5)),
            'gender' => $this->faker->randomElement(['male', 'female']),
            'place_of_birth' => $this->faker->address,
            'date_of_birth' => now()->subYears(rand(16, 18))->toDateString(),
            'nationality' => getNatioanlityName(rand(1, 2)),
            'live_with' => getLiveWithStatus(rand(1, 2)),
            'sibling_order' => '1',
            'number_of_sibling' => '2',
            'parent_status' => getParentCondition(rand(1, 2)),
            'child_status' => getChildStatus(rand(1, 2)),
            'phone' => 12345678,
            'province_id' => 33,
            'regency_id' => 3301,
            'district_id' => 3301010,
            'village' => 'Plumbon',
            'sub_village' => 'Watusambang',
            'rt' => '04',
            'rw' => '06',
            'street' => 'Jl. Kenangan',
            'nisn' => $this->faker->uuid,
            'nik' => $this->faker->uuid,
            'kip' => $this->faker->uuid,
            'ksp' => $this->faker->uuid,
            'certificate_number' => $this->faker->uuid,
            'school_name' => 'SMA N Karangpandan',
            'school_phone' => 12345678,
            'school_province_id' => 33,
            'school_regency_id' => 3301,
            'school_district_id' => 3301010,
            'school_address_detail' => $this->faker->address,
            'school_postal_code' => 55076,
        ])->except($except)->toArray();
    }

    /**
     * Data dummy identity
     *
     * @param  array $except [key data yang ingin di kecualikan]
     * @return array
     */
    public function identityData(array $except = [])
    {
        return collect([
            'weight' => $this->faker->randomElement([40, 50, 60]),
            'height' => $this->faker->randomElement([140, 150, 160]),
            'blood_type' => $this->faker->randomElement(['a', 'b', 'ab', 'o']),
            'visual_condition' => $this->faker->randomElement(['normal', 'abnormal']),
            'hearing_condition' => $this->faker->randomElement(['normal', 'abnormal']),
            'immunization_given' => $this->faker->randomElement(['complete', 'not_at_all']),
            'disease_name' => [
                0 => 'Kaitlin Burris'
            ],
            'disease_status' => [
                0 => 'masa perawatan'
            ],
            'learning_achievment' => $this->faker->paragraph,
            'reading' => getReadingStatus(rand(1, 2)),
            'jilid_chapter' => '30',
            'quran_memorizing' => 'Al-Baqarah',
            'gift' => 'Tampan'
        ])->except($except)->toArray();
    }

    /**
     * Data dummy family
     *
     * @param  array $except [key data yang ingin di kecualikan]
     * @return array
     */
    public function familyData(array $except = [])
    {
        return collect([
            'father_fullname' => $this->faker->name,
            'father_religion' => getReligionName(rand(1, 5)),
            'father_nationality' => getNatioanlityName(rand(1, 2)),
            'father_last_education' => getLastEducation(1, 5),
            'father_phone' => 12345678,
            'father_whatsapp' => 12345678,
            'father_job' => 'PNS',
            'mother_fullname' => $this->faker->name,
            'mother_religion' => getReligionName(rand(1, 5)),
            'mother_nationality' => getNatioanlityName(rand(1, 2)),
            'mother_last_education' => getLastEducation(1, 5),
            'mother_phone' => 12345678,
            'mother_whatsapp' => 12345678,
            'mother_job' => 'PNS',
            'family_province_id' => 33,
            'family_regency_id' => 3301,
            'family_district_id' => 3301010,
            'family_village' => 'Plumbon',
            'family_sub_village' => 'Watusambang',
            'family_rt' => '04',
            'family_rw' => '06',
            'family_street' => 'Jl. Kenangan',
        ])->except($except)->toArray();
    }

    /**
     * Data dummy guardian
     *
     * @param  array $except [key data yang ingin di kecualikan]
     * @return array
     */
    public function guardianData(array $except = [])
    {
        return collect([
            'guardian_fullname' => $this->faker->name,
            'guardian_religion' => getReligionName(rand(1, 5)),
            'guardian_nationality' => getNatioanlityName(rand(1, 2)),
            'guardian_last_education' => getLastEducation(1, 5),
            'guardian_phone' => 12345678,
            'guardian_whatsapp' => 12345678,
            'guardian_job' => 'PNS',
            'guardian_province_id' => 33,
            'guardian_regency_id' => 3301,
            'guardian_district_id' => 3301010,
            'guardian_village' => 'Plumbon',
            'guardian_sub_village' => 'Watusambang',
            'guardian_rt' => '04',
            'guardian_rw' => '06',
            'guardian_street' => 'Jl. Kenangan'
        ])->except($except)->toArray();
    }

    /**
     * Data dummy attachment
     *
     * @param  array $except [key data yang ingin di kecualikan]
     * @return array
     */
    public function attachmentData(array $except)
    {
        return collect([
            'attach_certificate' => UploadedFile::fake()->image('avatar.jpg'),
            'attach_photo' => UploadedFile::fake()->image('avatar.jpg'),
            'attach_family_card' => UploadedFile::fake()->image('avatar.jpg'),
            'attach_ksp' => UploadedFile::fake()->image('avatar.jpg'),
            'attach_kip' => UploadedFile::fake()->image('avatar.jpg'),
            'attach_report_card' => UploadedFile::fake()->image('avatar.jpg'),
            'attach_birth_certificate' => UploadedFile::fake()->image('avatar.jpg')
        ])->except($except)->toArray();
    }

    /**
     * @param  array $except
     * @return array
     */
    public function allData(array $except = [])
    {
        return Arr::except(array_merge(
            $this->personalData(),
            $this->identityData(),
            $this->familyData(),
            $this->guardianData()
        ), $except);
    }
}
