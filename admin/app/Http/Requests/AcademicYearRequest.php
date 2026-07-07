<?php

namespace App\Http\Requests;

use App\Rules\AcademicYearExistRule;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class AcademicYearRequest extends FormRequest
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
            'start_year' => ['sometimes', 'required', 'string', 'min:1', 'max:4', new AcademicYearExistRule()],
            'active_kbm' => 'required|date',
            'note' => 'nullable|string',
            'serial_number' => 'required|string',
            'type' => 'sometimes|required|in:reguler,indent',
            'status' => 'required|in:1,0',
            'is_current' => 'in:1,0',
            'quota.*' => 'required|string',
            'cost_date_start' => ['required', 'date_format:d/m/Y'],
            'cost_date_end'   => ['required', 'date_format:d/m/Y']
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
            'start_year' => 'tahun ajaran',
            'active_kbm' => 'tanggal mulai aktif KBM',
            'note' => 'catatan',
            'serial_number' => 'nomor urut',
            'status' => 'status PSB',
            'is_current' => 'status Akademik',
            'cost_date_start' => 'tanggal mulai',
            'cost_date_end'   => 'tanggal selesai'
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
            'quota.*.required' => 'Kuota jenjang yang tersedia wajib untuk diisi.',
            'start_year.min' => 'Kolom :attribute harus terdiri minimal :min angka.',
            'start_year.max' => 'Kolom :attribute harus terdiri maksimal :max angka.'
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function failedValidation(Validator $validator)
    {
        $prev_value = "";
        $filtered = [];
        foreach ($validator->errors()->toArray() as $key => $error) {
            if ($prev_value != $error[0]) {
                $prev_value = $error[0];
                $filtered[$key] = $error;
            }
        }

        throw new HttpResponseException(response()->json([
            'errors' => $filtered
        ], 422));
    }
}
