<?php

namespace App\Http\Requests\Invalid;

use App\Http\Requests\Register\AttachmentRequest as RegisterAttachmentRequest;

class AttachmentRequest extends RegisterAttachmentRequest
{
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
        return [
            'attach_certificate' => ['bail', 'nullable', 'image', 'max:2048'],
            'attach_photo' => ['bail', 'nullable', 'image', 'max:2048'],
            'attach_family_card' => ['bail', 'nullable', 'image', 'max:2048'],
            'attach_ksp' => ['bail', 'nullable', 'image', 'max:2048'],
            'attach_kip' => ['bail', 'nullable', 'image', 'max:2048'],
            'attach_report_card' => ['bail', 'nullable', 'image', 'max:2048'],
            'attach_birth_certificate' => ['bail', 'nullable', 'image', 'max:2048'],
        ];
    }
}
