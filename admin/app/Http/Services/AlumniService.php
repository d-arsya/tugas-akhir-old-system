<?php

namespace App\Http\Services;

class AlumniService {
    /**
     * Membuat tombol action
     *
     * @param  string $graduation_year
     * @param  string $editUrl
     * @param  string $deleteUrl
     *
     * @return string
     */
    public static function getAction($graduation_year, string $editUrl, string $deleteUrl)
    {
        $detailIcon = url('/assets/svg/icons/data_detail.svg');
        $destroyIcon = url('/assets/svg/icons/data_destroy.svg');

        $actions = "<div class=\"actions\">
                <a
                    href=\"{$editUrl}\"
                    class=\"modal-with-zoom-anim ws-normal\">
                    <img src=\"" . $detailIcon . "\" alt=\"Detail\" >
                </a>
                <a
                    href=\"javascript:void(0)\"
                    class=\"modal-with-zoom-anim ws-normal\"
                    onClick=\"deleteData(event, " . $graduation_year . ", '" . $deleteUrl . "')\">
                    <img src=\"" . $destroyIcon . "\" alt=\"Destroy\" >
                </a>
            </div>";

        return $actions;
    }
}