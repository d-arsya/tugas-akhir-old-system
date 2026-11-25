<?php

namespace App\Http\Requests\Register;

use App\Models\Member;
use App\Models\SettingForm;
use App\Http\Traits\Requests\IsRequired;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use App\Http\Traits\Requests\GroupPassValidation;
use App\Http\Controllers\Register\FamilyController;
use Illuminate\Http\Exceptions\HttpResponseException;

class FamilyRequest extends FormRequest
{
    use IsRequired, GroupPassValidation;

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        session(['family-data' => new Member($this->all())]);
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
            'father_fullname' => ['bail', $this->isRequired($settings, 37), 'string'],
            'father_religion' => ['bail', $this->isRequired($settings, 38), 'in:islam,kristen,katolik,hindu,buddha,konghucu'],
            'father_nationality' => ['bail', $this->isRequired($settings, 39), 'string'],
            'father_last_education' => ['bail', $this->isRequired($settings, 40), 'in:tidak sekolah,sd,smp,sma,diploma,s1,s2,s3'],
            'father_phone' => ['bail', $this->isRequired($settings, 41), 'numeric', 'min:1', 'digits_between:7,14'],
            'father_whatsapp' => ['bail', $this->isRequired($settings, 42), 'numeric', 'min:1', 'digits_between:7,14'],
            'father_job' => ['bail', $this->isRequired($settings, 43), 'string'],
            'mother_fullname' => ['bail', $this->isRequired($settings, 44), 'string'],
            'mother_religion' => ['bail', $this->isRequired($settings, 45), 'in:islam,kristen,katolik,hindu,buddha,konghucu'],
            'mother_nationality' => ['bail', $this->isRequired($settings, 46), 'string'],
            'mother_last_education' => ['bail', $this->isRequired($settings, 47), 'in:tidak sekolah,sd,smp,sma,diploma,s1,s2,s3'],
            'mother_phone' => ['bail', $this->isRequired($settings, 48), 'numeric', 'min:1', 'digits_between:7,14'],
            'mother_whatsapp' => ['bail', $this->isRequired($settings, 49), 'numeric', 'min:1', 'digits_between:7,14'],
            'mother_job' => ['bail', $this->isRequired($settings, 50), 'string'],

            'family_province_id' => ['bail', $this->isRequired($settings, 52), 'numeric', 'min:1'],
            'family_regency_id' => ['bail', $this->isRequired($settings, 52), 'numeric', 'min:1'],
            'family_district_id' => ['bail', $this->isRequired($settings, 52), 'numeric', 'min:1'],
            'family_village' => ['bail', $this->isRequired($settings, 52), 'string'],
            'family_sub_village' => ['bail', $this->isRequired($settings, 52), 'string'],
            'family_rt' => ['bail', $this->isRequired($settings, 52), 'string'],
            'family_rw' => ['bail', $this->isRequired($settings, 52), 'string'],
            'family_street' => ['bail', $this->isRequired($settings, 52), 'string']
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
            'father_fullname' => $this->getFormLabel($settings, 37),
            'father_religion' => $this->getFormLabel($settings, 38),
            'father_nationality' => $this->getFormLabel($settings, 39),
            'father_last_education' => $this->getFormLabel($settings, 40),
            'father_phone' => $this->getFormLabel($settings, 41),
            'father_whatsapp' => $this->getFormLabel($settings, 42),
            'father_job' => $this->getFormLabel($settings, 43),
            'mother_fullname' => $this->getFormLabel($settings, 44),
            'mother_religion' => $this->getFormLabel($settings, 45),
            'mother_nationality' => $this->getFormLabel($settings, 46),
            'mother_last_education' => $this->getFormLabel($settings, 47),
            'mother_phone' => $this->getFormLabel($settings, 48),
            'mother_whatsapp' => $this->getFormLabel($settings, 49),
            'mother_job' => $this->getFormLabel($settings, 50),

            'family_province_id' => 'provinsi',
            'family_regency_id' => 'kabupaten',
            'family_district_id' => 'kecamatan',
            'family_village' => 'kelurahan',
            'family_sub_village' => 'dusun',
            'family_rt' => 'rt',
            'family_rw' => 'rw',
            'family_street' => 'jalan'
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
            'father_religion.required',
            'father_last_education.required',
            'mother_religion.required',
            'mother_last_education.required',
            'family_province_id.required',
            'family_regency_id.required',
            'family_district_id.required',
        ];

        $messages = [];

        foreach ($attributes as $key => $attribute) {
            $messages[$attribute] = 'Kolom :attribute wajib untuk dipilih.';
        }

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
        $familyDataError = $this->groupPass($validator, 'father_fullname|father_religion|father_nationality|father_last_education|father_phone|father_whatsapp|father_job|mother_fullname|mother_religion|mother_nationality|mother_last_education|mother_phone|mother_whatsapp|mother_job');
        $familyAddressError = $this->groupPass($validator, 'family_province_id|family_regency_id|family_district_id|family_village|family_sub_village|family_rt|family_rw|family_street');

        return (new FamilyController())
            ->showFamilyForm()
            ->withErrors($validator)
            ->with([
                'familyDataError' => $familyDataError,
                'familyAddressError' => $familyAddressError
            ])
            ->render();
    }
}