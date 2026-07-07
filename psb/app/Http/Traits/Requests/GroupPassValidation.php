<?php

namespace App\Http\Traits\Requests;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Contracts\Validation\Validator;

trait GroupPassValidation
{
    /**
     * Mengecek apakah suatu group form ada eror atau tidak
     * Bertujuan untuk menampilkan alert pada view
     *
     * @param \Illuminate\Contracts\Validation\Validator  $validator
     * @param string $attribute [Pisahkan dengan tanda "|" seperti penulisan rule di validation]
     *
     * @return void
     */
    public function groupPass(Validator $validator, string $attribute)
    {
        foreach ($validator->errors()->toArray() as $key => $value) {
            if (preg_match('/^(' . $attribute . ').*$/', $key)) {
                return true;
            };
        }

        return false;
    }

    /**
     * Mengambil nama label form
     *
     * @param mixed $settings
     * @param mixed $id
     * @param boolean $lowercase
     *
     * @return string
     */
    public function getFormLabel($settings, $id, $lowercase = true)
    {
        if ($lowercase) {
            return Str::lower(getInputLabel($settings, $id));
        }

        return getInputLabel($settings, $id);
    }

    /**
     * Membedakan view register dan view invalid
     *
     * @param  \Illuminate\Http\Request $request
     * @param  string $invalid_view
     * @param  string $register_view
     *
     * @return void
     */
    public function dynamicView(Request $request, $invalid_view, $register_view)
    {
        if ($request->segment(1) == "invalid") {
            return $invalid_view;
        }

        return $register_view;
    }
}
