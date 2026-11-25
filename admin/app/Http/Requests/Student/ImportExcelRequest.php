<?php

namespace App\Http\Requests\Student;

class ImportExcelRequest extends SelectGradeRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return array_merge([
            'file' => 'required|file|max:4096'
        ], parent::rules());
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return array_merge([
            'file' => 'pilih file'
        ], parent::attributes());
    }
}
