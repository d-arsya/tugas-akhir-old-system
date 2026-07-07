<?php

namespace App\Http\Requests\Invalid;

use App\Http\Traits\Requests\SessionHandling;
use Illuminate\Contracts\Validation\Validator;
use App\Http\Controllers\Invalid\FamilyController;
use App\Http\Requests\Register\FamilyRequest as RegisterFamilyRequest;

class FamilyRequest extends RegisterFamilyRequest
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
        $familyDataError = $this->groupPass($validator, 'father_fullname|father_religion|father_nationality|father_last_education|father_phone|father_whatsapp|father_job|mother_fullname|mother_religion|mother_nationality|mother_last_education|mother_phone|mother_whatsapp|mother_job');
        $familyAddressError = $this->groupPass($validator, 'family_province_id|family_regency_id|family_district_id|family_village|family_sub_village|family_rt|family_rw|family_street');

        $family = session('invalid-registrant');

        return (new FamilyController())
            ->showFamilyForm()
            ->withErrors($validator)
            ->with([
                'familyDataError' => $familyDataError,
                'familyAddressError' => $familyAddressError
            ])
            ->render();
    }
}