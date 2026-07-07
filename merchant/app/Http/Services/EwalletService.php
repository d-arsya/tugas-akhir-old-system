<?php

namespace App\Http\Services;

use App\Models\EwalletTransaction;
use App\Models\Merchant;

class EwalletService
{
    public static function detailTransactionButton(string $status, int $id)
    {
        $editSvgIcon = asset('assets/svg/icons/data_detail.svg');
        $documentSvgIcon = asset('assets/svg/icons/Icon-Merchant-Document.svg');
        $addUserSvgIcon = asset('assets/svg/icons/Icon-Merchant-Add-User.svg');
        // $confirmSvgIcon = asset('assets/svg/icons/Icon-Confirmation.svg');
        // $is_disabled = $status != 'waiting' ? 'tbr_disabled' : '';

        $route = route('ewallet.transactionDetail', $id);
        $icon = $editSvgIcon;
        switch ($status) {
            case 'exist':
                $route = route('transactions.show', ['transaction' => $id]);
                $icon = $documentSvgIcon;
                break;
            case 'waiting':
                $route = route('transactions.scan_qr_code', $id);
                $icon = $addUserSvgIcon;
                break;
        }

        return '
            <div class="d-flex justify-content-center">
                <a href="' . $route . '" class="mr-2">
                    <img src="' . $icon . '" alt="Detail">
                </a>
            </div>
        ';
    }

    /** Generate transaction code */
    public static function generateTransactionCode(string $type, Merchant $merchant, int $increment = 1)
    {
        $code = now()->format('Ymd') . str_pad($increment, 4, '0', STR_PAD_LEFT);

        foreach (EwalletTransaction::whereYear('created_at', date('Y'))->get() as $ewalletTransaction) {
            if (substr($ewalletTransaction->code, 2, 12) == $code) {
                return self::generateTransactionCode($type, $merchant, $increment + 1);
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
    // public static function generateTransactionCode(Merchant $merchant, int $increment = 1)
    // {
    //     $code = '03'.now()->format('Ymd').str_pad($increment, 4, '0', STR_PAD_LEFT);
    //     $codeExist = EwalletTransaction::where('code', $code)->exists();

    //     if ($codeExist) {
    //         return self::generateTransactionCode($merchant, $increment + 1);
    //     }

    //     return $code;
    // }
}
