<?php

namespace App\Http\Services;

use Carbon\Carbon;

class StudentTransactionService
{
    public static function getcodeDate($transaction)
    {
        return "<span class='d-none'>".Carbon::create($transaction->paid_at)->timestamp."</span>" . '<span style="color: #E4007E">'.$transaction->student_transaction_code.'<span> <br> <span class="tbr_text-grey">'.formatDate($transaction->paid_at, 'd F Y\,\ H:i').'</span>';
    }

    public static function getGradeSubGrade($student)
    {
        return $student->grade .' '. $student->sub_grade;
    }

    public static function getActionTransaction($url)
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
}