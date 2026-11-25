<?php

namespace App\Http\Traits\Requests;

use App\Models\SettingForm;
use App\Rules\RequiredSummernote;

trait IsRequired {
    /**
     * Mengambil status form apakah required atau tidak
     *
     * @param  $setting_forms
     * @param  mixed $id
     * @param  $isSummernote = false
     *
     * @return string
     */
    public function isRequired($setting_forms, $id, $isSummernote = false)
    {
        if (!getInputStatus($setting_forms, $id)) {
            return "prohibited";
        }

        if ($isSummernote) {
            return getSettingForm($setting_forms, $id)->admin_required ? new RequiredSummernote() : "nullable";
        }

        return getSettingForm($setting_forms, $id)->admin_required ? "required" : "nullable";
    }
}