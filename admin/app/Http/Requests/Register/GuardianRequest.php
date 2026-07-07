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
        session(['guardian-data' => new Registrant($this->all())]);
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
            'guardian_fullname' => ['bail', $this->isRequired($setting_forms, 54), 'string'],
            'guardian_religion' => ['bail', $this->isRequired($setting_forms, 55), 'in:islam,kristen,katolik,hindu,buddha,konghucu'],
            'guardian_nationality' => ['bail', $this->isRequired($setting_forms, 56), 'string'],
            'guardian_last_education' => ['bail', $this->isRequired($setting_forms, 57), 'in:tidak sekolah,sd,smp,sma,diploma,s1,s2,s3'],
            'guardian_phone' => ['bail', $this->isRequired($setting_forms, 58), 'numeric', 'min:1', 'digits_between:7,14'],
            'guardian_whatsapp' => ['bail', $this->isRequired($setting_forms, 59), 'numeric', 'min:1', 'digits_between:7,14'],
            'guardian_job' => ['bail', $this->isRequired($setting_forms, 60), 'string'],

            'guardian_province_id' => ['bail', $this->isRequired($setting_forms, 62), 'numeric', 'min:1'],
            'guardian_regency_id' => ['bail', $this->isRequired($setting_forms, 62), 'numeric', 'min:1'],
            'guardian_district_id' => ['bail', $this->isRequired($setting_forms, 62), 'numeric', 'min:1'],
            'guardian_village' => ['bail', $this->isRequired($setting_forms, 62), 'string'],
            'guardian_sub_village' => ['bail', $this->isRequired($setting_forms, 62), 'string'],
            'guardian_rt' => ['bail', $this->isRequired($setting_forms, 62), 'string'],
            'guardian_rw' => ['bail', $this->isRequired($setting_forms, 62), 'string'],
            'guardian_street' => ['bail', $this->isRequired($setting_forms, 62), 'string']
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
            'guardian_fullname' => $this->getFormLabel($setting_forms, 54),
            'guardian_religion' => $this->getFormLabel($setting_forms, 55),
            'guardian_nationality' => $this->getFormLabel($setting_forms, 56),
            'guardian_last_education' => $this->getFormLabel($setting_forms, 57),
            'guardian_phone' => $this->getFormLabel($setting_forms, 58),
            'guardian_whatsapp' => $this->getFormLabel($setting_forms, 59),
            'guardian_job' => $this->getFormLabel($setting_forms, 60),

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
     * Custom messages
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
     * @return \Illuminate\Contracts\View\View
     */
    protected function viewResponse(Validator $validator)
    {
        $guardian = session('guardian-data');

        return view('registrant.create.data.guardian', [
            'settings' => DB::table('setting_forms')->get(),
            'provinces' => DB::table('provinces')->get(),
            'regencies' => DB::table('regencies')->where('province_id', $guardian->guardian_province_id)->get(),
            'districts' => DB::table('districts')->where('regency_id', $guardian->guardian_regency_id)->get(),
            'guardian' => $guardian,
        ])
            ->withErrors($validator)
            ->render();
    }
}
