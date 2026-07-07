<?php

namespace App\Http\Services;

use App\Models\EwalletTransaction;
use PDO;

class EwalletService
{
    /** Generate transaction code */
    public static function generateTransactionCode($type, $student, int $increment = 1)
    {
        $code = now()->format('Ymd') . str_pad($increment, 4, '0', STR_PAD_LEFT);

        foreach (EwalletTransaction::whereYear('created_at', date('Y'))->get() as $ewalletTransaction) {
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
