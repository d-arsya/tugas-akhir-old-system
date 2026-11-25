<?php

namespace App\Http\Requests\Register;

use App\Models\SettingForm;
use App\Http\Traits\Requests\IsRequired;
use Illuminate\Foundation\Http\FormRequest;
use App\Http\Traits\Requests\GroupPassValidation;

class AttachmentRequest extends FormRequest
{
    use IsRequired, GroupPassValidation;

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
        $settings = SettingForm::all();

        return [
            'attach_certificate' => ['bail', $this->isRequired($settings, 63), 'image', 'max:2048'],
            'attach_photo' => ['bail', $this->isRequired($settings, 64), 'image', 'max:2048'],
            'attach_family_card' => ['bail', $this->isRequired($settings, 65), 'image', 'max:2048'],
            'attach_ksp' => ['bail', $this->isRequired($settings, 66), 'image', 'max:2048'],
            'attach_kip' => ['bail', $this->isRequired($settings, 67), 'image', 'max:2048'],
            'attach_report_card' => ['bail', $this->isRequired($settings, 68), 'image', 'max:2048'],
            'attach_birth_certificate' => ['bail', $this->isRequired($settings, 69), 'image', 'max:2048'],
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
            'attach_certificate' => $this->getFormLabel($settings, 63),
            'attach_photo' => $this->getFormLabel($settings, 64),
            'attach_family_card' => $this->getFormLabel($settings, 65),
            'attach_ksp' => $this->getFormLabel($settings, 66),
            'attach_kip' => $this->getFormLabel($settings, 67),
            'attach_report_card' => $this->getFormLabel($settings, 68),
            'attach_birth_certificate' => $this->getFormLabel($settings, 69),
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
            'required'             => 'Kolom :attribute wajib untuk upload file.',
        ];
    }
}
