<?php

namespace App\Http\Services;

use Carbon\Carbon;
use App\Models\StudentCapability;
use App\Models\StudentInvoice;

class StudentInvoiceService
{
    /**
     * @param  string $url
     * @return string
     */
    public static function getActionStudent($url)
    {
        $actions = '<div class="action">
                <a
                    href="' . $url . '"
                    class="tbr_academic_year_action">
                    <svg id="Group_6786" data-name="Group 6786" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <rect id="Rectangle_2778" data-name="Rectangle 2778" width="24" height="24" fill="none"/>
                        <rect id="Rectangle_2779" data-name="Rectangle 2779" width="16" height="3" rx="1.5" transform="translate(4 5)" fill="#e4007e"/>
                        <path id="Path_954" data-name="Path 954" d="M5.5,15h13a1.5,1.5,0,0,1,0,3H5.5a1.5,1.5,0,0,1,0-3Zm0-5h13a1.5,1.5,0,0,1,0,3H5.5a1.5,1.5,0,0,1,0-3Z" fill="#e4007e" fill-rule="evenodd" opacity="0.3"/>
                    </svg>
                </a>
            </div>';

        return $actions;
    }

    public static function getCost($cost)
    {
        return "<span class=\"d-none\">$cost%</span>" . 'Rp ' . number_format($cost, 0, ",", ".");
    }

    /**
     * @param  string $url
     * @return string
     */
    public static function getActionBill($url)
    {
        $detailIcon = url('/assets/svg/icons/data_detail.svg');
        $destroyIcon = url('/assets/svg/icons/data_destroy.svg');
        $actions = "<div class=\"action\">
                <a
                   href=\"{$url}\"
                    class=\"modal-with-zoom-anim ws-normal\">
                    <img src=\"" . $detailIcon . "\" alt=\"Detail\" >
                </a>
                <a
                    href=\"modaDelete\"
                    class=\"modal-with-zoom-anim ws-normal\"
                    onClick=\"deleteData(event, " . 18 . ", '" . $url . "')\">
                    <img src=\"".$destroyIcon."\" alt=\"Destroy\" >
                </a>
            </div>";

        return $actions;
    }

    /**
     * @param  string $url
     * @return string
     */
    public static function getActionTransaction($url, $id)
    {
        $detailIcon = url('/assets/svg/icons/data_detail.svg');
        $destroyIcon = url('/assets/svg/icons/data_cross.svg');
        $actions = "<div class=\"action\">
                <a
                   href=\"{$url}\"
                    class=\"modal-with-zoom-anim ws-normal\">
                    <img src=\"" . $detailIcon . "\" alt=\"Detail\" >
                </a>
                <a
                    href=\"modaDelete\"
                    class=\"modal-with-zoom-anim ws-normal\"
                    onClick=\"deleteData(event, " . $id . ", '" . $url . "')\">
                    <img src=\"".$destroyIcon."\" alt=\"Destroy\" >
                </a>
            </div>";

        return $actions;
    }

    /**
     * @param  string $url
     * @return string
     */
    public static function getActionCancel($url, $note)
    {
        $detailIcon = url('/assets/svg/icons/data_detail.svg');
        $noteIcon = url('/assets/svg/icons/data_note.svg');
        $actions = "<div class=\"action\">

                <a data-toggle=\"tooltip\" data-placement=\"left\" title=\"\" data-html=\"true\" data-custom-class=\"tbr_cancel_note_desc\" data-original-title=\"".$note."\"><img src=\"" . $noteIcon . "\" alt=\"Detail\"></a>

                <a
                   href=\"{$url}\"
                    class=\"modal-with-zoom-anim ws-normal\">
                    <img src=\"" . $detailIcon . "\" alt=\"Detail\" >
                </a>
            </div>";

        return $actions;
    }

    public static function getCheckBox($invoices, $index) {
        if($invoices->status === 'unpaid' || $invoices->status === 'installment') {
            return
            "<div class=\"custom-control custom-checkbox\">
                <input
                    type=\"checkbox\"
                    id=\"data_{$index}\"
                    name=\"checkbox-datatable\"
                    class=\"custom-control-input tbr_data_check\"
                    data-id=\"{$invoices->id}\"
                    data-row=\"{$index}\"
                    onclick=\"checkCheckbox();\"
                >
                <label class=\"custom-control-label\" for=\"data_{$index}\"></label>
            </div>";
        } else {
            return "";
        }
    }

    public static function getStatus($status, $method)
    {
        if($status === 'unpaid' && $method === null) {
            return "<span class='tbr_label tbr_label-danger'>Belum Dibayar</span>";
        } else if($status === 'paid' && $method === 'installment' || $method === 'cash') {
            return "<span class='tbr_label tbr_label-success'>Dibayar</span>";
        } else if($status === 'unpaid' && $method === 'installment' ) {
            return "<span class='tbr_label tbr_label-warning'>Diangsur</span>";
        }
    }

    public static function getcodeDate($transaction)
    {
        return '<span class="tbr_text-primary">'.$transaction->student_transaction_code.'<span> <br> <span class="tbr_text-grey">'.formatDate($transaction->paid_at, 'd F Y\,\ H:i').'</span>';
    }

    public static function getDateDatatable($bill)
    {
        return "<span class='d-none'>".Carbon::create($bill->due_date)->timestamp."</span>" . formatDate($bill->due_date, 'd F Y');
    }

    public static function generateInvoiceUniqueId($student_grade, $accountancy_id, $index) {
        return $student_grade->id . '-'. $accountancy_id . '-'. $index . '-'. StudentCapability::where([
            'student_grade_id' => $student_grade->id,
        ])->count();
    }

    public static function getPreviousInvoiceUniqueId($unique_id) {
        $array = explode('-', $unique_id);
        $previousCapabilityNumber = intval($array[3]) - 1;

        $array[3] = $previousCapabilityNumber;

        return implode('-', $array);
    }

    public static function getPreviousInvoiceUniqueIdSearch($unique_id, $student_id) {
        $student_capabilities = StudentCapability::where('student_grade_id', $student_id)->get();

        $unique = self::getPreviousInvoiceUniqueId($unique_id);
        for ($i=0; $i < count($student_capabilities) ; $i++) {
            $student_invoices = StudentInvoice::where('unique_id', $unique)->first();
            if($student_invoices) {
                return $student_invoices->unique_id;
                break;
            }
            $unique = self::getPreviousInvoiceUniqueId($unique);
        }
        
        return $unique_id;
    }
}