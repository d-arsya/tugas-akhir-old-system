<?php

namespace App\Http\Services;

use App\Models\StudentGrade;
use Carbon\Carbon;

/**
 * Kelas helper untuk merapikan controller academic year
 */
class AcademicYearService {
    /**
     * Generate status
     *
     * @param  mixed $status
     * @return string
     */
    public static function getStatus($academic_year)
    {
        if($academic_year->id == 1) {
            return "-";
        }

        if ($academic_year->status) {
            return "<span class='tbr_label tbr_label-success'>Dibuka</span>";
        }

        return "<span class='tbr_label tbr_label-danger'>Ditutup</span>";
    }

    public static function getStatusAkademik($akademik)
    {
        if($akademik->id == 1) {
            return "-";
        }
        if(now() > Carbon::parse(formatFromTo($akademik->cost_date_start, 'd/m/Y', 'm/d/Y')) && now() < Carbon::parse(formatFromTo($akademik->cost_date_end, 'd/m/Y', 'm/d/Y'))){
            if ($akademik->is_current) {
                return "<span class='tbr_label tbr_label-success'>Berjalan</span>";
            }
            return "";
        } else if(now() > Carbon::parse(formatFromTo($akademik->cost_date_end, 'd/m/Y', 'm/d/Y'))){
            if ($akademik->is_current) {
                return "<span class='tbr_label tbr_label-success'>Berjalan</span>";
            }
            return "<span class='tbr_label tbr_label-danger'>Berakhir</span>";
        } else if(now() < Carbon::parse(formatFromTo($akademik->cost_date_start, 'd/m/Y', 'm/d/Y'))) {
            if ($akademik->is_current) {
                return "<span class='tbr_label tbr_label-success'>Berjalan</span>";
            }
            return "";
        }

    }

    /**
     * Membuat tombol action
     *
     * @param  mixed $academic_year
     * @param  string $editUrl
     * @param  string $deleteUrl
     *
     * @return string
     */
    public static function getAction($academic_year, string $editUrl, string $deleteUrl)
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
                    onClick=\"deleteData(event, " . $academic_year->id . ", '" . $deleteUrl . "')\">
                    <img src=\"" . $destroyIcon . "\" alt=\"Destroy\" >
                </a>
            </div>";

        return $actions;
    }

    /**
     * Tombol tambah quota
     *
     * @param  mixed $level
     * @return string
     */
    public static function addQuota($level)
    {
        $pencil = asset('assets/svg/icons/pencil.svg');

        return "
            <div class='pl-2 ml-1'>
                <a href='javascript:void(0)' onclick='openAddQuotaModal({$level->id})' class='modal-with-zoom-anim ws-normal'><img src='{$pencil}'/></a>
            </div>
            ";
    }

    /**
     * Memgambil sisa kuota pendaftaran
     *
     * @param  int $quota
     * @param  int $registrant_count
     * @param  int $student_count
     * @return mixed
     */
    public static function getRemainingQuota(int $quota, int $registrant_count, int $student_count)
    {
        $remaining_quota = $quota - ($registrant_count + $student_count);

        if ($remaining_quota <= 0 && $quota != 0) {
            return "<span class=\"tbr_label tbr_label-danger\">Penuh</span>";
        }

        return $remaining_quota;
    }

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
    public static function delegateAction($model, string $editUrl, string $deleteUrl)
    {
        $detailIcon = url('/assets/svg/icons/data_detail.svg');
        $destroyIcon = url('/assets/svg/icons/data_destroy.svg');
        $deleteUrl = route('academic_year.showDeleteForm', $model->id);

        if ($model->registrants->count()) {
            $deleteUrl = route('academic_year.showDelegateRegistrantForm', $model->id);
        } else if (StudentGrade::where(['current_academic_year' => $model->year])->count()) {
            $deleteUrl = route('academic_year.showDelegateStudentForm', $model->id);
        } else if ($model->alumnis->count()) {
            $deleteUrl = route('academic_year.showDelegateAlumniForm', $model->id);
        }

        if($model->id == 1) {
            return "";
        } else {
            return
            "<div class=\"actions\">
                <a
                    href=\"{$editUrl}\"
                    class=\"modal-with-zoom-anim ws-normal\">
                    <img src=\"" . $detailIcon . "\" alt=\"Detail\" >
                </a>
                <a
                    href=\"{$deleteUrl}\"
                    class=\"modal-with-zoom-anim ws-normal\">
                    <img src=\"" . $destroyIcon . "\" alt=\"Destroy\" >
                </a>
            </div>";
        }

    }

    /**
     * Mengambil tahun ajaran sebelumnya
     *
     * @param  string $current_academic_year [example=2020/2021]
     */
    public static function getPreviousAcademicYear($current_academic_year) {
        $explodedAcademicYear = explode('/', $current_academic_year);

        return (intval($explodedAcademicYear[0]) - 1) . "/" . (intval($explodedAcademicYear[1]) - 1);
    }
}