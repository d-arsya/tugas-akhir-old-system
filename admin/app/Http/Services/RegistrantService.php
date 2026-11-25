<?php

namespace App\Http\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class RegistrantService {
    /**
     * Membuat tombol action
     *
     * @param  mixed $model
     * @param  string $editUrl
     * @param  string $deleteUrl
     * @param  string $datatable_name
     *
     * @return string
     */
    public static function getAction($model, string $editUrl, string $deleteUrl, string $datatable_name)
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
                    onClick=\"deleteData(event, " . $model->id . ", '" . $deleteUrl . "', '" . $datatable_name . "')\">
                    <img src=\"" . $destroyIcon . "\" alt=\"Destroy\" >
                </a>
            </div>";

        return $actions;
    }

    /**
     * Progress label
     *
     * @param  mixed $registrant
     * @return string
     */
    public static function progressLabel($registrant)
    {
        if ($registrant->data_validation != "valid") {
            return "<span class=\"tbr_label tbr_label-info\">Validasi Data</span>";
        }

        if ($registrant->registration_path === "indent" && $registrant->indent_test === null) {
            return "<span class=\"tbr_label tbr_label-warning\">Test Indent</span>";
        }

        if (($registrant->registration_path === 'reguler' || $registrant->indent_test === 'failed') && $registrant->regular_test === null) {
            return "<span class=\"tbr_label tbr_label-danger\">Test Regular</span>";
        }

        return "<span class=\"tbr_label tbr_label-success\">Pengumuman</span>";
    }

    /**
     * Menambahkan unix timestamp yang dihidden
     * berfungsi sebagai sorting pada datatable
     *
     * @param  mixed $date
     * @param  mixed $form_format
     * @param  mixed $format_to
     * @return void
     */
    public static function datatableDate($date, $form_format, $format_to)
    {
        try {
            $date_in_second = Carbon::createFromFormat($form_format, $date)->timestamp;

            return "<div><span class=\"d-none\">{$date_in_second}</span> " . formatDate($date, $format_to) . "</div>";
        } catch (\Throwable $th) {
            Log::info($th);
            return formatDate($date, $format_to);
        }
    }

    /**
     * @param  mixed $approval_status
     * @return string
     */
    public static function convertApprovalStatus($approval_status) {
        switch ($approval_status) {
            case 'wait':
                return 'PSB baru';
                break;

            case 'approve':
                return 'PSB diterima';
                break;

            case 'approve':
                return 'PSB tidak diterima';
                break;

            default:
                return 'semua PSB';
                break;
        }
    }
}