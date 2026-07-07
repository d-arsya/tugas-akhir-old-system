<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Student;
use App\Models\SettingForm;
use Illuminate\Support\Arr;
use Tests\Support\DataHelper;
use Tests\Support\Superadmin;
use Tests\Support\SocietyData;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CreateStudentTest extends TestCase
{
    use RefreshDatabase, Superadmin, WithFaker, SocietyData, DataHelper;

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
    public function test_create_student_data($id)
    {
        $this->create_student($id, $this->array_disabled_data()[$id - 1]);
    }

    /**
     * Membuat student
     *
     * @param  mixed $id
     * @param  array $except
     */
    protected function create_student($id, array $except)
    {
        $response = $this
            ->actingAs($this->superadmin())
            ->get(route('student.create.data.personal'));

        $response->assertOk();

        $this->update_form_setting($id, '0');

        $this->personal_page($except);

        $this->identity_page($except);

        $this->family_page($except);

        $this->guardian_page($except);

        $this->attachment_page($except);

        $this->update_form_setting($id, '1');
    }

    /**
     * Personal data test
     *
     * @return void
     */
    protected function personal_page($except = [])
    {
        $response = $this
            ->withSession([
                'student-personal-data' => new Student(
                    array_merge(
                        [
                            'academic_year_id' => $this->academicYear()->id,
                            'grade' => strval($this->grade()->label),
                            'level_id' => $this->grade()->level->id,
                            'source' => 'pendaftaran'
                        ],
                        $this->personalData($except)
                    )
                )
            ])
            ->get(route('student.create.data.identity'));

        $response->assertOk();
    }

    /**
     * Identity data test
     *
     * @param  mixed $except
     * @return void
     */
    protected function identity_page($except = [])
    {
        $response = $this
            ->withSession([
                'student-identity-data' => new Student($this->identityData($except))
            ])
            ->get(route('student.create.data.family'));

        $response->assertOk();
    }

    /**
     * Family data test
     *
     * @param  mixed $except
     * @return void
     */
    public function family_page($except = [])
    {
        $response = $this
            ->withSession([
                'student-family-data' => new Student($this->familyData($except))
            ])
            ->get(route('student.create.data.guardian'));

        $response->assertOk();
    }

    /**
     * Guardian data test
     *
     * @param  mixed $except
     * @return void
     */
    public function guardian_page($except = [])
    {
        $response = $this
            ->withSession([
                'student-guardian-data' => new Student($this->guardianData($except))
            ])
            ->get(route('student.create.data.attachment'));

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

        $response = $this->json('POST', route('student.create.data.attachment'), $this->attachmentData($except));

        $response->assertOk();

        $this->assertDatabaseHas('student_grades', Arr::except($all_data, ['academic_year_id', 'source']));
        $this->assertDatabaseHas('students', Arr::only($all_data, ['email', 'academic_year_id', 'source']));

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
            session('student-personal-data')->toArray(),
            Arr::except(session('student-identity-data')->toArray(), ['disease_name', 'disease_status']),
            session('student-family-data')->toArray(),
            session('student-guardian-data')->toArray(),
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
