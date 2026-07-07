<?php

namespace App\Http\Requests\Register;

use App\Models\Member;
use App\Models\SettingForm;
use App\Http\Traits\Requests\IsRequired;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use App\Http\Traits\Requests\GroupPassValidation;
use App\Http\Controllers\Register\GuardianController;
use Illuminate\Http\Exceptions\HttpResponseException;

class GuardianRequest extends FormRequest
{
    use IsRequired, GroupPassValidation;

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        session(['guardian-data' => new Member($this->all())]);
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
            'guardian_fullname' => ['bail', $this->isRequired($settings, 54), 'string'],
            'guardian_religion' => ['bail', $this->isRequired($settings, 55), 'in:islam,kristen,katolik,hindu,buddha,konghucu'],
            'guardian_nationality' => ['bail', $this->isRequired($settings, 56), 'string'],
            'guardian_last_education' => ['bail', $this->isRequired($settings, 57), 'in:tidak sekolah,sd,smp,sma,diploma,s1,s2,s3'],
            'guardian_phone' => ['bail', $this->isRequired($settings, 58), 'numeric', 'min:1', 'digits_between:7,14'],
            'guardian_whatsapp' => ['bail', $this->isRequired($settings, 59), 'numeric', 'min:1', 'digits_between:7,14'],
            'guardian_job' => ['bail', $this->isRequired($settings, 60), 'string'],

            'guardian_province_id' => ['bail', $this->isRequired($settings, 62), 'numeric', 'min:1'],
            'guardian_regency_id' => ['bail', $this->isRequired($settings, 62), 'numeric', 'min:1'],
            'guardian_district_id' => ['bail', $this->isRequired($settings, 62), 'numeric', 'min:1'],
            'guardian_village' => ['bail', $this->isRequired($settings, 62), 'string'],
            'guardian_sub_village' => ['bail', $this->isRequired($settings, 62), 'string'],
            'guardian_rt' => ['bail', $this->isRequired($settings, 62), 'string'],
            'guardian_rw' => ['bail', $this->isRequired($settings, 62), 'string'],
            'guardian_street' => ['bail', $this->isRequired($settings, 62), 'string']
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
            'guardian_fullname' => $this->getFormLabel($settings, 54),
            'guardian_religion' => $this->getFormLabel($settings, 55),
            'guardian_nationality' => $this->getFormLabel($settings, 56),
            'guardian_last_education' => $this->getFormLabel($settings, 57),
            'guardian_phone' => $this->getFormLabel($settings, 58),
            'guardian_whatsapp' => $this->getFormLabel($settings, 59),
            'guardian_job' => $this->getFormLabel($settings, 60),

            'guardian_province_id' => 'provinsi',
            'guardian_regency_id' => 'kabupaten',
            'guardian_district_id' => 'kecamatan',
            'guardian_village' => 'kelurahan',
            'guardian_sub_village' => 'dusun',
            'guardian_rt' => 'rt',
            'guardian_rw' => 'rw',
            'guardian_street' => 'jalan'
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'guardian_religion.required' => 'Kolom :attribute wajib untuk dipilih.',
            'guardian_last_education.required' => 'Kolom :attribute wajib untuk dipilih.',
            'guardian_province_id.required' => 'Kolom :attribute wajib untuk dipilih.',
            'guardian_regency_id.required' => 'Kolom :attribute wajib untuk dipilih.',
            'guardian_district_id.required' => 'Kolom :attribute wajib untuk dipilih.',
        ];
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
        $guardianDataError = $this->groupPass($validator, 'guardian_fullname|guardian_religion|guardian_nationality|guardian_last_education|guardian_phone|guardian_whatsapp|guardian_job');
        $guardianAddressError = $this->groupPass($validator, 'guardian_province_id|guardian_regency_id|guardian_district_id|guardian_village|guardian_sub_village|guardian_rt|guardian_rw|guardian_street');

        return (new GuardianController())
            ->showGuardianForm()
            ->withErrors($validator)
            ->with([
                'guardianDataError' => $guardianDataError,
                'guardianAddressError' => $guardianAddressError
            ])
            ->render();
    }
}
