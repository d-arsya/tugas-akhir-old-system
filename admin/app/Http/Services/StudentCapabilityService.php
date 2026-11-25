<?php

namespace App\Http\Services;

use Carbon\Carbon;
use App\Models\Student;
use App\Models\StudentGrade;
use App\Models\StudentCostTerm;
use App\Models\StudentCapability;
use Illuminate\Support\Facades\Log;

class StudentCapabilityService
{
    /** Membuat tombol aksi */
    public static function getAction($url)
    {
        $detailIcon = url('/assets/svg/icons/data_detail.svg');

        $actions =
            "<div class=\"actions\">
                <a
                    href=\"{$url}\"
                    class=\"modal-with-zoom-anim ws-normal\">
                    <img src=\"" . $detailIcon . "\" alt=\"Detail\" >
                </a>
            </div>";

        return $actions;
    }

    /**
     * @param  string $url
     * @return string
     */
    public static function getActionCapability($url)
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

    public static function getItemAction($id, $index)
    {
        $pencilIcon = url('/assets/svg/icons/pencil.svg');

        return
            "<div class='pl-2 ml-1 tbr_action'>
                <a href='javascript:void(0)' onclick='openEditAmountModal($index)' class='modal-with-zoom-anim ws-normal'><img src='{$pencilIcon}'/></a>
            </div>";
    }

    /**
     * get Amount
     *
     * @param  mixed $capability
     * @param  mixed $students
     * @return void
     */
    public static function getAmount($capability)
    {
        return 'Rp ' . number_format($capability->pivot->amount, 0, ",", ".");
    }

    public static function getStatus($status)
    {
        if ($status === 'approve') {
            return "<span class='tbr_label tbr_label-success'>Disepakati</span>";
        }

        if ($status === 'changed') {
            return "<span class='tbr_label tbr_label-danger'>Dirubah</span>";
        }

        if ($status === 'disapprove') {
            return "<span class='tbr_label tbr_label-warning'>Belum disepakati</span>";
        }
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
            if ($date === NULL) {
                return 'Belum disepakati';
            } else {
                $date_in_second = Carbon::createFromFormat($form_format, $date)->timestamp;
                return "<div><span class=\"d-none\">{$date_in_second}</span> " . formatDate($date, $format_to) . "</div>";
            }
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return formatDate($date, $format_to);
        }
    }

    /** Membuat checkbox untuk bulk action datatable */
    public static function checkboxBulkAction($index, $student_grade)
    {
        if (!$student_grade->id) {
            return "";
        }

        return
            "<div class=\"custom-control custom-checkbox d-none\">
            <input
                type=\"checkbox\"
                id=\"data_{$index}\"
                name=\"checkbox-datatable\"
                class=\"custom-control-input tbr_data_check\"
                data-id=\"{$student_grade->id}\"
                data-row=\"{$index}\"
                onclick=\"checkCheckbox(event);\"
            >
            <label class=\"custom-control-label\" for=\"data_{$index}\"></label>
        </div>";
    }

    /** Membuat checkbox untuk bulk action datatable update kesanggupan */
    public static function checkboxBulkActionUpdateCap($index, $student_cost_term, $student_capability)
    {
        if (!$student_cost_term->id) {
            return "";
        }

        $checked = !is_null($student_capability->getAccountCost($student_cost_term->accountancy_id)) ? 'checked' : '';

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

    /** Cek apakah student grade memiliki akun yang sama */
    public static function isStudentGradeHasSameAccount(array $student_grade_id) {
        $student_grades = StudentGrade::whereIn('id', $student_grade_id)->get();

        $prev_data = [];

        foreach ($student_grades as $key => $student_grade) {
            $current_data = StudentCapability::where([
                'student_grade_id' => $student_grade->id,
                'status'           => 'approve'
            ])->with('studentCostCapabilities')->first()->studentCostCapabilities->pluck('accountancy_id', 'amount');

            if ($key != 0 && $prev_data != $current_data) {
                return false;
            }

            $prev_data = $current_data;
        }

        return true;
    }

    /** Mengambil id akun yang sama dari beberapa student grade */
    public static function getAccountIdSame(array $student_grade_id) {
        $student_grades = StudentGrade::whereIn('id', $student_grade_id)->get();

        $same_value = [];

        foreach ($student_grades as $key => $student_grade) {
            $current_data = StudentCapability::where([
                'student_id' => $student_grade->student->id,
                'status'     => 'approve'
            ])->with('studentCostCapabilities')->first()->studentCostCapabilities->pluck('accountancy_id')->toArray();

            if ($key == 0) {
                $same_value = $current_data;
            } else {
                $same_value = array_intersect($same_value, $current_data);
            }
        }

        return $same_value;
    }

    /**
     * Mengambil nominal biaya per akun saat update kesanggupan masal,
     * Bila item sama tapi nominal beda maka akan diambilkan dari nominal master.
    */
    public static function getUpdateCapabilityAmount($accountancy_id, array $student_grade_id)
    {
        $accountancies_id = self::getAccountIdSame($student_grade_id);

        if (in_array($accountancy_id, $accountancies_id)) {
            $student_capabilities = StudentCapability::where([
                'status' => 'approve'
            ])->whereIn('student_grade_id', $student_grade_id)->get();

            $student_cost_capabilities = [];

            foreach($student_capabilities as $index => $student_capability) {
                $student_cost_capabilities[] = $student_capability->studentCostCapabilities()->firstWhere(['accountancy_id' => $accountancy_id])->amount;
            }

            if (count(array_unique($student_cost_capabilities)) == 1) {
                return array_key_exists(0, $student_cost_capabilities) ? $student_cost_capabilities[0] : 0;
            }

            return 0;
        }

        return 0;
    }

    /** Mengambil id akun yang tidak ditampilkan saat ubah kesanggupan */
    public static function getAccountIdNotShow(array $student_grade_id) {
        $student_grades = StudentGrade::whereIn('id', $student_grade_id)->get();

        $same_value = [];
        $different_value = [];

        foreach ($student_grades as $key => $student_grade) {
            $current_data = StudentCapability::where([
                'student_id' => $student_grade->student->id,
                'status'     => 'approve'
            ])->with('studentCostCapabilities')->first()->studentCostCapabilities->pluck('accountancy_id')->toArray();

            if ($key == 0) {
                $same_value = $current_data;
                $different_value = $current_data;
            } else {
                $same_value = array_intersect($same_value, $current_data);
                $different_value = array_unique(array_merge($different_value, $current_data));
            }
        }

        return array_diff($different_value, $same_value);
    }

    /** mengambil student id dari array student grade id */
    public static function getStudentId(array $student_grade_id) {
        return Student::whereHas('studentGrades', function ($query) use ($student_grade_id) {
            $query->whereIn('id', $student_grade_id);
        })->pluck('id');
    }
}
