<?php

namespace App\Http\Services;

use Illuminate\Support\Facades\Log;

class SettingFormService {
    /**
     * Dinamik alfabet untuk sub grup form pendaftaran
     *
     * @param  mixed $setting_forms
     * @param  mixed $group
     * @return array
     */
    public static function alpabhetIcon($setting_forms, $group)
    {
        $alphabet = ['A', 'B', 'C', 'D', 'E'];

        $datas = $setting_forms->where('group', $group)->groupBy('sub_group');

        $array = [];

        foreach ($datas as $index => $data) {
            if (getSubGroupAllInvisible($setting_forms, $index, [22, 29, 31, 34, 36, 51, 53, 61])) {
                $array[] = "";
            } else {
                $array[] = $alphabet[0];
                array_shift($alphabet);
            }
        }

        return $array;
    }

    /**
     * Dinamik alfabet untuk grup form pendaftaran
     *
     * @param  mixed $setting_forms
     * @return array
     */
    public static function printAlphabetIcon($setting_forms, $alumni = false)
    {
        $alumni = [];

        if ($alumni) {
            $alphabet = ['B', 'C', 'D', 'E', 'F', 'G', 'H'];
        } else {
            $alphabet = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
        }

        $datas = $setting_forms->groupBy('group');

        $array = [];

        foreach ($datas as $index => $data) {
            if (getGroupAllDisable($setting_forms, $index, [12, 13, 15, 16, 17, 22, 29, 31, 34, 36, 51, 53, 61])) {
                $array[] = "";
            } else {
                $array[] = $alphabet[0];
                array_shift($alphabet);
            }
        }

        return $array;
    }
}