<?php

namespace App\Http\Services;

use Carbon\Carbon;

class StudentInvoiceService
{
    public static function getStatus($status, $method)
    {
        if($status === 'unpaid' && $method === null) {
            return "<span class=\"d-none\">belum</span><span class='tbr_label tbr_label-danger'>Belum Dibayar</span>";
        } else if($status === 'paid' && $method === 'installment' || $method === 'cash') {
            return "<span class=\"d-none\">sudah</span><span class='tbr_label tbr_label-success'>Dibayar</span>";
        } else if($status === 'unpaid' && $method === 'installment' ) {
            return "<span class=\"d-none\">angsur</span><span class='tbr_label tbr_label-warning'>Diangsur</span>";
        }
    }

    public static function getCost($cost)
    {
        return "<span class=\"d-none\">$cost%</span>" . 'Rp. ' . number_format($cost, 0, ",", ".");
    }

    /**
     * @param  string $url
     * @return string
     */
    public static function getActionBill($url)
    {
        $detailIcon = url('/assets/svg/icons/data_detail.svg');
        $actions = "<div class=\"action\">
                <a
                   href=\"{$url}\"
                    class=\"modal-with-zoom-anim ws-normal\">
                    <img src=\"" . $detailIcon . "\" alt=\"Detail\" >
                </a>
            </div>";

        return $actions;
    }

    public static function getDateDatatable($bill)
    {
        return "<span class='d-none'>".Carbon::create($bill->due_date)->timestamp."</span>" . formatDate($bill->due_date, 'd M Y');
    }
}