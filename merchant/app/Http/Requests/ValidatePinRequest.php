<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ValidatePinRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'pin' => 'required|min:6',
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'pin' => 'pin',
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'pin.required' => 'Kolom :attribute wajib untuk diisi.',
            'pin.min' => 'Kolom :attribute minimal berisi 6 karakter.',
        ];
    }
}
