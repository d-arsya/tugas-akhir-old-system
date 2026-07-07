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

class IdentityRequest extends FormRequest
{
    use IsRequired, GroupPassValidation;

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        session(['identity-data' => new Registrant($this->all())]);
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
            'weight' => ['bail', $this->isRequired($setting_forms, 23), 'numeric', 'min:1'],
            'height' => ['bail', $this->isRequired($setting_forms, 23), 'numeric', 'min:1'],
            'blood_type' => ['bail', $this->isRequired($setting_forms, 24), 'string', 'in:a,b,ab,o'],
            'visual_condition' => ['bail', $this->isRequired($setting_forms, 25), 'string', 'in:normal,abnormal'],
            'hearing_condition' => ['bail', $this->isRequired($setting_forms, 26), 'string', 'in:normal,abnormal'],
            'immunization_given' => ['bail', $this->isRequired($setting_forms, 27), 'string', 'in:complete,incomplete,not_at_all'],
            'disease_name.*' => ['bail', $this->isRequired($setting_forms, 28), 'string'],
            'disease_status.*' => ['bail', $this->isRequired($setting_forms, 28), 'string', 'in:sembuh,masa perawatan,belum sembuh'],

            'learning_achievment' => ['bail', $this->isRequired($setting_forms, 30, true), 'string'],

            'reading' => ['bail', $this->isRequired($setting_forms, 32), 'string', 'in:jilid,quran'],
            'jilid_chapter' => ['required_if:reading,jilid'],
            'quran_memorizing' => ['bail', $this->isRequired($setting_forms, 33, true), 'string'],

            'gift' => ['bail', $this->isRequired($setting_forms, 35, true), 'string']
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
            'weight' => $this->getFormLabel($setting_forms, 23),
            'height' => $this->getFormLabel($setting_forms, 24),
            'blood_type' => $this->getFormLabel($setting_forms, 24),
            'visual_condition' => $this->getFormLabel($setting_forms, 25),
            'hearing_condition' => $this->getFormLabel($setting_forms, 26),
            'immunization_given' => $this->getFormLabel($setting_forms, 27),
            'disease_name.*' => 'nama penyakit',
            'disease_status.*' => 'status penyakit',
            'learning_achievment' => $this->getFormLabel($setting_forms, 29),
            'reading' => $this->getFormLabel($setting_forms, 32),
            'jilid_chapter' => 'sudah jilid ke berapa?',
            'quran_memorizing' => $this->getFormLabel($setting_forms, 33),
            'gift' => $this->getFormLabel($setting_forms, 34)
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
            'immunization_given.required',
            'blood_type.required',
            'disease_name.*.required',
            'disease_status.*.required'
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
        return view('registrant.create.data.identity', [
            'settings' => DB::table('setting_forms')->get(),
            'identity' => session('identity-data'),
        ])
            ->withErrors($validator)
            ->render();
    }
}
