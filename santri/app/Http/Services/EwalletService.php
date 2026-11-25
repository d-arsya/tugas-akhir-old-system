<?php

namespace App\Http\Services;

use App\Models\EwalletTransaction;
use App\Models\Student;

class EwalletService
{
    public static function detailTransactionButton($status, $editUrl, $confirmUrl)
    {
        $editSvgIcon = asset('assets/svg/icons/data_detail.svg');
        $confirmSvgIcon = asset('assets/svg/icons/Icon-Confirmation.svg');
        $is_disabled = $status != "waiting" ? "tbr_disabled" : "";

        return '
            <div class="d-flex">
                <a href="' . $editUrl . '" class="mr-2">
                    <img src="' . $editSvgIcon . '" alt="Detail">
                </a>
                <a href="' . $confirmUrl . '" class="' . $is_disabled . ' mr-2" data-toggle="tooltip" data-placement="left" title="Konfirmasi sekarang">
                    <img src="' . $confirmSvgIcon . '" alt="Confirm">
                </a>
            </div>
        ';
    }

    /** Generate transaction code */
    public static function generateTransactionCode($type, $student, int $increment = 1)
    {
        $code = now()->format('Ymd') . str_pad($increment, 4, '0', STR_PAD_LEFT);

        foreach (EwalletTransaction::get() as $ewalletTransaction) {
            if (substr($ewalletTransaction->code, 2, 12) == $code) {
                return self::generateTransactionCode($type, $student, $increment + 1);
            }
        }

        $prefix = null;

        if ($type == 'income') {
            $prefix = '01';
        } else if ($type == 'expense') {
            $prefix = '02';
        } else if ($type == 'purchase') {
            $prefix = '03';
        } else {
            $prefix = '00';
        }

        return $prefix . $code;
    }
}
