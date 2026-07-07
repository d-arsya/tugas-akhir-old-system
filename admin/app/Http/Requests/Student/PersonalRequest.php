<?php

namespace App\Http\Requests\Student;

use App\Models\Student;
use Illuminate\Contracts\Validation\Validator;
use App\Http\Controllers\Student\PersonalController;
use App\Http\Requests\Register\PersonalRequest as RegisterPersonalRequest;

class PersonalRequest extends RegisterPersonalRequest
{
    /**
     * Determine if the user is authorized to make this request
     *
     * @return bool
     */
    public function authorize()
    {
        session(['student-personal-data' => new Student($this->all())]);

        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return array_merge(collect(parent::rules())->except(['registration_path'])->toArray(), [
            'nis' => 'bail|nullable|numeric|digits:7|unique:students,nis',
            'source' => 'required|string',
            'grade' => 'required|string',
            'sub_grade' => 'nullable|string'
        ]);
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes() {
        return array_merge(parent::attributes(), [
            'nis' => 'NISP',
            'source' => 'sumber',
            'grade' => 'kelas',
            'sub_grade' => 'subkelas',
        ]);
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages() {
        return array_merge(parent::messages(), [
            'nis.unique' => 'NISP sudah ada dalam basis data. Mohon gunakan yang lain.',
            'source.required' => 'Kolom :attribute wajib untuk dipilih.',
            'grade.required' => 'Kolom :attribute wajib untuk dipilih.',
        ]);
    }

    /**
     * Mengembalikan view dengan validation error yang sudah di render
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     *
     * @return \Illuminate\Contracts\View\View
     */
    protected function viewResponse(Validator $validator)
    {
        return (new PersonalController())->personal()->withErrors($validator)->render();
    }
}
