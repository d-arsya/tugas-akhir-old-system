<?php

namespace App\Http\Requests\Student;

use App\Models\Student;
use Illuminate\Contracts\Validation\Validator;
use App\Http\Controllers\Student\FamilyController;
use App\Http\Requests\Register\FamilyRequest as RegisterFamilyRequest;

class FamilyRequest extends RegisterFamilyRequest
{
    /**
     * Determine if the user is authorized to make this request
     *
     * @return bool
     */
    public function authorize()
    {
        session(['student-family-data' => new Student($this->all())]);

        return true;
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
        return (new FamilyController())->family()->withErrors($validator)->render();
    }
}
