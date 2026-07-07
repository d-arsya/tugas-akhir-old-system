<?php

namespace App\Http\Requests\Register;

use App\Models\Registrant;
use App\Models\SettingForm;
use App\Http\Traits\Requests\IsRequired;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use App\Http\Traits\Requests\GroupPassValidation;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Http\Controllers\Registrant\PersonalController;

class PersonalRequest extends FormRequest
{
    use IsRequired, GroupPassValidation;

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        session(['personal-data' => new Registrant($this->all())]);
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $setting_forms = SettingForm::all();

        return [
            'academic_year_id' => 'required|numeric',
            'level_id' => 'required|numeric',
            'registration_path' => 'required|in:indent,reguler',
            'fullname' => [$this->isRequired($setting_forms, 1), 'string'],
            'shortname' => [$this->isRequired($setting_forms, 2), 'string'],
            'religion' => [$this->isRequired($setting_forms, 3), 'in:islam,kristen,katolik,hindu,buddha,konghucu'],
            'gender' => [$this->isRequired($setting_forms, 4), 'in:male,female'],
            'place_of_birth' => [$this->isRequired($setting_forms, 5), 'string'],
            'date_of_birth' => [$this->isRequired($setting_forms, 6), 'string'],
            'nationality' => [$this->isRequired($setting_forms, 7), 'string'],
            'live_with' => [$this->isRequired($setting_forms, 8), 'in:parent,guardian'],
            'sibling_order' => [$this->isRequired($setting_forms, 9), 'string'],
            'number_of_sibling' => [$this->isRequired($setting_forms, 9), 'string'],
            'parent_status' => [$this->isRequired($setting_forms, 10), 'in:father&mother,fatherless,motherless,orphan'],
            'child_status' => [$this->isRequired($setting_forms, 11), 'in:biological_child,step_child,adopted_child'],
            'phone' => ['bail', $this->isRequired($setting_forms, 12), 'numeric', 'min:1', 'digits_between:7,14'],
            'province_id' => [$this->isRequired($setting_forms, 13), 'numeric', 'min:1'],
            'regency_id' => [$this->isRequired($setting_forms, 13), 'numeric', 'min:1'],
            'district_id' => [$this->isRequired($setting_forms, 13), 'numeric', 'min:1'],
            'village' => [$this->isRequired($setting_forms, 13), 'string'],
            'sub_village' => [$this->isRequired($setting_forms, 13), 'string'],
            'rt' => [$this->isRequired($setting_forms, 13), 'string'],
            'rw' => [$this->isRequired($setting_forms, 13), 'string'],
            'street' => [$this->isRequired($setting_forms, 13), 'string'],
            'nisn' => [$this->isRequired($setting_forms, 14), 'string'],
            'nik' => [$this->isRequired($setting_forms, 15), 'string'],
            'ksp' => [$this->isRequired($setting_forms, 16), 'string'],
            'kip' => [$this->isRequired($setting_forms, 17), 'string'],
            'certificate_number' => [$this->isRequired($setting_forms, 18), 'string'],
            'school_name' => [$this->isRequired($setting_forms, 19), 'string'],
            'school_phone' => ['bail', $this->isRequired($setting_forms, 20), 'numeric', 'min:1', 'digits_between:7,14'],
            'school_province_id' => [$this->isRequired($setting_forms, 21), 'numeric', 'min:1'],
            'school_regency_id' => [$this->isRequired($setting_forms, 21), 'numeric', 'min:1'],
            'school_district_id' => [$this->isRequired($setting_forms, 21), 'numeric', 'min:1'],
            'school_address_detail' => [$this->isRequired($setting_forms, 21), 'string'],
            'school_postal_code' => [$this->isRequired($setting_forms, 21), 'numeric', 'min:1'],
        ];
    }

    /**
     * Custom attributes
     *
     * @return array
     */
    public function attributes()
    {
        $setting_forms = SettingForm::all();

        return [
            'academic_year_id' => 'tahun akademik',
            'level_id' => 'jenjang',
            'registration_path' => 'jalur pendaftaran',
            'fullname' => $this->getFormLabel($setting_forms, 1),
            'shortname' => $this->getFormLabel($setting_forms, 2),
            'religion' => $this->getFormLabel($setting_forms, 3),
            'gender' => $this->getFormLabel($setting_forms, 4),
            'place_of_birth' => $this->getFormLabel($setting_forms, 5),
            'date_of_birth' => $this->getFormLabel($setting_forms, 6),
            'nationality' => $this->getFormLabel($setting_forms, 7),
            'live_with' => $this->getFormLabel($setting_forms, 8),
            'sibling_order' => $this->getFormLabel($setting_forms, 9),
            'number_of_sibling' => $this->getFormLabel($setting_forms, 9),
            'parent_status' => $this->getFormLabel($setting_forms, 10),
            'child_status' => $this->getFormLabel($setting_forms, 11),
            'phone' => $this->getFormLabel($setting_forms, 12),
            'province_id' => 'provinsi',
            'regency_id' => 'kabupaten',
            'district_id' => 'kecamatan',
            'village' => 'kelurahan',
            'sub_village' => 'dusun',
            'street' => 'jalan',
            'nisn' => $this->getFormLabel($setting_forms, 14),
            'nik' => $this->getFormLabel($setting_forms, 15),
            'ksp' => $this->getFormLabel($setting_forms, 16),
            'kip' => $this->getFormLabel($setting_forms, 17),
            'certificate_number' => $this->getFormLabel($setting_forms, 18),
            'school_name' => $this->getFormLabel($setting_forms, 19),
            'school_phone' => $this->getFormLabel($setting_forms, 20),
            'school_province_id' => 'provinsi',
            'school_regency_id' => 'kabupaten',
            'school_district_id' => 'kecamatan',
            'school_address_detail' => 'detail alamat',
            'school_postal_code' => 'kode pos',
        ];
    }

    /**
     * Custom messages
     *
     * @return array
     */
    public function messages()
    {
        $attributes = [
            'academic_year_id.required',
            'level.required',
            'registration_path.required',
            'religion.required',
            'province_id.required',
            'regency_id.required',
            'district_id.required',
            'school_province_id.required',
            'school_regency_id.required',
            'school_district_id.required',
            'parent_status.required'
        ];

        $choose_messages = [];

        foreach ($attributes as $key => $attribute) {
            $choose_messages[$attribute] = 'Kolom :attribute wajib untuk dipilih.';
        }

        $messages = array_merge($choose_messages, [
            'sibling_order.required' => 'Kolom anak ke dan dari wajib untuk diisi.',
            'number_of_sibling.required' => 'Kolom anak ke dan dari wajib untuk diisi.',
        ]);

        return $messages;
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'view' => $this->viewResponse($validator)
        ], 422));
    }

    /**
     * Mengembalikan view dengan validation error yang sudah di render
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     *
     * @return \Illuminate\Contracts\View\View
     */
    protected function viewResponse(Validator $validator)
    {
        return (new PersonalController())->personal()->withErrors($validator)->render();
    }
}
