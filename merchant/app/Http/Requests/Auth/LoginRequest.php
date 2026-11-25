<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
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
            'unique_number' => 'required|string|exists:merchants,unique_number',
            'password' => 'required|string',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'unique_number.required' => 'Nomor unik tidak boleh kosong.',
            'unique_number.string' => 'Nomor unik harus berupa string.',
            'unique_number.exists' => 'Nomor unik tidak ditemukan.',
            'password.required' => 'Password tidak boleh kosong.',
            'password.string' => 'Password harus berupa string.',
        ];
    }
}
