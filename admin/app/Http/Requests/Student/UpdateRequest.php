<?php

namespace App\Http\Requests\Student;

use App\Models\SettingForm;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use App\Http\Requests\Register\FamilyRequest;
use App\Http\Requests\Register\GuardianRequest;
use App\Http\Requests\Register\IdentityRequest;
use App\Http\Requests\Register\PersonalRequest;
use App\Http\Traits\Requests\GroupPassValidation;

class UpdateRequest extends FormRequest
{
    use GroupPassValidation;

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $personal_rules = collect((new PersonalRequest())->rules())->except(['registration_path', 'academic_year_id'])->toArray();
        $identity_rules = (new IdentityRequest())->rules();
        $family_rules = (new FamilyRequest())->rules();
        $guardian_rules = (new GuardianRequest())->rules();

        return array_merge($personal_rules, $identity_rules, $family_rules, $guardian_rules, [
            'nis' => ['bail', 'nullable', 'numeric', 'digits:7', Rule::unique('students', 'nis')->withoutTrashed()->ignore(optional($this->route('student_grade'))->student_id, 'id')],
            'email' => ['bail', 'nullable', 'email', 'required_with:password', Rule::unique('students', 'email')->withoutTrashed()->ignore(optional($this->route('student_grade'))->student_id, 'id')],
            'password' => 'bail|nullable|min:8|confirmed|required_with:password_confirmation',
            'password_confirmation' => 'bail|nullable',
            'is_blocked' => 'required|boolean',
            'dropout_note' => 'nullable|string',
            'sub_grade' => 'nullable|string',
            'major_name' => 'nullable|string',
        ]);
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        $setting_forms = SettingForm::all();
        $personal_attributes = (new PersonalRequest())->attributes();
        $identity_attributes = (new IdentityRequest())->attributes();
        $family_attributes = (new FamilyRequest())->attributes();
        $guardian_attributes = (new GuardianRequest())->attributes();

        return array_merge($personal_attributes, $identity_attributes, $family_attributes, $guardian_attributes, [
            'school_province_id' => 'provinsi dari ' . $this->getFormLabel($setting_forms, 21),
            'school_regency_id' => 'kabupaten dari ' . $this->getFormLabel($setting_forms, 21),
            'school_district_id' => 'kecamatan dari ' . $this->getFormLabel($setting_forms, 21),
            'school_address_detail' => 'detail alamat dari ' . $this->getFormLabel($setting_forms, 21),
            'school_postal_code' => 'kode pos dari ' . $this->getFormLabel($setting_forms, 21),

            'family_province_id' => 'provinsi dari ' . $this->getFormLabel($setting_forms, 51),
            'family_regency_id' => 'kabupaten dari ' . $this->getFormLabel($setting_forms, 51),
            'family_district_id' => 'kecamatan dari ' . $this->getFormLabel($setting_forms, 51),
            'family_village' => 'kelurahan dari ' . $this->getFormLabel($setting_forms, 51),
            'family_sub_village' => 'dusun ' . $this->getFormLabel($setting_forms, 51),
            'family_rt' => 'rt ' . $this->getFormLabel($setting_forms, 51),
            'family_rw' => 'rw ' . $this->getFormLabel($setting_forms, 51),
            'family_street' => 'jalan ' . $this->getFormLabel($setting_forms, 51),

            'guardian_province_id' => 'provinsi dari ' . $this->getFormLabel($setting_forms, 61),
            'guardian_regency_id' => 'kabupaten dari ' . $this->getFormLabel($setting_forms, 61),
            'guardian_district_id' => 'kecamatan dari ' . $this->getFormLabel($setting_forms, 61),
            'guardian_village' => 'kelurahan dari ' . $this->getFormLabel($setting_forms, 61),
            'guardian_sub_village' => 'dusun ' . $this->getFormLabel($setting_forms, 61),
            'guardian_rt' => 'rt ' . $this->getFormLabel($setting_forms, 61),
            'guardian_rw' => 'rw ' . $this->getFormLabel($setting_forms, 61),
            'guardian_street' => 'jalan ' . $this->getFormLabel($setting_forms, 61),

            'nis' => 'NISP',
            'email' => 'email',
            'password' => 'password',
            'password_confirmation' => 'konfirmasi password',
            'dropout_note' => 'catatan keluar',
            'sub_grade' => 'subkelas',
            'major_name' => 'jurusan'
        ]);
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        $personal_messages = (new PersonalRequest())->messages();
        $identity_messages = (new IdentityRequest())->messages();
        $family_messages = (new FamilyRequest())->messages();
        $guardian_messages = (new GuardianRequest())->messages();
        $nisp_messages = [
            'nis.unique' => 'NISP sudah ada dalam basis data. <br> Mohon gunakan yang lain.',
        ];

        return array_merge($personal_messages, $identity_messages, $family_messages, $guardian_messages, $nisp_messages);
    }
}
