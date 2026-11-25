<?php

namespace App\Http\Requests\Register;

use App\Models\Registrant;
use App\Models\SettingForm;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Http\FormRequest;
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
        if ($this->registeredByAdmin()) {
            return $this->registeredByAdminRules();
        }

        return $this->defaultRules();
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

            'email' => 'email',
            'password' => 'password',
            'password_confirmation' => 'konfirmasi password',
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

        return array_merge($personal_messages, $identity_messages, $family_messages, $guardian_messages);
    }

    /**
     * Validasi jika pendaftar di daftarkan oleh admin
     *
     * @return array
     */
    protected function defaultRules()
    {
        return [
            'is_blocked' => 'required|boolean'
        ];
    }

    /**
     * Validasi jika pendaftar tidak di daftarkan oleh admin
     *
     * @return array
     */
    protected function registeredByAdminRules()
    {
        $personal_rules = (new PersonalRequest())->rules();
        $identity_rules = (new IdentityRequest())->rules();
        $family_rules = (new FamilyRequest())->rules();
        $guardian_rules = (new GuardianRequest())->rules();

        return array_merge($personal_rules, $identity_rules, $family_rules, $guardian_rules, [
            'email' => 'bail|nullable|email|required_with:password|unique:registrants,email,' . $this->route('registrant')->id . '|unique:students,email',
            'password' => 'bail|nullable|min:8|confirmed|required_with:password_confirmation',
            'password_confirmation' => 'bail|nullable',
            'is_blocked' => 'required|boolean'
        ]);
    }

    /**
     * Cek jika pendaftar di daftarkan oleh admin
     *
     * @return boolean
     */
    protected function registeredByAdmin()
    {
        return $this->route('registrant')->registered_by_admin;
    }
}
