<?php

namespace App\Http\Requests\Student;

use App\Models\Student;
use Illuminate\Contracts\Validation\Validator;
use App\Http\Controllers\Student\GuardianController;
use App\Http\Requests\Register\GuardianRequest as RegisterGuardianRequest;

class GuardianRequest extends RegisterGuardianRequest
{
    /**
     * Determine if the user is authorized to make this request
     *
     * @return bool
     */
    public function authorize()
    {
        session(['student-guardian-data' => new Student($this->all())]);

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
        return (new GuardianController())->guardian()->withErrors($validator)->render();
    }
}
