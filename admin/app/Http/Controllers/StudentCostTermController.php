<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Accountancy;
use App\Models\StudentCost;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use App\Models\StudentCostTerm;
use Illuminate\Support\Facades\Log;
use App\Http\Services\AccountancyService;
use App\Http\Services\StudentCostService;
use App\Http\Services\AcademicYearService;
use App\Http\Requests\StudentCostTermRequest;
use App\Models\StudentCapability;

class StudentCostTermController extends Controller
{
    /** Menampilkan halaman tahun ajaran biaya santri. */
    public function index()
    {
        return view('student-cost-term.index');
    }

    /** listing tahun ajaran biaya santri */
    public function academicYearList()
    {
        $academic_years = AcademicYear::exceptArchive()->orderBy('year', 'desc')->get();

        $no = 0;
        $data = array();
        foreach ($academic_years as $index => $academic_year) {
            $studentCostUrl = route('studentCost.grade', $academic_year->id);

            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $academic_year->year;
            $row[] = $academic_year->cost_period;
            $row[] = AcademicYearService::getStatusAkademik($academic_year);
            $row[] = StudentCostService::action($studentCostUrl);
            $data[] = $row;
        }

        return response()->json([
            'data' => $data
        ]);
    }

    /** Menampilkan halaman kelas biaya santri */
    public function grade(AcademicYear $academic_year)
    {
        return view('student-cost-term.grade', [
            'academic_year' => $academic_year,
        ]);
    }

    /** Listing kelas biaya santri */
    public function gradeList(AcademicYear $academic_year)
    {
        $grades = Grade::orderByDesc('label')->get();

        $no = 0;
        $data = [];
        foreach ($grades as $index => $grade) {
            $total_applied = StudentCostTerm::where([
                'academic_year_id' => $academic_year->id,
                'grade'            => $grade->id,
                'applied'          => 1
            ])->count();

            $no++;
            $row   = [];
            $row[] = $no;
            $row[] = "Kelas " . $grade->label;
            $row[] = StudentCostService::appliedCostItem($total_applied);
            $row[] = StudentCostService::action(route('studentCost.accounts', [
                'academic_year' => $academic_year->id,
                'grade'         => $grade->id
            ]));
            $data[]  = $row;
        }

        return response()->json(['data' => $data]);
    }

    /** Menampilkan data akun biaya santri */
    public function account(AcademicYear $academic_year, Grade $grade)
    {
        return view('student-cost-term.account', [
            'academic_year' => $academic_year,
            'grade'         => $grade,
            'is_all_aplied' => StudentCostService::isAccountancyAppliedAll($academic_year, $grade)
        ]);
    }

    /** List data akun biaya santri */
    public function accountList(AcademicYear $academic_year, Grade $grade)
    {
        $accountancies = Accountancy::whereNotNull('parent_id')->where('is_student_cost', 1)->with('academicYears')->get();

        $no = 0;
        $data = array();
        foreach ($accountancies as $index => $accountancy) {
            $student_cost_term = $accountancy->studentCostTerms()->where([
                'academic_year_id' => $academic_year->id,
                'grade'            => $grade->label
            ])->first() ?? new StudentCostTerm();

            $no++;
            $row = array();
            $row[] = AccountancyService::checkboxBulkAction($index, $student_cost_term);
            $row[] = $no;
            $row[] = $accountancy->name;
            $row[] = $student_cost_term->type === 'maximum' ? StudentCostService::getMaximumCost($student_cost_term) : '-';
            $row[] = $student_cost_term->type === 'option' ? StudentCostService::getOptionCost($student_cost_term) : '-';
            $row[] = StudentCostService::getPeriode($student_cost_term);
            $row[] = StudentCostService::getHari($student_cost_term);
            $row[] = StudentCostService::getDueDate($student_cost_term, $academic_year);
            $row[] = $accountancy->note ? $accountancy->note : '-';
            $row[] = StudentCostService::actionAccount($academic_year->id, $grade->id, $accountancy->id);
            $data[] = $row;
        }

        return response()->json(['data' => $data]);
    }

    /** Menerapkan item pembayaran santri */
    public function applied(Request $request, AcademicYear $academic_year, Grade $grade)
    {
        try {
            $request->validate(['id' => ['required', 'array']]);

            $student_cost_terms = StudentCostTerm::whereIn('id', $request->id)->get();

            foreach ($student_cost_terms as $student_cost_term) {
                $student_cost_term->update([
                    'applied' => 1
                ]);
            }

            $student_cost_terms = $academic_year->studentCostTerms()->where(['grade' => $grade->label])->whereNotIn('id', $request->id)->get();
            foreach ($student_cost_terms as $student_cost_term) {
                $student_cost_term->update([
                    'applied' => 0
                ]);
            }

            return response()->json(['message' => 'Item biaya di kesanggupan berhasil disesuaikan dengan item biaya yang dipilih.'], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Item biaya di kesanggupan gagal disesuaikan dengan item biaya yang dipilih.'], 500);
        }
    }

    /** Menampilkan halaman buat biaya santri */
    public function create(AcademicYear $academic_year, Grade $grade, Accountancy $accountancy)
    {
        if ($accountancy->studentCostTerms()->where([
            'academic_year_id' => $academic_year->id,
            'grade'            => $grade->label
        ])->first()) {
            return abort(404);
        }

        return view('student-cost-term.create', [
            'account'           => $accountancy,
            'academic_year'     => $academic_year,
            'grade'             => $grade
        ]);
    }

    /** Menyimpan biaya santri */
    public function store(StudentCostTermRequest $request, AcademicYear $academic_year, Grade $grade, Accountancy $accountancy)
    {
        $academic_years = $accountancy->academicYears();

        try {
            if ($request->type === 'maximum') {
                if ($request->period === 'once') {
                    $academic_years->attach($academic_year->id, [
                        'type'      => $request->type,
                        'period'    => $request->period,
                        'grade'     => $grade->label,
                        'time_span' => Carbon::createFromFormat('d/m/Y', $request->once_bill)->diffInDays(Carbon::createFromFormat('d/m/Y', $academic_year->cost_date_start)),
                        'reminder'  => $request->reminder_once
                    ]);
                } else if ($request->period === 'monthly') {
                    $academic_years->attach($academic_year->id, [
                        'type'      => $request->type,
                        'period'    => $request->period,
                        'time_span' => $request->month_bill * 30,
                        'grade'     => $grade->label,
                        'month_of'  => $request->month_of_month,
                        'day_of'    => $request->day_of_month,
                        'reminder'  => $request->reminder_monthly
                    ]);
                }

                $student_cost_term = StudentCostTerm::where([
                    'academic_year_id' => $academic_year->id,
                    'accountancy_id'   => $accountancy->id,
                    'grade'            => $grade->id
                ])->with('studentCosts')->first();

                StudentCost::create([
                    'stuco_term_id' => $student_cost_term->id,
                    'amount' => intval(str_replace(".", "", $request->amount))
                ]);
            } else if ($request->type === 'option') {
                if ($request->period === 'once') {
                    $academic_years->attach($academic_year->id, [
                        'type'      => $request->type,
                        'period'    => $request->period,
                        'grade'     => $grade->label,
                        'time_span' => Carbon::createFromFormat('d/m/Y', $request->once_bill)->diffInDays(Carbon::createFromFormat('d/m/Y', $academic_year->cost_date_start)),
                        'reminder'  => $request->reminder_once
                    ]);
                } else if ($request->period === 'monthly') {
                    $academic_years->attach($academic_year->id, [
                        'type'      => $request->type,
                        'period'    => $request->period,
                        'time_span' => $request->month_bill * 30,
                        'grade'     => $grade->label,
                        'month_of'  => $request->month_of_month,
                        'day_of'    => $request->day_of_month,
                        'reminder'  => $request->reminder_monthly
                    ]);
                }

                $student_cost_term = StudentCostTerm::where([
                    'academic_year_id' => $academic_year->id,
                    'accountancy_id'   => $accountancy->id,
                    'grade'            => $grade->id
                ])->with('studentCosts')->first();

                foreach ($request->input('amounts', []) as $index => $amount) {
                    StudentCost::create([
                        'stuco_term_id' => $student_cost_term->id,
                        'amount'        => intval(str_replace(".", "", $amount))
                    ]);
                }
            }

            return response()->json(['message' => 'Data berhasil diupdate.'], 200);
        } catch (\Throwable $th) {
            Log::info($th);
            return response()->json(['message' => 'Data gagal diupdate.'], 500);
        }
    }

    /** Menampilkan halaman edit student cost term */
    public function edit(AcademicYear $academic_year, Grade $grade, Accountancy $accountancy)
    {
        $student_cost_term = StudentCostTerm::where([
            'academic_year_id' => $academic_year->id,
            'accountancy_id'   => $accountancy->id,
            'grade'            => $grade->id
        ])->with('studentCosts')->first();

        $applies = StudentCapability::where('status', 'approve')
        ->leftJoin('students', 'student_capabilities.student_id', '=', 'students.id')
        ->leftJoin('student_grades', 'students.id', '=', 'student_grades.student_id')
        ->where('student_grades.current_academic_year', $academic_year->year)
        ->where('student_grades.grade', $grade->label)
        ->orderBy('student_capabilities.created_at', 'DESC')->first();

        return view('student-cost-term.edit', [
            'amount'            => $student_cost_term->studentCosts,
            'student_cost_term' => $student_cost_term,
            'account'           => $accountancy,
            'academic_year'     => $academic_year,
            'grade'             => $grade,
            'applied'           => $applies
        ]);
    }

    /** Update student cost term */
    public function update(StudentCostTermRequest $request, AcademicYear $academic_year, Grade $grade, Accountancy $accountancy)
    {
        $student_cost_term = StudentCostTerm::where([
            'academic_year_id' => $academic_year->id,
            'accountancy_id'   => $accountancy->id,
            'grade'            => $grade->id
        ])->first();

        try {
            if ($request->type === 'maximum') {
                $student_cost_term->deleteStudentCosts();

                StudentCost::create([
                    'stuco_term_id' => $student_cost_term->id,
                    'amount'        => intval(str_replace(".", "", $request->amount))
                ]);

                if ($request->period === 'once') {
                    $student_cost_term->update([
                        'type'      => $request->type,
                        'period'    => $request->period,
                        'time_span' => Carbon::createFromFormat('d/m/Y', $request->once_bill)->diffInDays(Carbon::createFromFormat('d/m/Y', $academic_year->cost_date_start)),
                        'reminder'  => $request->reminder_once
                    ]);
                } else if ($request->period === 'monthly') {
                    $student_cost_term->update([
                        'type'      => $request->type,
                        'period'    => $request->period,
                        'time_span' => $request->month_bill * 30,
                        'month_of'  => $request->month_of_month,
                        'day_of'    => $request->day_of_month,
                        'reminder'  => $request->reminder_monthly
                    ]);
                }
            } else if ($request->type === 'option') {
                $student_cost_term->deleteStudentCosts();

                foreach ($request->input('amounts', []) as $index => $amount) {
                    StudentCost::create([
                        'stuco_term_id' => $student_cost_term->id,
                        'amount'        => intval(str_replace(".", "", $amount))
                    ]);
                }

                if ($request->period === 'once') {
                    $student_cost_term->update([
                        'type'      => $request->type,
                        'period'    => $request->period,
                        'time_span' => Carbon::createFromFormat('d/m/Y', $request->once_bill)->diffInDays(Carbon::createFromFormat('d/m/Y', $academic_year->cost_date_start)),
                        'reminder'  => $request->reminder_once
                    ]);
                } else if ($request->period === 'monthly') {
                    $student_cost_term->update([
                        'type'      => $request->type,
                        'period'    => $request->period,
                        'time_span' => $request->month_bill * 30,
                        'month_of'  => $request->month_of_month,
                        'day_of'    => $request->day_of_month,
                        'reminder'  => $request->reminder_monthly
                    ]);
                }
            }

            return response()->json(['message' => 'Data berhasil diupdate.'], 200);
        } catch (\Throwable $th) {
            Log::info($th);
            return response()->json(['message' => 'Data gagal diupdate.'], 500);
        }
    }
}
