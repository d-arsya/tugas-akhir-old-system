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
        $setting_forms = SettingForm::all();

        return [
            'attach_certificate' => ['bail', $this->isRequired($setting_forms, 63), 'image', 'max:2048'],
            'attach_photo' => ['bail', $this->isRequired($setting_forms, 64), 'image', 'max:2048'],
            'attach_family_card' => ['bail', $this->isRequired($setting_forms, 65), 'image', 'max:2048'],
            'attach_ksp' => ['bail', $this->isRequired($setting_forms, 66), 'image', 'max:2048'],
            'attach_kip' => ['bail', $this->isRequired($setting_forms, 67), 'image', 'max:2048'],
            'attach_report_card' => ['bail', $this->isRequired($setting_forms, 68), 'image', 'max:2048'],
            'attach_birth_certificate' => ['bail', $this->isRequired($setting_forms, 69), 'image', 'max:2048'],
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
            'attach_certificate' => $this->getFormLabel($setting_forms, 63),
            'attach_photo' => $this->getFormLabel($setting_forms, 64),
            'attach_family_card' => $this->getFormLabel($setting_forms, 65),
            'attach_ksp' => $this->getFormLabel($setting_forms, 66),
            'attach_kip' => $this->getFormLabel($setting_forms, 67),
            'attach_report_card' => $this->getFormLabel($setting_forms, 68),
            'attach_birth_certificate' => $this->getFormLabel($setting_forms, 69),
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
            'attach_certificate.required' => 'Kolom :attribute wajib untuk upload file.',
            'attach_photo.required' => 'Kolom :attribute wajib untuk upload file.',
            'attach_family_card.required' => 'Kolom :attribute wajib untuk upload file.',
            'attach_ksp.required' => 'Kolom :attribute wajib untuk upload file.',
            'attach_kip.required' => 'Kolom :attribute wajib untuk upload file.',
            'attach_report_card.required' => 'Kolom :attribute wajib untuk upload file.',
            'attach_birth_certificate.required' => 'Kolom :attribute wajib untuk upload file.',
        ];
    }
}
