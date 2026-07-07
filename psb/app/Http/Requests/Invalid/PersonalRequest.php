<?php

namespace App\Http\Requests\Invalid;

use App\Http\Traits\Requests\SessionHandling;
use Illuminate\Contracts\Validation\Validator;
use App\Http\Controllers\Invalid\PersonalController;
use App\Http\Requests\Register\PersonalRequest as RegisterPersonalRequest;

class PersonalRequest extends RegisterPersonalRequest
{
    use SessionHandling;

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $this->updateSessionData();
        return true;
    }

    /**
     * Mengembalikan view dengan validation error yang sudah di render
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     *
     * @return \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory
     */
    protected function viewResponse(Validator $validator)
    {
        return (new PersonalController())->showPersonalForm()->withErrors($validator)->render();
    }
}
