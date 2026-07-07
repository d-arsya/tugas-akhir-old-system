<?php

namespace App\Http\Requests\Register;

use App\Models\Member;
use App\Models\SettingForm;
use App\Http\Traits\Requests\IsRequired;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use App\Http\Traits\Requests\GroupPassValidation;
use App\Http\Controllers\Register\IdentityController;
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
        session(['identity-data' => new Member($this->all())]);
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
            'weight' => ['bail', $this->isRequired($settings, 23), 'numeric', 'min:1'],
            'height' => ['bail', $this->isRequired($settings, 23), 'numeric', 'min:1'],
            'blood_type' => ['bail', $this->isRequired($settings, 24), 'string', 'in:a,b,ab,o'],
            'visual_condition' => ['bail', $this->isRequired($settings, 25), 'string', 'in:normal,abnormal'],
            'hearing_condition' => ['bail', $this->isRequired($settings, 26), 'string', 'in:normal,abnormal'],
            'immunization_given' => ['bail', $this->isRequired($settings, 27), 'string', 'in:complete,incomplete,not_at_all'],
            'disease_name.*' => ['bail', $this->isRequired($settings, 28), 'string'],
            'disease_status.*' => ['bail', $this->isRequired($settings, 28), 'string', 'in:sembuh,masa perawatan,belum sembuh'],

            'learning_achievment' => ['bail', $this->isRequired($settings, 30), 'string'],

            'reading' => ['bail', $this->isRequired($settings, 32), 'string', 'in:jilid,quran'],
            'jilid_chapter' => ['required_if:reading,jilid'],
            'quran_memorizing' => ['bail', $this->isRequired($settings, 33), 'string'],

            'gift' => ['bail', $this->isRequired($settings, 35), 'string']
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
            'weight' => $this->getFormLabel($settings, 23),
            'height' => $this->getFormLabel($settings, 24),
            'blood_type' => $this->getFormLabel($settings, 24),
            'visual_condition' => $this->getFormLabel($settings, 25),
            'hearing_condition' => $this->getFormLabel($settings, 26),
            'immunization_given' => $this->getFormLabel($settings, 27),
            'disease_name.*' => 'nama penyakit',
            'disease_status.*' => 'status penyakit',
            'learning_achievment' => $this->getFormLabel($settings, 29),
            'reading' => $this->getFormLabel($settings, 32),
            'jilid_chapter' => 'sudah jilid ke berapa?',
            'quran_memorizing' => $this->getFormLabel($settings, 33),
            'gift' => $this->getFormLabel($settings, 34)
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
            'immunization_given.required',
            'blood_type.required',
            'visual_condition.required',
            'hearing_condition.required',
            'reading.required',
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
     * @return \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory
     */
    protected function viewResponse(Validator $validator)
    {
        $healtyDataError = $this->groupPass($validator, 'weight|height|blood_type|visual_condition|hearing_condition|immunization_given|disease_name|disease_status');
        $religiousDataError = $this->groupPass($validator, 'reading|quran_memorizing');

        return (new IdentityController())
            ->showIdentityForm()
            ->withErrors($validator)
            ->with([
                'healtyDataError' => $healtyDataError,
                'religiousDataError' => $religiousDataError
            ])
            ->render();
    }
}
