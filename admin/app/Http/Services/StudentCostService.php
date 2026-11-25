<?php

namespace App\Http\Services;

use Carbon\Carbon;
use App\Models\Grade;
use App\Models\Accountancy;
use App\Models\StudentCost;
use App\Models\AcademicYear;
use App\Models\StudentCostTerm;
use Illuminate\Support\Collection;

class StudentCostService
{
    /**
     * @param  string $url
     * @return string
     */
    public static function action($url)
    {
        $actions = '<div class="action">
                <a
                    href="' . $url . '"
                    class="tbr_academic_year_action">
                    <svg id="Group_2494" data-name="Group 2494" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <path id="Path_294" data-name="Path 294" d="M24,0H0V24H24Z" fill="none" fill-rule="evenodd"/>
                        <rect id="Rectangle_1086" data-name="Rectangle 1086" width="2" height="13.961" rx="1" transform="translate(5.039 13) rotate(-90)" fill="#e4007e" opacity="0.3"/>
                        <path id="Path_295" data-name="Path 295" d="M1.707.293A1,1,0,0,0,.293,1.71l6,6.01a1,1,0,0,0,1.383.03l6-5.509A1,1,0,0,0,12.324.764L7.03,5.625Z" transform="translate(10.991 19) rotate(-90)" fill="#e4007e"/>
                    </svg>
                </a>
            </div>';

        return $actions;
    }

    /** Membuat tombol aksi dengan logic disabled */
    public static function gradeDisabled($url, $is_disabled)
    {
        $disabled_class = !$is_disabled ? 'tbr_disabled' : '';

        $actions = '<div class="action">
                <a
                    href="' . $url . '"
                    class="tbr_academic_year_action ' . $disabled_class . '">
                    <svg id="Group_2494" data-name="Group 2494" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <path id="Path_294" data-name="Path 294" d="M24,0H0V24H24Z" fill="none" fill-rule="evenodd"/>
                        <rect id="Rectangle_1086" data-name="Rectangle 1086" width="2" height="13.961" rx="1" transform="translate(5.039 13) rotate(-90)" fill="#e4007e" opacity="0.3"/>
                        <path id="Path_295" data-name="Path 295" d="M1.707.293A1,1,0,0,0,.293,1.71l6,6.01a1,1,0,0,0,1.383.03l6-5.509A1,1,0,0,0,12.324.764L7.03,5.625Z" transform="translate(10.991 19) rotate(-90)" fill="#e4007e"/>
                    </svg>
                </a>
            </div>';

        return $actions;
    }

    /**
     * Mengambil biaya
     *
     * @param  mixed $cost
     * @return string
     */
    public static function getCost($cost)
    {
        $costss = StudentCost::where('stuco_term_id', $cost->id)->get();
        if ($cost->type === 'maximum') {
            foreach ($costss as $key => $studentCost) {
                $final = 'Rp ' . number_format($studentCost->amount, 0, ",", ".");
                return "<div>
                    <span class=\"d-none\">$studentCost->amount%</span>
                    $final
                </div>";
            }
        } else if ($cost->type === 'option') {
            $costs = [];
            foreach ($costss as $key => $studentCost) {
                $costs[] = 'Rp ' . number_format($studentCost->amount, 0, ",", ".") . (($key + 1) === $costss->count() ? '' : ',');
            }
            $final = implode('<br/>', $costs);
            return "<div>
                    <span class=\"d-none\">$studentCost->amount%</span>
                    $final
                </div>";
        }
    }

    /** Mengambil biaya tipe 'maksimum' */
    public static function getMaximumCost($stuco_term)
    {
        $student_costs = StudentCost::where('stuco_term_id', $stuco_term->id)->get();
        foreach ($student_costs as $key => $student_cost) {
            $final = 'Rp ' . number_format($student_cost->amount, 0, ",", ".");
            return
                "<div>
                <span class=\"d-none\">$student_cost->amount%</span>
                $final
            </div>";
        }
    }

    /** Mengambil biaya tipe 'option' */
    public static function getOptionCost($stuco_term)
    {
        $student_costs = StudentCost::where('stuco_term_id', $stuco_term->id)->get();
        $costs = [];
        foreach ($student_costs as $key => $student_cost) {
            $costs[] = 'Rp ' . number_format($student_cost->amount, 0, ",", ".") . (($key + 1) === $student_costs->count() ? '' : ',');
        }
        $final = implode('<br/>', $costs);
        return
            "<div>
                <span class=\"d-none\">$student_cost->amount%</span>
                $final
            </div>";
    }

    /**
     * get action account
     *
     * @param  mixed $account
     * @return void
     */
    public static function actionAccount($academic_year_id, $grade_id, $accountancy_id)
    {
        $student_cost_term = StudentCostTerm::where([
            'academic_year_id' => $academic_year_id,
            'accountancy_id' => $accountancy_id,
            'grade' => Grade::find($grade_id)->label
        ])->get();

        if (count($student_cost_term) > 0) {
            $url = route('studentCost.edit', ['academic_year' => $academic_year_id, 'grade' => $grade_id, 'accountancy' => $accountancy_id]);
        } else {
            $url = route('studentCost.create', ['academic_year' => $academic_year_id, 'grade' => $grade_id, 'accountancy' => $accountancy_id]);
        }

        $detailIcon = url('/assets/svg/icons/pencil.svg');

        $actions = "<div class=\"actions text-center\">
            <a
                href=\"{$url}\"
                class=\"modal-with-zoom-anim ws-normal\">
                <img src=\"" . $detailIcon . "\" alt=\"Detail\" >
            </a>
        </div>";

        return $actions;
    }

    /**
     * @param  mixed $costTerm
     * @return string
     */
    public static function getPeriode($costTerm)
    {
        if ($costTerm === '-') {
            return "-";
        }

        if ($costTerm->period === 'once') {
            return
            "<div>
                <span class=\"d-none\">1</span>
                Sekali
            </div>";
        }

        if ($costTerm->period === 'monthly') {
            return
            "<div>
                <span class=\"d-none\">2</span>
                Bulanan
            </div>";
        }

        return "-";
    }

    /**
     * @param  mixed $date
     * @return string
     */
    public static function getDueDate($student_cost_term, $academic_year)
    {
        if ($student_cost_term->period === 'yearly') {
            return "Tahun ke $student_cost_term->year_of, Bulan ke $student_cost_term->month_of, Tanggal $student_cost_term->day_of";
        }

        if ($student_cost_term->period === 'monthly') {
            return "Bulan ke $student_cost_term->month_of, Tanggal $student_cost_term->day_of";
        }

        if ($student_cost_term->period === 'once') {
            return formatDate(Carbon::createFromFormat('d/m/Y', $academic_year->cost_date_start)->addDays($student_cost_term->time_span), 'd F Y');
        }

        return "-";
    }

    public static function getHari($student_cost_term)
    {
        if (!$student_cost_term->reminder) {
            return "-";
        } else {
            return
                "<div>
                <span class=\"d-none\">$student_cost_term->reminder</span>
                $student_cost_term->reminder Hari
            </div>";
        }
    }

    /** Mengambil pivot data student_cost_term */
    public static function getPivotData($accountancy, $academic_year, $grade, $column)
    {
        try {
            $column_data = $accountancy->academicYears()->where([
                'academic_year' => $academic_year->year,
                'grade' => $grade->label
            ])->first()->pivot->{$column};

            return $column_data;
        } catch (\Throwable $th) {
            return "-";
        }
    }

    /**
     * @param  mixed $accountancy
     * @param  mixed $academic_year_id
     * @return void
     */
    public static function getPivot($accountancy, $academic_year_id)
    {
        try {
            $column_data = $accountancy->academicYears()->where('academic_year', $academic_year_id)->first()->pivot;

            return $column_data;
        } catch (\Throwable $th) {
            return "-";
        }
    }

    public static function getNote($note)
    {
        if ($note === null) {
            return '-';
        } else {
            return $note;
        }
    }

    /** Mengambil jumlah item biaya yang digunakan */
    public static function appliedCostItem($total_applied)
    {
        $total = Accountancy::where([
            'is_student_cost' => 1
        ])->count();

        return "$total_applied dari $total item biaya";
    }

    public static function isAccountancyAppliedAll(AcademicYear $academic_year, Grade $grade) {
        $accountancies = $academic_year->studentCostTerms()->where([
            'grade'   => $grade->label,
        ])->count();

        $total_applied = $academic_year->studentCostTerms()->where([
            'grade'   => $grade->label,
            'applied' => 1
        ])->count();

        if ($accountancies != $total_applied || $accountancies == 0) {
            return false;
        }

        return true;
    }
}
