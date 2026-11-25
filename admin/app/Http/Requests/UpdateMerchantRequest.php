<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMerchantRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'gender' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:merchants,email,' . $this->merchant->id,
            'merchant_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'is_blocked' => 'required|boolean',
        ];
    }

    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama lengkap',
            'gender' => 'jenis kelamin',
            'email' => 'email',
            'merchant_name' => 'nama merchant',
            'address' => 'alamat',
            'phone' => 'nomor telepon',
            'is_blocked' => 'status akun',
        ];
    }
}
