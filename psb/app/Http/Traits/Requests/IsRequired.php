<?php

namespace App\Http\Traits\Requests;

trait IsRequired {
    /**
     * Mengambil status form apakah required atau tidak
     *
     * @param mixed $settings
     * @param mixed $id
     *
     * @return string
     */
    public function isRequired($settings, $id)
    {
        if (!getInputVisibility($settings, $id)) {
            return "prohibited";
        }

        return getSettingForm($settings, $id)->registrant_required ? "required" : "nullable";
    }
}
