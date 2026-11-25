<?php

namespace App\Http\Services;

class UserService
{
    /**
     * Mengambil status akun
     *
     * @param  mixed $order
     * @return string
     */
    public static function getAccountStatus($status): string
    {
        if ($status == 0) {
            return "<span class='tbr_label tbr_label-success'>Active</span>";
        }

        if ($status == 1) {
            return "<span class='tbr_label tbr_label-danger text-truncate'>Deactive</span>";
        }

        return "";
    }

    /**
     * Mengambil gender
     *
     * @param  mixed $order
     * @return string
     */
    public static function getGender($gender): string
    {
        if ($gender === "male") {
            return "Laki - Laki";
        } elseif ($gender === "female") {
            return "Perempuan";
        } else {
            return "";
        }

        return "";
    }
}