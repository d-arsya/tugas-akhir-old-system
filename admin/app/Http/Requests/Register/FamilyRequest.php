<?php

namespace App\Http\Requests\Register;

use App\Models\Registrant;
use App\Models\SettingForm;
use Illuminate\Support\Facades\DB;
use App\Http\Traits\Requests\IsRequired;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use App\Http\Traits\Requests\GroupPassValidation;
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
        session(['family-data' => new Registrant($this->all())]);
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
            'father_fullname' => ['bail', $this->isRequired($setting_forms, 37), 'string'],
            'father_religion' => ['bail', $this->isRequired($setting_forms, 38), 'in:islam,kristen,katolik,hindu,buddha,konghucu'],
            'father_nationality' => ['bail', $this->isRequired($setting_forms, 39), 'string'],
            'father_last_education' => ['bail', $this->isRequired($setting_forms, 40), 'in:tidak sekolah,sd,smp,sma,diploma,s1,s2,s3'],
            'father_phone' => ['bail', $this->isRequired($setting_forms, 41), 'numeric', 'min:1', 'digits_between:7,14'],
            'father_whatsapp' => ['bail', $this->isRequired($setting_forms, 42), 'numeric', 'min:1', 'digits_between:7,14'],
            'father_job' => ['bail', $this->isRequired($setting_forms, 43), 'string'],
            'mother_fullname' => ['bail', $this->isRequired($setting_forms, 44), 'string'],
            'mother_religion' => ['bail', $this->isRequired($setting_forms, 45), 'in:islam,kristen,katolik,hindu,buddha,konghucu'],
            'mother_nationality' => ['bail', $this->isRequired($setting_forms, 46), 'string'],
            'mother_last_education' => ['bail', $this->isRequired($setting_forms, 47), 'in:tidak sekolah,sd,smp,sma,diploma,s1,s2,s3'],
            'mother_phone' => ['bail', $this->isRequired($setting_forms, 48), 'numeric', 'min:1', 'digits_between:7,14'],
            'mother_whatsapp' => ['bail', $this->isRequired($setting_forms, 49), 'numeric', 'min:1', 'digits_between:7,14'],
            'mother_job' => ['bail', $this->isRequired($setting_forms, 50), 'string'],

            'family_province_id' => ['bail', $this->isRequired($setting_forms, 52), 'numeric', 'min:1'],
            'family_regency_id' => ['bail', $this->isRequired($setting_forms, 52), 'numeric', 'min:1'],
            'family_district_id' => ['bail', $this->isRequired($setting_forms, 52), 'numeric', 'min:1'],
            'family_village' => ['bail', $this->isRequired($setting_forms, 52), 'string'],
            'family_sub_village' => ['bail', $this->isRequired($setting_forms, 52), 'string'],
            'family_rt' => ['bail', $this->isRequired($setting_forms, 52), 'string'],
            'family_rw' => ['bail', $this->isRequired($setting_forms, 52), 'string'],
            'family_street' => ['bail', $this->isRequired($setting_forms, 52), 'string']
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
            'father_fullname' => $this->getFormLabel($setting_forms, 37),
            'father_religion' => $this->getFormLabel($setting_forms, 38),
            'father_nationality' => $this->getFormLabel($setting_forms, 39),
            'father_last_education' => $this->getFormLabel($setting_forms, 40),
            'father_phone' => $this->getFormLabel($setting_forms, 41),
            'father_whatsapp' => $this->getFormLabel($setting_forms, 42),
            'father_job' => $this->getFormLabel($setting_forms, 43),
            'mother_fullname' => $this->getFormLabel($setting_forms, 44),
            'mother_religion' => $this->getFormLabel($setting_forms, 45),
            'mother_nationality' => $this->getFormLabel($setting_forms, 46),
            'mother_last_education' => $this->getFormLabel($setting_forms, 47),
            'mother_phone' => $this->getFormLabel($setting_forms, 48),
            'mother_whatsapp' => $this->getFormLabel($setting_forms, 49),
            'mother_job' => $this->getFormLabel($setting_forms, 50),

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
     * Custom messages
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
     * @return \Illuminate\Contracts\View\View
     */
    protected function viewResponse(Validator $validator)
    {
        $family = session('family-data');

        return view('registrant.create.data.family', [
            'settings' => DB::table('setting_forms')->get(),
            'provinces' => DB::table('provinces')->get(),
            'regencies' => DB::table('regencies')->where('province_id', $family->family_province_id)->get(),
            'districts' => DB::table('districts')->where('regency_id', $family->family_regency_id)->get(),
            'family' => $family,
        ])
            ->withErrors($validator)
            ->render();
    }
}