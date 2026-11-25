<?php

namespace App\Http\Requests\Invalid;

use App\Http\Traits\Requests\SessionHandling;
use Illuminate\Contracts\Validation\Validator;
use App\Http\Controllers\Invalid\IdentityController;
use App\Http\Requests\Register\IdentityRequest as RegisterIdentityRequest;

class IdentityRequest extends RegisterIdentityRequest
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
        $healtyDataError = $this->groupPass($validator, 'weight|height|blood_type|visual_condition|hearing_condition|immunization_given|disease_name|disease_status');
        $religiousDataError = $this->groupPass($validator, 'reading|quran_memorizing');

        return (new IdentityController())
            ->showIdentityForm()
            ->withErrors($validator)
            ->with([
                'healtyDataError' => $healtyDataError,
                'religiousDataError' => $religiousDataError
            ])
            ->render();
    }
}
