<?php

namespace App\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;

class Announcement extends FormRequest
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
            'success_desc' => 'required|string',
            'failed_desc' => 'required|string',
            'failed_indent_test_desc' => 'required|string',
            'date_start' => 'required|string',
            'date_end' => 'required|string',
            'information' => 'required|string',
            'additional_information' => 'nullable'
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
            'success_desc' => 'teks diterima',
            'failed_desc' => 'teks tidak diterima',
            'failed_indent_test_desc' => 'tes indent tidak diterima',
            'date_start' => 'tanggal daftar ulang',
            'date_end' => 'tanggal daftar ulang',
            'information' => 'berkas untuk daftar ulang',
            'additional_information' => 'pengumuman lainnya'
        ];
    }
}
