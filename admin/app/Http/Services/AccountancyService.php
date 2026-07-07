<?php

namespace App\Http\Services;

use App\Models\Accountancy;

/**
 * Kelas helper untuk merapikan controller accountancy
 */
class AccountancyService {

    /**
     * Mendapatkan nama pengelompokan
     *
     * @param  mixed $akun
     * @return void
     */
    public static function getGroup($akun)
    {
        if($akun === 'income') {
            return "Pemasukan";
        } else if($akun === 'expense') {
            return "Pengeluaran";
        } else {
            return "";
        }
        return "";
    }

    /**
     * Mendapatkan tombol action
     *
     * @param  mixed $account
     * @param  mixed $editUrl
     * @param  mixed $deleteUrl
     * @param  mixed $detailIcon
     * @param  mixed $destroyIcon
     * @return void
     */
    public static function getAction($account, $editUrl, $deleteUrl, $detailIcon, $destroyIcon)
    {
        if ($account->childs->count()) {
            $deleteUrl = route('accountancy.showDelegateChild', $account->id);
        }
        return "<div class=\"actions\">
        <a
            href=\"edit-modal-accountancy\"
            class=\"modal-with-zoom-anim ws-normal\"
            onClick=\"editData(event, '#edit-modal-accountancy'," . "'" . $editUrl . "'" . "," . $account->id . ")\">
            <img src=\"" . $detailIcon . "\" alt=\"Detail\" >
        </a>
        <a
            href=\"{$deleteUrl}\"
            class=\"modal-with-zoom-anim ws-normal\">
            <img src=\"" . $destroyIcon . "\" alt=\"Destroy\" >
        </a>
    </div>";
    }

    /**
     * Mendapatkan nama akun
     *
     * @param  mixed $account
     * @param  mixed $childIcon
     * @return void
     */
    public static function getName($account, $childIcon)
    {
        if($account->level === 0) {
            return $account->name;
        } else if($account->level > 1) {
            $mar_left = 35 + (40 * ($account->level - 2));
            return "<img style=\"margin-left: {$mar_left}px;\" src='{$childIcon}' alt='Detail'> <span style=\"margin-left: 15px;\">$account->name</span>";
        } else {
            return "<img src='{$childIcon}' alt='Detail'> <span style=\"margin-left: 15px;\">$account->name</span>";
        }
    }

    /** Membuat checkbox untuk bulk action datatable */
    public static function checkboxBulkAction($index, $student_cost_term)
    {
        if (!$student_cost_term->id) {
            return "";
        }

        $checked = $student_cost_term->applied ? 'checked' : '';

        return
        "<div class=\"custom-control custom-checkbox\">
            <input
                type=\"checkbox\"
                id=\"data_{$index}\"
                name=\"checkbox-datatable\"
                class=\"custom-control-input tbr_data_check\"
                data-id=\"{$student_cost_term->id}\"
                data-row=\"{$index}\"
                onclick=\"checkCheckbox(event);\"
                $checked
            >
            <label class=\"custom-control-label\" for=\"data_{$index}\"></label>
        </div>";
    }
}