<?php

namespace App\Http\Requests\Student;

use App\Models\Student;
use Illuminate\Contracts\Validation\Validator;
use App\Http\Controllers\Student\IdentityController;
use App\Http\Requests\Register\IdentityRequest as RegisterIdentityRequest;

class IdentityRequest extends RegisterIdentityRequest
{
    /**
     * Determine if the user is authorized to make this request
     *
     * @return bool
     */
    public function authorize()
    {
        session(['student-identity-data' => new Student($this->all())]);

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
        return (new IdentityController())->identity()->withErrors($validator)->render();
    }
}
