<?php

use Carbon\Carbon;
use App\Models\Regency;
use App\Models\District;
use App\Models\Province;

if (!function_exists('formatDate')) {
    /**
     * Custom format date
     *
     * @param string $date
     * @param string $format
     *
     * @return string
     */
    function formatDate($date, $format)
    {
        if (!$date) {
            return null;
        }

        return Carbon::parse($date)->translatedFormat($format);
    }
}

if (!function_exists('formatFromTo')) {
    /**
     * Format date to time stamp
     *
     * @param string $date
     * @param string $format_from
     * @param string $format_to
     *
     * @return string
     */
    function formatFromTo($date, $format_from, $format_to)
    {
        if (!$date) {
            return null;
        }

        try {
            $date = Carbon::createFromLocaleFormat($format_from, config('app.locale'), $date)->translatedFormat($format_to);

            return $date;
        } catch (\Throwable $th) {
            return "";
        }
    }
}

if (!function_exists('getSettingForm')) {
    /**
     * Mengambil setting form berdasarkan id
     *
     * @param  mixed $settings
     * @param  mixed $id
     *
     * @return mixed
     */
    function getSettingForm($settings, $id)
    {
        return $settings->where('id', $id)->first();
    }
}

if (!function_exists('getInputLabel')) {
    /**
     * Mengambil nama label input berdasarkan id
     *
     * @param  mixed $settings
     * @param  mixed $id
     *
     * @return mixed
     */
    function getInputLabel($settings, $id)
    {
        if (!$settings->where('id', $id)->first()) {
            return false;
        }

        return $settings->where('id', $id)->first()->custom_name ?? $settings->where('id', $id)->first()->default;
    }
}

if (!function_exists('getInputVisibility')) {
    /**
     * Mengambil status visibility input berdasarkan id
     *
     * @param  mixed $settings
     * @param  mixed $id
     *
     * @return mixed
     */
    function getInputVisibility($settings, $id)
    {
        if (!$settings->where('id', $id)->first()) {
            return false;
        }

        if ($settings->where('id', $id)->first()->status) {
            return $settings->where('id', $id)->first()->visibility;
        }

        return $settings->where('id', $id)->first()->status;
    }
}

if (!function_exists('getGroupAllInvisible')) {
    /**
     * Cek apakah semua input di hidden
     *
     * @param  mixed $settings
     * @param  string $group
     * @param  array $except [id form yang di kecualikan]
     *
     * @return bool
     */
    function getGroupAllInvisible($settings, string $group, array $except = [])
    {
        $group_ids = $settings->filter(function ($value, $key) use ($group, $except) {
            return $value->group == $group && !in_array($value->id, $except);
        })->pluck('id');


        foreach ($group_ids as $key => $id) {
            if (!$settings->where('id', $id)->first()) {
                return false;
            }

            if ($settings->where('id', $id)->first()->status && $settings->where('id', $id)->first()->visibility) {
                return false;
            }
        }

        return true;
    }
}

if (!function_exists('getSubGroupAllInvisible')) {
    /**
     * Cek apakah semua input di hidden
     *
     * @param  mixed $settings
     * @param  string $sub_group
     * @param  array $except [id form yang di kecualikan]
     *
     * @return bool
     */
    function getSubGroupAllInvisible($settings, string $sub_group, array $except = [])
    {
        $group_ids = $settings->filter(function ($value, $key) use ($sub_group, $except) {
            return $value->sub_group == $sub_group && !in_array($value->id, $except);
        })->pluck('id');

        foreach ($group_ids as $key => $id) {
            if (!$settings->where('id', $id)->first()) {
                return false;
            }

            if ($settings->where('id', $id)->first()->status && $settings->where('id', $id)->first()->visibility) {
                return false;
            }
        }

        return true;
    }
}

if (!function_exists('getProvinceName')) {
    /**
     * Mengambil nama provinsi
     *
     * @param  string $id
     *
     * @return string
     */
    function getProvinceName($id, $prefix = "Provinsi")
    {
        try {
            $province = Province::find($id);

            return $prefix . " " . $province->name;
        } catch (\Throwable $th) {
            return "";
        }
    }
}

if (!function_exists('getRegencyName')) {
    /**
     * Mengambil nama kabupaten
     *
     * @param  string $id
     *
     * @return string
     */
    function getRegencyName($id)
    {
        try {
            $regency = Regency::find($id);

            return $regency->name;
        } catch (\Throwable $th) {
            return "";
        }
    }
}

if (!function_exists('getDistrictName')) {
    /**
     * Mengambil nama kecamatan
     *
     * @param  string $id
     *
     * @return string
     */
    function getDistrictName($id, $prefix = "Kecamatan")
    {
        try {
            $district = District::find($id);

            return $prefix . " " . $district->name;
        } catch (\Throwable $th) {
            return "";
        }
    }
}

if (!function_exists('lineVisible')) {
    /**
     * Method lineVisible
     *
     * @param  mixed $settings
     * @param  int $min_id
     * @param  int $max_id
     *
     * @return boolean
     */
    function lineVisible($settings, int $min_id, int $max_id)
    {
        $data = [];
        for ($i=$min_id; $i <= $max_id; $i++) {
            $data[] = getInputVisibility($settings, $i);
        }

        if (in_array(1, $data)) {
            return true;
        }

        return false;
    }
}

if (!function_exists('formInfoText')) {
    /**
     * Menampilkan text required atau optional
     *
     * @param  mixed $settings
     * @param  string $id
     *
     * @return string
     */
    function formInfoText($settings, $id)
    {
        return getSettingForm($settings, $id)->registrant_required ? "required" : "optional";
    }
}
