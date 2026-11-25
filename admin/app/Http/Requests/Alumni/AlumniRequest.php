<?php

namespace App\Http\Requests\Alumni;

use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Http\FormRequest;
use App\Http\Requests\Student\UpdateRequest;

class AlumniRequest extends UpdateRequest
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
        return array_merge(
            collect(parent::rules())->except([
                'academic_year_id', 'level_id', 'email', 'is_blocked'
            ])->toArray(),
            [
                'alumni_talent' => 'nullable',
                'advanced_study' => 'nullable',
                'profession' => 'nullable',
                'marriage_status' => 'required|in:married,single',
                'alumni_phone' => 'bail|required|numeric|min:1|digits_between:7,14',
                'alumni_email' => 'bail|nullable|email|unique:alumnis,alumni_email,' . $this->route('alumni')->id,
                'alumni_province_id' => 'nullable',
                'alumni_regency_id' => 'nullable',
                'alumni_district_id' => 'nullable',
                'alumni_village' => 'nullable',
                'alumni_sub_village' => 'nullable',
                'alumni_rt' => 'nullable',
                'alumni_rw' => 'nullable',
                'alumni_street' => 'nullable',
            ]
        );
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return array_merge(parent::attributes(), [
            'alumni_talent' => 'minat bakat yang dimiliki',
            'advanced_study' => 'studi lanjutan atau jurusan',
            'profession' => 'profesi atau aktivitas kegiatan',
            'marriage_status' => 'status menikah',
            'alumni_phone' => 'nomor telepon',
            'alumni_email' => 'email',
            'alumni_province_id' => 'provinsi',
            'alumni_regency_id' => 'kabupaten',
            'alumni_district_id' => 'kecamatan',
            'alumni_village' => 'kelurahan',
            'alumni_sub_village' => 'dusun',
            'alumni_rt' => 'rt',
            'alumni_rw' => 'rw',
            'alumni_street' => 'jalan',
        ]);
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        $attributes = [
            'alumni_province_id.required',
            'alumni_regency_id.required',
            'alumni_district_id.required',
        ];

        $messages = [];

        foreach ($attributes as $key => $attribute) {
            $messages[$attribute] = 'Kolom :attribute wajib untuk dipilih.';
        }

        return array_merge(parent::messages(), $messages);
    }
}
