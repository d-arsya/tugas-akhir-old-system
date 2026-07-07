<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Level;
use App\Models\Registrant;
use App\Models\SettingForm;
use Illuminate\Support\Arr;
use Tests\Support\DataHelper;
use Tests\Support\Superadmin;
use Tests\Support\SocietyData;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CreateRegistrantTest extends TestCase
{
    use RefreshDatabase, WithFaker, Superadmin, SocietyData, DataHelper;

    public function idDataProvider()
    {
        $multi = [];
        $id_array = collect(range(1, 69))->except([22, 29, 31, 34, 36, 51, 53, 61])->toArray();
        foreach ($id_array as $id) {
            array_push($multi, array($id));
        }
        return $multi;
    }

    /**
     * @dataProvider idDataProvider
     */
    public function test_create_registrant_data($id)
    {
        $this->create_registrant($id, $this->array_disabled_data()[$id - 1]);
    }

    /**
     * Membuat registrant
     *
     * @param  mixed $id
     * @param  array $except
     */
    protected function create_registrant($id, array $except)
    {
        $response = $this
            ->actingAs($this->superadmin())
            ->get('/registrant/create/personal');

        $response->assertOk();

        $this->update_form_setting($id, '0');

        $this->personal_data($except);

        $this->identity_data($except);

        $this->family_data($except);

        $this->guardian_data($except);

        $this->attachment_page($except);

        $this->update_form_setting($id, '1');
    }

    /**
     * Personal data test
     *
     * @return void
     */
    protected function personal_data($except = [])
    {
        if(Level::count() == 0) {
            Artisan::call('db:seed --class=LevelSeeder');
        }

        $response = $this
            ->withSession([
                'personal-data' => new Registrant(
                    array_merge(
                        [
                            'academic_year_id' => $this->academicYear()->id,
                            'level_id' => $this->grade()->level->id,
                            'registration_path' => $this->faker->randomElement(['indent', 'reguler'])
                        ],
                        $this->personalData($except)
                    )
                )
            ])
            ->get('/registrant/create/identity');

        $response->assertOk();
    }

    /**
     * Identity data test
     *
     * @param  mixed $except
     * @return void
     */
    protected function identity_data($except = [])
    {
        $response = $this
            ->withSession([
                'identity-data' => new Registrant($this->identityData($except))
            ])
            ->get('/registrant/create/family');

        $response->assertOk();
    }

    /**
     * Family data test
     *
     * @param  mixed $except
     * @return void
     */
    public function family_data($except = [])
    {
        $response = $this
            ->withSession([
                'family-data' => new Registrant($this->familyData($except))
            ])
            ->get('/registrant/create/guardian');

        $response->assertOk();
    }

    /**
     * Guardian data test
     *
     * @param  mixed $except
     * @return void
     */
    public function guardian_data($except = [])
    {
        $response = $this
            ->withSession([
                'guardian-data' => new Registrant($this->guardianData($except))
            ])
            ->get('/registrant/create/attachment');

        $response->assertOk();
    }

    /**
     * attachmentData
     *
     * @param  mixed $except
     * @return void
     */
    protected function attachment_page($except = [])
    {
        $all_data = $this->allSessionData();

        $disease_histories_data = $this->diseaseHistoriesData();

        $response = $this->json('POST', '/registrant/create/attachment', $this->attachmentData($except));

        $response->assertOk();

        $this->assertDatabaseHas('registrants', $all_data);
        if (in_array('disease_name', $except)) {
            $this->assertDatabaseMissing('disease_histories', $disease_histories_data);
        } else {
            $this->assertDatabaseHas('disease_histories', $disease_histories_data);
        }
    }

    /**
     * @return array
     */
    protected function allSessionData(): array
    {
        return array_merge(
            session('personal-data')->toArray(),
            Arr::except(session('identity-data')->toArray(), ['disease_name', 'disease_status']),
            session('family-data')->toArray(),
            session('guardian-data')->toArray(),
        );
    }

    /**
     * @return array
     */
    protected function diseaseHistoriesData(): array
    {
        return Arr::only($this->allData(), ['disease_name', 'disease_status']);
    }

    /**
     * Update form setting
     *
     * @param  mixed $id
     * @return void
     */
    protected function update_form_setting($id, string $status)
    {
        $setting_forms = SettingForm::find($id);
        $setting_forms->update([
            'status' => $status,
            'visibility' => $status
        ]);
    }

    /**
     * data form yang sesuai dengan tombol setting form
     *
     * @return array
     */
    protected function array_disabled_data()
    {
        return [
            ['fullname'],
            ['shortname'],
            ['religion'],
            ['gender'],
            ['place_of_birth'],
            ['date_of_birth'],
            ['nationality'],
            ['live_with'],
            ['sibling_order', 'number_of_sibling'],
            ['parent_status'],
            ['child_status'],
            ['phone'],
            ['province_id', 'regency_id', 'district_id', 'village', 'sub_village', 'rt', 'rw', 'street'],
            ['nisn'],
            ['nik'],
            ['ksp'],
            ['kip'],
            ['certificate_number'],
            ['school_name'],
            ['school_phone'],
            ['school_province_id', 'school_regency_id', 'school_district_id', 'school_address_detail', 'school_postal_code'],
            [],
            ['weight', 'height'], // 23
            ['blood_type'],
            ['visual_condition'],
            ['hearing_condition'],
            ['immunization_given'],
            ['disease_name', 'disease_status'], // 28
            [],
            ['learning_achievment'], //30
            [],
            ['reading'], //32
            ['quran_memorizing'],
            [],
            ['gift'], // 35
            [],
            ['father_fullname'], // 37
            ['father_religion'],
            ['father_nationality'],
            ['father_last_education'],
            ['father_phone'],
            ['father_whatsapp'],
            ['father_job'],
            ['mother_fullname'],
            ['mother_religion'],
            ['mother_nationality'],
            ['mother_last_education'],
            ['mother_phone'],
            ['mother_whatsapp'],
            ['mother_job'], // 50
            [],
            ['family_province_id', 'family_regency_id', 'family_district_id', 'family_village', 'family_sub_village', 'family_rt', 'family_rw', 'family_street'], // 52
            [],
            ['guardian_fullname'], // 54
            ['guardian_religion'],
            ['guardian_nationality'],
            ['guardian_last_education'],
            ['guardian_phone'],
            ['guardian_whatsapp'],
            ['guardian_job'],
            [],
            [
                'guardian_province_id',
                'guardian_regency_id',
                'guardian_district_id',
                'guardian_village',
                'guardian_sub_village',
                'guardian_rt',
                'guardian_rw',
                'guardian_street'
            ], //62

            ['attach_certificate'],
            ['attach_photo'],
            ['attach_family_card'],
            ['attach_ksp'],
            ['attach_kip'],
            ['attach_report_card'],
            ['attach_birth_certificate']
        ];
    }
}
