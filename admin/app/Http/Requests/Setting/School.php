<?php

namespace App\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;

class School extends FormRequest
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
            'logo'          => 'file|max:500|mimes:jpeg,jpg,png,gif,svg',
            'favicon'       => 'file|max:250|mimes:jpeg,jpg,png,gif,svg,ico',
            'name'          => 'required|string',
            'slogan'        => 'nullable',
            'phone'         => 'bail|nullable|numeric|min:1|digits_between:7,14',
            'full_address'  => 'required|string',
            'province_id'   => 'required|string',
            'regency_id'    => 'required|string',
            'district_id'   => 'required|string'
        ];
    }

    /**
     * Custom attributes
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'phone' => 'telepon pondok'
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
            'name.required'         => 'Kolom nama pondok wajib untuk diisi.',
            'full_address.required' => 'Kolom alamat pondok wajib untuk diisi.',
            'province_id.required'  => 'Kolom provinsi wajib untuk dipilih.',
            'regency_id.required'   => 'Kolom kabupaten wajib untuk dipilih.',
            'district_id.required'  => 'Kolom kecamatan wajib untuk dipilih.'
        ];
    }
}
