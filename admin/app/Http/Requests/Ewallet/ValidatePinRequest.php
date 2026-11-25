<?php

namespace App\Http\Requests\Ewallet;

use Illuminate\Foundation\Http\FormRequest;

class ValidatePinRequest extends FormRequest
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
            'pin'   => 'required|numeric|digits:6'
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     * 
     * @return array
     */
    public function messages()
    {
        return [
            'pin.required'  => 'Kolom pin tidak boleh kosong.',
            'pin.numeric'   => 'Kolom pin harus berupa angka.',
            'pin.digits'    => 'Kolom pin harus 6 digit.'
        ];
    }
}
