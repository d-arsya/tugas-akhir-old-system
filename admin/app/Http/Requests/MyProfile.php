<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class MyProfile extends FormRequest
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
            'name' => 'required|string',
            'gender' => 'bail|required',
            'password' => ['bail', 'nullable', 'required_with:password_confirmation', 'confirmed', 'min:8'],
            'weak_password' => 'sometimes|required'
        ];
    }

    /**
     * Custom attributes
     *
     * @return void
     */
    public function attributes()
    {
        return [
            'name' => 'nama lengkap',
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
            'password.required_with' => 'Kata sandi wajib diisi bila terdapat tulis ulang kata sandi.',
            'weak_password.required' => 'Konfirmasi menggunakan password lemah wajib untuk diisi.',
            'gender.required' => 'Kolom jenis kelamin wajib dipilih.'
        ];
    }
}
