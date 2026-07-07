<?php

namespace App\Http\Services;

use App\Models\AcademicYear;
use App\Models\EwalletTransaction;
use Illuminate\Support\Facades\Storage;

class MerchantService
{
    /**
     * Membuat tombol action
     *
     * @param  string $editUrl
     *
     * @return string
     */
    public static function editButton(EwalletTransaction $ewalletTransaction)
    {
        $detailIcon = url('/assets/svg/icons/data_detail.svg');
        $destroyIcon = url('/assets/svg/icons/data_destroy.svg');

        $editUrl = $ewalletTransaction->type == 'purchase'
            ? route('transaction.history.detail', $ewalletTransaction->id)
            : route('ewallet.transactionDetail', $ewalletTransaction->id);

        if ($ewalletTransaction->type == 'purchase') {
            if ($ewalletTransaction->status !== 'valid') {
                $actions = "<div class=\"actions\">
                <a
                    class=\"modal-with-zoom-anim ws-normal\">
                    <img src=\"" . $detailIcon . "\" alt=\"Detail\" >
                </a>
            </div>";
            } else {
                $actions = "<div class=\"actions\">
                <a
                    href=\"{$editUrl}\"
                    class=\"modal-with-zoom-anim ws-normal\">
                    <img src=\"" . $detailIcon . "\" alt=\"Detail\" >
                </a>
            </div>";
            }
        } else {
            $actions = "<div class=\"actions\">
                <a
                    href=\"{$editUrl}\"
                    class=\"modal-with-zoom-anim ws-normal\">
                    <img src=\"" . $detailIcon . "\" alt=\"Detail\" >
                </a>
            </div>";
        }

        return $actions;
    }

    /**
     * Menampilkan foto siswa
     *
     * @param  mixed $url
     *
     * @return string
     */
    public static function dbPhoto($url)
    {
        if (!$url) {
            return "<div class=\"tbr_dt_photo\" style=\"background-image: url(" . asset('assets/svg/etc/No-Photo.svg') . ")\"></div>";
        }

        return "<div class=\"tbr_dt_photo\" style=\"background-image: url(" . Storage::url($url) . ")\"></div>";
    }

    /**
     * Menampilkan status siswa
     *
     * @param  mixed $student
     * @return string
     */
    public static function kbmStatus($student)
    {
        $kbm_status = $student->grade_status === 'active' ? 'Active' : 'Deactive';
        $kbm_status_color = $student->grade_status === 'active' ? 'success' : 'danger';

        if ($student->grade_note === "pendaftaran") {
            return
                "<div class=\"tbr_label_group d-flex align-items-center\">
                 <span class=\"tbr_label_dot tbr_label_dot-{$kbm_status_color} mr-2\" data-toggle=\"tooltip\" data-placement=\"top\" title=\"Status KBM : {$kbm_status}\" data-html=\"true\"></span>
                 <div class=\"tbr_label tbr_label-primary\">Pendaftaran</div>
             </div>";
        }

        if ($student->grade_note === "naik kelas") {
            return
                "<div class=\"tbr_label_group d-flex align-items-center\">
                <span class=\"tbr_label_dot tbr_label_dot-{$kbm_status_color} mr-2\" data-toggle=\"tooltip\" data-placement=\"top\" title=\"Status KBM : {$kbm_status}\" data-html=\"true\"></span>
                <div class=\"tbr_label tbr_label-success\">Naik Kelas</div>
            </div>";
        }

        if ($student->grade_note === "tinggal kelas") {
            return
                "<div class=\"tbr_label_group d-flex align-items-center\">
                <span class=\"tbr_label_dot tbr_label_dot-{$kbm_status_color} mr-2\" data-toggle=\"tooltip\" data-placement=\"top\" title=\"Status KBM : {$kbm_status}\" data-html=\"true\"></span>
                <div class=\"tbr_label tbr_label-warning\">Tinggal Kelas</div>
            </div>";
        }

        if ($student->grade_note === "keluar") {
            return
                "<div class=\"dropdown\">
                <div class=\"tbr_label_group tbr_label_group_do d-flex align-items-center\">
                    <span class=\"tbr_label_dot tbr_label_dot-{$kbm_status_color} mr-2\" data-toggle=\"tooltip\" data-placement=\"top\" title=\"Status KBM : {$kbm_status}\" data-html=\"true\"></span>
                    <div class=\"tbr_label tbr_label-danger\">Keluar</div>
                    <span
                        id=\"dropOut\"
                        class=\"tbr_label_read_more\"
                        data-toggle=\"dropdown\"
                        aria-haspopup=\"true\"
                        aria-expanded=\"false\"
                        anim=\"ripple\"
                    >
                        <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"18\" height=\"4\" viewBox=\"0 0 18 4\">
                            <g id=\"Group_6233\" data-name=\"Group 6233\" transform=\"translate(11928 4187)\">
                                <circle id=\"Ellipse_360\" data-name=\"Ellipse 360\" cx=\"2\" cy=\"2\" r=\"2\" transform=\"translate(-11928 -4187)\" fill=\"#f8374b\"/>
                                <circle id=\"Ellipse_361\" data-name=\"Ellipse 361\" cx=\"2\" cy=\"2\" r=\"2\" transform=\"translate(-11921 -4187)\" fill=\"#f8374b\"/>
                                <circle id=\"Ellipse_362\" data-name=\"Ellipse 362\" cx=\"2\" cy=\"2\" r=\"2\" transform=\"translate(-11914 -4187)\" fill=\"#f8374b\"/>
                            </g>
                        </svg>
                    </span>
                    <div class=\"dropdown-menu dropdown-menu-right\" aria-labelledby=\"dropOut\">
                        <p class=\"mb-1 tbr_weight-semi-bold\">{$student->fullname}</p>
                        {$student->dropout_note}
                    </div>
                </div>
            </div>";
        }

        if ($student->grade_note === "mutasi") {
            return
                "<div class=\"tbr_label_group d-flex align-items-center\">
                <span class=\"tbr_label_dot tbr_label_dot-{$kbm_status_color} mr-2\" data-toggle=\"tooltip\" data-placement=\"top\" title=\"Status KBM : {$kbm_status}\" data-html=\"true\"></span>
                <div class=\"tbr_label tbr_label-tertiary\">Mutasi</div>
            </div>";
        }

        if ($student->grade_note === "santri lama") {
            return
                "<div class=\"tbr_label_group d-flex align-items-center\">
                <span class=\"tbr_label_dot tbr_label_dot-{$kbm_status_color} mr-2\" data-toggle=\"tooltip\" data-placement=\"top\" title=\"Status KBM : {$kbm_status}\" data-html=\"true\"></span>
                <div class=\"tbr_label tbr_label-tertiary\">Santri lama</div>
            </div>";
        }

        if ($student->grade_note === "kenaikan kelas") {
            return
                "<div class=\"tbr_label_group d-flex align-items-center\">
                <span class=\"tbr_label_dot tbr_label_dot-{$kbm_status_color} mr-2\" data-toggle=\"tooltip\" data-placement=\"top\" title=\"Status KBM : {$kbm_status}\" data-html=\"true\"></span>
                <div class=\"tbr_label tbr_label-info\">Kenaikan Kelas</div>
            </div>";
        }

        if ($student->grade_note === "lulus") {
            return
                "<div class=\"tbr_label_group d-flex align-items-center\">
                <span class=\"tbr_label_dot tbr_label_dot-{$kbm_status_color} mr-2\" data-toggle=\"tooltip\" data-placement=\"top\" title=\"Status KBM : {$kbm_status}\" data-html=\"true\"></span>
                <div class=\"tbr_label tbr_label-secondary\">Lulus</div>
            </div>";
        }
    }

    /**
     * Menampilkan checkbox
     *
     * @param  mixed $id
     * @param  mixed $index
     *
     * @return string
     */
    public static function checkbox($id, $index)
    {
        return
            "<div class=\"custom-control custom-checkbox\">
            <input
                type=\"checkbox\"
                id=\"data_{$index}\"
                name=\"checkbox-datatable\"
                class=\"custom-control-input tbr_data_check\"
                data-id=\"{$id}\"
                data-row=\"{$index}\"
                onclick=\"checkCheckbox();\"
            >
            <label class=\"custom-control-label\" for=\"data_{$index}\"></label>
        </div>";
    }

    /**
     * Memformat sub grade
     *
     * @return mixed
     */
    public static function setSubGrade($sub_grade)
    {
        if ($sub_grade === 'undefined') {
            return "<span class='d-none'>undefined</span>";
        }

        return $sub_grade;
    }

    public static function nextAcademicYear($academic_year)
    {
        $splitData = explode("/", $academic_year);

        return ($splitData[0] + 1) . "/" . ($splitData[1] + 1);
    }

    /**
     * Cek apakah tahun ajaran berikutnya sudah dibuat oleh admin
     */
    public static function hasNextAcademicYear($academic_year)
    {
        $splitData = explode("/", $academic_year);
        $nextAcademicYear = ($splitData[0] + 1) . "/" . ($splitData[1] + 1);

        if (AcademicYear::where('year', $nextAcademicYear)->exists()) {
            return true;
        }

        return false;
    }
}
