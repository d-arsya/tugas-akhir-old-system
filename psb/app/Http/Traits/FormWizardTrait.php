<?php

namespace App\Http\Traits;

trait FormWizardTrait
{
    /**
     * Mengambil alfabet dinamik untik icon
     *
     * @param  mixed $setting_forms
     * @param  mixed $group
     * @return array
     */
    public function alpabhetIcon($setting_forms, $group)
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
}
