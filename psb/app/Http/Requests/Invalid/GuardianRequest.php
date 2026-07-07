<?php

namespace App\Http\Requests\Invalid;

use App\Http\Traits\Requests\SessionHandling;
use Illuminate\Contracts\Validation\Validator;
use App\Http\Controllers\Invalid\GuardianController;
use App\Http\Requests\Register\GuardianRequest as RegisterGuardianRequest;

class GuardianRequest extends RegisterGuardianRequest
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
        $guardianDataError = $this->groupPass($validator, 'guardian_fullname|guardian_religion|guardian_nationality|guardian_last_education|guardian_phone|guardian_whatsapp|guardian_job');
        $guardianAddressError = $this->groupPass($validator, '');

        $guardian = session('invalid-registrant');

        return (new GuardianController())
            ->showGuardianForm()
            ->withErrors($validator)
            ->with([
                'guardianDataError' => $guardianDataError,
                'guardianAddressError' => $guardianAddressError
            ])
            ->render();
    }
}
