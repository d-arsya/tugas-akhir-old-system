<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
        $defaultvalidation = [
            'name'       => 'bail|required|string|max:255',
            'gender'     => 'bail|required',
            'role'       => 'bail|required|string',
            'is_blocked' => 'bail|required|boolean'
        ];

        if($this->getMethod() === "POST") {
            $defaultvalidation += [
                'email' => 'bail|required|email|unique:users,email',
            ];
        }

        return $defaultvalidation;
    }

    /**
     * Custom attributes
     *
     * @return void
     */
    public function attributes()
    {
        return [
            'name'  => 'nama lengkap',
            'email' => 'alamat email',
            'role'  => 'role'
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
            'gender.required'     => 'Kolom jenis kelamin wajib dipilih.',
            'is_blocked.required' => 'Kolom status akun wajib dipilih.',
            'role.required'       => 'Kolom :attribute wajib dipilih.'
        ];
    }
}
