<?php

namespace App\Http\Requests\Student;

use App\Models\Grade;
use App\Models\SubGrade;
use Illuminate\Foundation\Http\FormRequest;

class SelectGradeRequest extends FormRequest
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
            'grade' => 'required|in:' . implode(',', Grade::pluck('label')->toArray()),
            'sub_grade' => 'required|in:' . implode(',', SubGrade::pluck('label')->toArray()) . ',undefined'
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'grade' => 'kelas',
            'sub_grade' => 'subkelas'
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'grade.required' => 'Kolom :attribute wajib untuk dipilih.',
            'sub_grade.required' => 'Kolom :attribute wajib untuk dipilih.'
        ];
    }
}
