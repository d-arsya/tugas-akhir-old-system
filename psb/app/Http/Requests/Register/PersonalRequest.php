<?php

namespace App\Http\Requests\Register;

use App\Models\Member;
use App\Models\SettingForm;
use App\Http\Traits\Requests\IsRequired;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use App\Http\Traits\Requests\GroupPassValidation;
use App\Http\Controllers\Register\PersonalController;
use Illuminate\Http\Exceptions\HttpResponseException;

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
        session(['personal-data' => new Member($this->all())]);
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $settings = SettingForm::all();

        return [
            'fullname' => [$this->isRequired($settings, 1), 'string'],
            'shortname' => [$this->isRequired($settings, 2), 'string'],
            'religion' => [$this->isRequired($settings, 3), 'in:islam,kristen,katolik,hindu,buddha,konghucu'],
            'gender' => [$this->isRequired($settings, 4), 'in:male,female'],
            'place_of_birth' => [$this->isRequired($settings, 5), 'string'],
            'date_of_birth' => [$this->isRequired($settings, 6), 'string'],
            'nationality' => [$this->isRequired($settings, 7), 'string'],
            'live_with' => [$this->isRequired($settings, 8), 'in:parent,guardian'],
            'sibling_order' => [$this->isRequired($settings, 9), 'string'],
            'number_of_sibling' => [$this->isRequired($settings, 9), 'string'],
            'parent_status' => [$this->isRequired($settings, 10), 'in:father&mother,fatherless,motherless,orphan'],
            'child_status' => [$this->isRequired($settings, 11), 'in:biological_child,step_child,adopted_child'],
            'phone' => ['bail', $this->isRequired($settings, 12), 'numeric', 'min:1', 'digits_between:7,14'],
            'province_id' => [$this->isRequired($settings, 13), 'numeric', 'min:1'],
            'regency_id' => [$this->isRequired($settings, 13), 'numeric', 'min:1'],
            'district_id' => [$this->isRequired($settings, 13), 'numeric', 'min:1'],
            'village' => [$this->isRequired($settings, 13), 'string'],
            'sub_village' => [$this->isRequired($settings, 13), 'string'],
            'rt' => [$this->isRequired($settings, 13), 'string'],
            'rw' => [$this->isRequired($settings, 13), 'string'],
            'street' => [$this->isRequired($settings, 13), 'string'],
            'nisn' => [$this->isRequired($settings, 14), 'string'],
            'nik' => [$this->isRequired($settings, 15), 'string'],
            'ksp' => [$this->isRequired($settings, 16), 'string'],
            'kip' => [$this->isRequired($settings, 17), 'string'],
            'certificate_number' => [$this->isRequired($settings, 18), 'string'],
            'school_name' => [$this->isRequired($settings, 19), 'string'],
            'school_phone' => ['bail', $this->isRequired($settings, 20), 'numeric', 'min:1', 'digits_between:7,14'],
            'school_province_id' => [$this->isRequired($settings, 21), 'numeric', 'min:1'],
            'school_regency_id' => [$this->isRequired($settings, 21), 'numeric', 'min:1'],
            'school_district_id' => [$this->isRequired($settings, 21), 'numeric', 'min:1'],
            'school_address_detail' => [$this->isRequired($settings, 21), 'string'],
            'school_postal_code' => [$this->isRequired($settings, 21), 'numeric', 'min:1'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        $settings = SettingForm::all();

        return [
            'fullname' => $this->getFormLabel($settings, 1),
            'shortname' => $this->getFormLabel($settings, 2),
            'religion' => $this->getFormLabel($settings, 3),
            'gender' => $this->getFormLabel($settings, 4),
            'place_of_birth' => $this->getFormLabel($settings, 5),
            'date_of_birth' => $this->getFormLabel($settings, 6),
            'nationality' => $this->getFormLabel($settings, 7),
            'live_with' => $this->getFormLabel($settings, 8),
            'sibling_order' => $this->getFormLabel($settings, 9),
            'number_of_sibling' => $this->getFormLabel($settings, 9),
            'parent_status' => $this->getFormLabel($settings, 10),
            'child_status' => $this->getFormLabel($settings, 11),
            'phone' => $this->getFormLabel($settings, 12),
            'province_id' => 'provinsi',
            'regency_id' => 'kabupaten',
            'district_id' => 'kecamatan',
            'village' => 'kelurahan',
            'sub_village' => 'dusun',
            'street' => 'jalan',
            'nisn' => $this->getFormLabel($settings, 14),
            'nik' => $this->getFormLabel($settings, 15),
            'ksp' => $this->getFormLabel($settings, 16),
            'kip' => $this->getFormLabel($settings, 17),
            'certificate_number' => $this->getFormLabel($settings, 18),
            'school_name' => $this->getFormLabel($settings, 19),
            'school_phone' => $this->getFormLabel($settings, 20),
            'school_province_id' => 'provinsi',
            'school_regency_id' => 'kabupaten',
            'school_district_id' => 'kecamatan',
            'school_address_detail' => 'detail alamat',
            'school_postal_code' => 'kode pos',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        $attributes = [
            'religion.required',
            'gender.required',
            'nationality.required',
            'live_with.required',
            'parent_status.required',
            'child_status.required',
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
     * @return \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory
     */
    protected function viewResponse(Validator $validator)
    {
        return (new PersonalController())->showPersonalForm()->withErrors($validator)->render();
    }
}
