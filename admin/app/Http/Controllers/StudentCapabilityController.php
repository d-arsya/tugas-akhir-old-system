<?php

namespace App\Http\Controllers;

use PDF;
use Carbon\Carbon;
use App\Models\Grade;
use App\Models\Student;
use App\Models\SubGrade;
use App\Models\AcademicYear;
use App\Models\StudentGrade;
use Illuminate\Http\Request;
use App\Models\SettingSchool;
use App\Models\StudentInvoice;
use App\Models\StudentCostTerm;
use App\Models\StudentCapability;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;
use App\Http\Services\AccountancyService;
use App\Http\Services\StudentCostService;
use App\Rules\ArrayCannotContainNullRule;
use App\Http\Services\AcademicYearService;
use App\Http\Services\StudentInvoiceService;
use Illuminate\Validation\ValidationException;
use App\Http\Services\StudentCapabilityService;

class StudentCapabilityController extends Controller
{
    /** Menampilkan tahun ajaran */
    public function academicYear()
    {
        return view('student-capability.academic-year');
    }

    /** Mengambil data tahun ajaran */
    public function academicYearList()
    {
        $academic_years = AcademicYear::exceptArchive()->orderBy('year', 'desc')->get();

        $no = 0;
        $data = array();
        foreach ($academic_years as $index => $academic_year) {
            $studentCapabilityUrl = route('studentCapability.grade', $academic_year->id);

            $no++;
            $row    = [];
            $row[]  = $no;
            $row[]  = $academic_year->year;
            $row[]  = $academic_year->cost_period;
            $row[]  = AcademicYearService::getStatusAkademik($academic_year);
            $row[]  = StudentCostService::action($studentCapabilityUrl);
            $data[] = $row;
        }

        return response()->json(['data' => $data]);
    }

    /** Menampilkan halaman kelas santri */
    public function grade(AcademicYear $academic_year)
    {
        return view('student-capability.grade', [
            'academic_year' => $academic_year
        ]);
    }

    /** Mengambil data semua kelas */
    public function gradeList(AcademicYear $academic_year)
    {
        $grades = Grade::orderByDesc('label')->get();

        $no = 0;
        $data = [];
        foreach ($grades as $index => $grade) {
            $grade = new Grade($grade->toArray());

            $no++;
            $row    = [];
            $row[]  = $no;
            $row[]  = "Kelas " . $grade->label;
            $row[]  = $grade->masterCostStatus($academic_year);
            $row[]  = $grade->getTotalStudentGrade($academic_year) . " Santri";
            $row[]  = $grade->getNoteCapability();
            $row[]  = $grade->studentCapabilityAction($academic_year);
            $data[] = $row;
        }

        return response()->json(['data' => $data]);
    }

    /** Menampilkan kesanggupan siswa berdasarkan tahun ajaran. */
    public function capability(AcademicYear $academic_year, Grade $grade)
    {
        $student_cost_term = $academic_year->studentCostTerms()->where([
            'grade'     => $grade->label,
            'applied'   => 1
        ]);

        if (!$student_cost_term->exists()) {
            return redirect()->route('studentCapability.grade', $academic_year->id);
        }

        return view('student-capability.capability', [
            'academic_year' => $academic_year,
            'subgrades'     => SubGrade::all(),
            'grade'         => $grade
        ]);
    }

    /** Mengambil data kesanggupan santri */
    public function capabilityList(AcademicYear $academic_year, Grade $grade)
    {
        $student_grades = StudentGrade::where([
            'current_academic_year'     => $academic_year->year,
            'grade'                     => $grade->label
        ])->latest()->get();

        $no = 0;
        $data = array();
        foreach ($student_grades as $index => $student_grade) {
            $studentCapabilityUrl = route('studentCapability.studentCapability', [
                'student_grade' => $student_grade->id
            ]);

            $no++;
            $row    = [];
            $row[]  = StudentCapabilityService::checkboxBulkAction($index, $student_grade);
            $row[]  = $no;
            $row[]  = $student_grade->student->nis;
            $row[]  = $student_grade->fullname;
            $row[]  = $student_grade->father_fullname ?: $student_grade->mother_fullname;
            $row[]  = $student_grade->sub_grade;
            $row[]  = $student_grade->student_capability_count;
            $row[]  = StudentCapabilityService::getActionCapability($studentCapabilityUrl);
            $data[] = $row;
        }

        return response()->json(['data' => $data]);
    }

    /** Menyimpan id santri yang terpilih ke session */
    public function storeToSession(Request $request, AcademicYear $academic_year, Grade $grade)
    {
        $request->validate([
            'id'     => ['required', 'array'],
            'action' => ['required']
        ]);

        $request->session()->put('student_grade_id', $request->id);

        $student_capabilities = StudentCapability::where([
            'status' => 'disapprove'
        ])->whereIn('student_grade_id', $request->session()->get('student_grade_id'))->get();

        if ($student_capabilities->count()) {
            throw ValidationException::withMessages([
                'message' => 'Terdapat kesanggupan yang belum disepakati.'
            ]);
        }

        if ($request->action == 'create') {
            $student_capabilities = StudentCapability::whereIn('student_grade_id', $request->session()->get('student_grade_id'))->get();

            if ($student_capabilities->count()) {
                throw ValidationException::withMessages([
                    'message' => 'Terdapat santri yang sudah punya kesanggupan.'
                ]);
            }
        }

        try {
            $redirect_route = "";

            if ($request->action == 'create') {
                $redirect_route = route('studentCapability.massCreate', [
                    'academic_year' => $academic_year->id,
                    'grade'         => $grade->id
                ]);
            } else {
                $redirect_route = route('studentCapability.massEdit', [
                    'academic_year' => $academic_year->id,
                    'grade'         => $grade->id
                ]);
            }

            return response()->json(['redirect' => $redirect_route]);
        } catch (\Throwable $th) {
            return response()->json(['message' => trans($th->getMessage())], 500);
        }
    }

    /** Menampilkan halaman buat kesanggupan secara masal */
    public function massCreate(Request $request, AcademicYear $academic_year, Grade $grade)
    {
        $student_cost_terms = StudentCostTerm::where([
            'academic_year_id' => $academic_year->id,
            'grade'            => $grade->label,
            'applied'          => 1
        ])->get();

        $student_grade_id = $request->session()->get('student_grade_id', []);

        if (empty($student_grade_id)) {
            return redirect()->route('studentCapability.capability', [
                'academic_year' => $academic_year->id,
                'grade'         => $grade->id,
            ]);
        }

        return view('student-capability.mass-create',  [
            'academic_year'      => $academic_year,
            'grade'              => $grade,
            'student_cost_terms' => $student_cost_terms,
            'student_grades'     => StudentGrade::whereIn('id', session()->get('student_grade_id', []))->get(),
        ]);
    }

    /** List akun pembayaran saat membuat kesanggupan secara masal */
    public function massCreateAccountList(AcademicYear $academic_year, Grade $grade)
    {
        $student_cost_terms = StudentCostTerm::where([
            'academic_year_id' => $academic_year->id,
            'grade'            => $grade->label,
            'applied'          => 1
        ])->get();

        $no = 0;
        $data = array();
        foreach ($student_cost_terms as $index => $student_cost_term) {

            $no++;
            $row    = [];
            $row[]  = AccountancyService::checkboxBulkAction($index, $student_cost_term);
            $row[]  = $no;
            $row[]  = $student_cost_term->accountancy->name;
            $row[]  = rupiah($student_cost_term->account_cost);
            $row[]  = StudentCapabilityService::getItemAction($student_cost_term->id, $index);
            $data[] = $row;
        }

        return response()->json(['data' => $data]);
    }

    /** Membuat kesanggupan secara masal */
    public function massStore(Request $request, AcademicYear $academic_year, Grade $grade)
    {
        $request->validate(['amount' => new ArrayCannotContainNullRule($request->position)], [], ['amount' => 'kesanggupan']);

        $student_grade_id = $request->session()->get('student_grade_id', []);

        $amount = collect($request->amount)->filter(function ($value, $key) use ($request) {
            return in_array($key, $request->position);
        })->values()->all();

        try {
            foreach ($student_grade_id as $key => $id) {
                $student_grade = StudentGrade::find($id);
                $student = $student_grade->student;

                $studentCapability = StudentCapability::create([
                    'student_id'       => $student->id,
                    'student_grade_id' => $student_grade->id,
                    'approve_date'     => now(),
                    'note'             => $request->note,
                    'status'           => 'approve'
                ]);

                $student_cost_terms = StudentCostTerm::where([
                    'academic_year_id' => $academic_year->id,
                    'grade'            => $grade->label,
                    'applied'          => 1
                ])->whereHas('accountancy', function ($query) use ($request) {
                    $query->whereIn('id', $request->account_id);
                })->get();

                foreach ($student_cost_terms as $key => $student_cost_term) {
                    $index = array_search($student_cost_term->accountancy_id, $request->account_id);

                    $studentCapability->accountancies()->attach($student_cost_term->accountancy_id, [
                        'amount' => $amount[$index],
                    ]);
                }

                $this->publishInvoice($studentCapability, $student_grade);
            }

            $request->session()->forget('student_grade_id');

            return response()->json([
                'message'  => trans('admin.create-success'),
                'redirect' => route('studentCapability.capability', [
                    'academic_year' => $academic_year->id,
                    'grade'         => $grade->id
                ])
            ]);
        } catch (\Throwable $th) {
            info($th->getMessage());
            return response()->json(['message' => trans('admin.create-failed')], 500);
        }
    }

    /** Menampilkan halaman edit kesanggupan secara masal */
    public function massEdit(Request $request, AcademicYear $academic_year, Grade $grade)
    {
        $student_grade_id = $request->session()->get('student_grade_id', []);

        if (empty($student_grade_id)) {
            return redirect()->route('studentCapability.capability', [
                'academic_year' => $academic_year->id,
                'grade'         => $grade->id,
            ]);
        }

        $special_condition = false;

        if (StudentCapabilityService::isStudentGradeHasSameAccount($student_grade_id)) {
            $student_cost_terms = StudentCostTerm::where([
                'academic_year_id' => $academic_year->id,
                'grade'            => $grade->label,
                'applied'          => 1
            ])->get();
        } else {
            $accounts_id = StudentCapabilityService::getAccountIdNotShow($student_grade_id);

            $student_cost_terms = StudentCostTerm::where([
                'academic_year_id' => $academic_year->id,
                'grade'            => $grade->label,
                'applied'          => 1
            ])->whereHas('accountancy', function ($query) use ($accounts_id) {
                $query->whereNotIn('id', $accounts_id);
            })->get();

            $special_condition = true;
        }

        $student_capabilities = StudentCapability::where([
            'status'     => 'approve'
        ])->whereIn('student_grade_id', $student_grade_id)->get();

        return view('student-capability.mass-edit',  [
            'academic_year'         => $academic_year,
            'grade'                 => $grade,
            'student_cost_terms'    => $student_cost_terms,
            'student_grades'        => StudentGrade::whereIn('id', session()->get('student_grade_id', []))->get(),
            'student_capabilities'  => $student_capabilities,
            'special_condition'     => $special_condition
        ]);
    }

    /** List akun pembayaran saat membuat kesanggupan secara masal */
    public function massEditAccountList(Request $request, AcademicYear $academic_year, Grade $grade)
    {
        $student_grade_id = $request->session()->get('student_grade_id');

        if (StudentCapabilityService::isStudentGradeHasSameAccount($student_grade_id)) {
            $student_cost_terms = StudentCostTerm::where([
                'academic_year_id' => $academic_year->id,
                'grade'            => $grade->label,
                'applied'          => 1
            ])->get();
        } else {
            $accounts_id = StudentCapabilityService::getAccountIdNotShow($student_grade_id);

            $student_cost_terms = StudentCostTerm::where([
                'academic_year_id' => $academic_year->id,
                'grade'            => $grade->label,
                'applied'          => 1
            ])->whereHas('accountancy', function ($query) use ($accounts_id) {
                $query->whereNotIn('id', $accounts_id);
            })->get();
        }

        $student_capabilities = StudentCapability::where([
            'status'     => 'approve'
        ])->whereIn('student_grade_id', $student_grade_id)->get();

        $no = 0;
        $data = array();
        foreach ($student_cost_terms as $index => $student_cost_term) {
            $max_cost = StudentCapabilityService::getUpdateCapabilityAmount($student_cost_term->accountancy->id, $student_grade_id);

            $no++;
            $row    = [];
            $row[]  = StudentCapabilityService::checkboxBulkActionUpdateCap($index, $student_cost_term, $student_capabilities->first());
            $row[]  = $no;
            $row[]  = $student_cost_term->accountancy->name;
            $row[]  = rupiah($max_cost == 0 ? $student_cost_term->account_cost : $max_cost);
            $row[]  = StudentCapabilityService::getItemAction($student_cost_term->id, $index);
            $data[] = $row;
        }

        return response()->json(['data' => $data]);
    }

    /** Mengupdate kesanggupan secara masal */
    public function massUpdate(Request $request, AcademicYear $academic_year, Grade $grade)
    {
        $student_grade_id = $request->session()->get('student_grade_id', []);

        $amount = collect($request->amount)->filter(function ($value, $key) use ($request) {
            return in_array($key, $request->position);
        })->values()->all();

        try {
            foreach ($student_grade_id as $key => $id) {
                $student_grade = StudentGrade::find($id);
                $student = $student_grade->student;

                $prev_student_capability = StudentCapability::where([
                    'status'           => 'approve',
                    'student_grade_id' => $id
                ])->first();
                $prev_student_capability->update(['status' => 'changed']);

                $prev_student_cost_capabilities = $prev_student_capability->studentCostCapabilities()->whereNotIn('accountancy_id', $request->showed_id)->get();

                $studentCapability = StudentCapability::create([
                    'student_id'       => $student->id,
                    'student_grade_id' => $student_grade->id,
                    'approve_date'     => now(),
                    'note'             => $request->note,
                    'status'           => 'approve'
                ]);

                $student_cost_terms = StudentCostTerm::where([
                    'academic_year_id' => $academic_year->id,
                    'grade'            => $grade->label,
                    'applied'          => 1
                ])->whereHas('accountancy', function ($query) use ($request) {
                    $query->whereIn('id', $request->account_id);
                })->get();

                foreach ($student_cost_terms as $key => $student_cost_term) {
                    $index = array_search($student_cost_term->accountancy_id, $request->account_id);

                    $studentCapability->accountancies()->attach($student_cost_term->accountancy_id, [
                        'amount' => $amount[$index],
                    ]);
                }

                if ($prev_student_cost_capabilities) {
                    foreach ($prev_student_cost_capabilities as $index => $prev_student_cost_capability) {
                        $new_student_cost_capability = $prev_student_cost_capability->replicate(['student_cap_id']);
                        $new_student_cost_capability->student_cap_id = $studentCapability->id;
                        $new_student_cost_capability->save();
                    }
                }

                $this->publishInvoice($studentCapability, $student_grade);
            }

            $request->session()->forget('student_grade_id');

            return response()->json([
                'message'  => trans('admin.create-success'),
                'redirect' => route('studentCapability.capability', [
                    'academic_year' => $academic_year->id,
                    'grade'         => $grade->id
                ])
            ]);
        } catch (\Throwable $th) {
            info($th);
            return response()->json(['message' => trans('admin.create-failed')], 500);
        }
    }

    /** menampilkan detail kesanggupan santri */
    public function studentCapability(StudentGrade $student_grade)
    {
        return view('student-capability.student-capability', [
            'student_grade' => $student_grade
        ]);
    }

    /** Menampilkan list kesanggupan santri */
    public function studentCapabilityList(StudentGrade $student_grade)
    {
        $student_capabilities = $student_grade->studentCapabilities()->oldest()->get();

        $no = 0;
        $data = array();
        foreach ($student_capabilities as $index => $student_capability) {
            $no++;

            $student_capability_item_url = route('studentCapability.studentCapabilityItem', [
                'student_capability' => $student_capability->id,
                'student_grade'      => $student_grade->id,
                'no'                 => $no
            ]);

            $row   = [];
            $row[] = '#' . $no;
            $row[] = StudentCapabilityService::datatableDate($student_capability->approve_date, 'Y-m-d H:i:s', 'd F Y \j\a\m H:i');
            $row[] = count($student_capability->accountancies->whereNotNull('parent_id')->where('is_student_cost', 1));
            $row[] = StudentCapabilityService::getStatus($student_capability->status);
            $row[] = $student_capability->note;
            $row[] = StudentCapabilityService::getAction($student_capability_item_url);
            $data[] = $row;
        }

        return response()->json(['data' => $data]);
    }

    /** menampilkan item kesanggupan santri */
    public function studentCapabilityItem(StudentCapability $student_capability, StudentGrade $student_grade)
    {
        if ($student_capability->status == 'disapprove') {
            $student_cost_terms = StudentCostTerm::where([
                'academic_year_id' => getAcademicYearId($student_grade->current_academic_year),
                'grade'            => $student_grade->grade,
                'applied'          => 1
            ])->get();
        } else {
            $student_cost_terms = StudentCostTerm::where([
                'academic_year_id' => getAcademicYearId($student_grade->current_academic_year),
                'grade'            => $student_grade->grade,
                'applied'          => 1
            ])->whereHas('accountancy', function ($query) use ($student_capability) {
                $query->whereIn('id', $student_capability->studentCostCapabilities->pluck('accountancy_id'));
            })->get();
        }

        return view('student-capability.capability-item', [
            'student_capability' => $student_capability,
            'student_grade'      => $student_grade,
            'student_cost_terms' => $student_cost_terms
        ]);
    }

    /** menampilkan list item kesanggupan santri */
    public function studentCapabilityItemList(StudentCapability $student_capability, StudentGrade $student_grade)
    {
        if ($student_capability->status == 'disapprove') {
            $student_cost_terms = StudentCostTerm::where([
                'academic_year_id' => getAcademicYearId($student_grade->current_academic_year),
                'grade'            => $student_grade->grade,
                'applied'          => 1
            ])->get();
        } else {
            $student_cost_terms = StudentCostTerm::where([
                'academic_year_id' => getAcademicYearId($student_grade->current_academic_year),
                'grade'            => $student_grade->grade,
                'applied'          => 1
            ])->whereHas('accountancy', function ($query) use ($student_capability) {
                $query->whereIn('id', $student_capability->studentCostCapabilities->pluck('accountancy_id'));
            })->get();
        }

        $no = 0;
        $data = array();
        foreach ($student_cost_terms as $index => $student_cost_term) {
            $capability_cost = $student_capability->getAccountCost($student_cost_term->accountancy->id);

            $no++;
            $row    = [];
            $row[]  = $student_capability->status === 'disapprove' ? StudentCapabilityService::checkboxBulkActionUpdateCap($index, $student_cost_term, $student_capability) : '';
            $row[]  = $no;
            $row[]  = $student_cost_term->accountancy->name;
            $row[]  = rupiah(is_null($capability_cost) ? $student_cost_term->account_cost : $capability_cost);
            $row[]  = StudentCapabilityService::getItemAction($student_cost_term->id, $index);
            $data[] = $row;
        }

        return response()->json(['data' => $data]);
    }

    /** Membuat kesanggupan */
    public function store(Request $request, StudentGrade $student_grade)
    {
        $request->validate(['amount' => new ArrayCannotContainNullRule($request->position)], [], ['amount' => 'kesanggupan']);

        try {
            $prev_student_capability = StudentCapability::where([
                'status'           => 'approve',
                'student_grade_id' => $student_grade->id
            ])->first();

            if ($prev_student_capability) {
                $prev_student_capability->update([
                    'status' => 'changed',
                ]);
            }

            $student_capability = StudentCapability::create([
                'student_id'       => $student_grade->student->id,
                'student_grade_id' => $student_grade->id,
                'note'             => $request->note,
                'status'           => 'disapprove'
            ]);

            // Untuk membedakan apakah dari mass create atau dari single create
            if ($request->account_id) {
                $amount = collect($request->input('amount', []))->filter(function ($value, $key) use ($request) {
                    return in_array($key, $request->position);
                })->values()->all();

                $student_cost_terms = StudentCostTerm::where([
                    'academic_year_id' => getAcademicYearId($student_grade->current_academic_year),
                    'grade'            => $student_grade->grade,
                    'applied'          => 1
                ])->when($request->account_id, function ($query) use ($request) {
                    $query->whereHas('accountancy', function ($query) use ($request) {
                        $query->whereIn('id', $request->account_id);
                    });
                })->get();

                foreach ($student_cost_terms as $index => $student_cost_term) {
                    $student_capability->accountancies()->attach($student_cost_term->accountancy_id, [
                        'amount' => array_key_exists($index, $amount) ? $amount[$index] : 0,
                    ]);
                }
            }

            $request->session()->flash('add', 'success');
            $request->session()->forget('student_grade_id');

            return response()->json([
                'message'  => 'Kesanggupan baru berhasil dibuat',
                'redirect' => route('studentCapability.studentCapabilityItem', [
                    'student_grade'      => $student_grade->id,
                    'student_capability' => $student_capability->id,
                    'no'                 => 1
                ])
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => 'Kesanggupan gagal dibuat.'], 500);
        }
    }

    /** Mengubah kesanggupan santri */
    public function change(StudentGrade $student_grade)
    {
        try {
            $prev_student_capability = StudentCapability::where([
                'status'           => 'approve',
                'student_grade_id' => $student_grade->id
            ])->first();
            $prev_student_capability->update([
                'status' => 'changed',
            ]);

            $new_student_capability = StudentCapability::create([
                'student_id'       => $student_grade->student->id,
                'student_grade_id' => $student_grade->id,
                'status'           => 'disapprove'
            ]);

            $student_cost_terms = StudentCostTerm::where([
                'academic_year_id' => getAcademicYearId($student_grade->current_academic_year),
                'grade'            => $student_grade->grade,
                'applied'          => 1
            ])->get();

            foreach ($student_cost_terms as $index => $student_cost_term) {
                if (in_array($student_cost_term->accountancy->id, $prev_student_capability->studentCostCapabilities->pluck('accountancy_id')->toArray())) {
                    $new_student_capability->accountancies()->attach($student_cost_term->accountancy_id, [
                        'amount' => $prev_student_capability->getAccountCost($student_cost_term->accountancy->id) ?: 0
                    ]);
                }
            }

            session()->flash('add', 'success');

            return response()->json([
                'message' => 'Kesanggupan baru berhasil dibuat',
                'redirect' => route('studentCapability.studentCapabilityItem', [
                    'student_capability' => $new_student_capability->id,
                    'student_grade'      => $student_grade->id,
                    'no' => StudentCapability::where([
                        'student_grade_id' => $student_grade->id
                    ])->count()
                ])
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => 'Kesanggupan gagal dibuat.'], 500);
        }
    }

    /** untuk publish invoice santri */
    public function publishInvoice(StudentCapability $student_capability, StudentGrade $student_grade)
    {
        if (!$student_capability->studentCostCapabilities->count()) {
            throw ValidationException::withMessages([
                'message' => 'Silakan pilih minimal 1 kesanggupan.'
            ]);
        }

        try {
            $student       = Student::find($student_capability->student_id);
            $accountancies = $student_capability->load('accountancies')->accountancies()->whereNotNull('parent_id')->where('is_student_cost', 1)->get()->load('studentCostTerms');
            $academic_year = AcademicYear::find(getAcademicYearId($student_grade->current_academic_year));

            if (count($accountancies) > 0) {
                foreach ($accountancies as $index => $accountancy) {
                    $start_date       = Carbon::createFromFormat('d/m/Y', $academic_year->cost_date_start);
                    $date_diff_month  = round(Carbon::createFromFormat('d/m/Y', $academic_year->cost_date_start)->diffInDays(Carbon::createFromFormat('d/m/Y', $academic_year->cost_date_end)) / 30.4167);
                    $date_range_month = round($accountancy->getStudentCostTerm($academic_year->id, 'time_span') / 30.4167);
                    $date_range_once  = $accountancy->getStudentCostTerm($academic_year->id, 'time_span');
                    $due_date_month   = $accountancy->getStudentCostTerm($academic_year->id, 'month_of');
                    $day_date         = $accountancy->getStudentCostTerm($academic_year->id, 'day_of');
                    $day_reminder     = $accountancy->getStudentCostTerm($academic_year->id, 'reminder');
                    $period           = $accountancy->getStudentCostTerm($academic_year->id, 'period');
                    $count_monthly    = 0;

                    if ($period === 'monthly') {
                        $j = 1;
                        for ($i = 1; $i <= $date_diff_month; $i++) {
                            if ($i % $date_range_month != 0) {
                                continue;
                            }
                            $count_monthly += 1;

                            if ($i <= $date_range_month) {
                                $inc_date = $start_date->startOfMonth()->addMonths($due_date_month)->subMonths(1);
                            } else if ($i > $date_range_month) {
                                $inc_date = $start_date->startOfMonth()->addMonths($date_range_month);
                            }

                            $day_in_month = $inc_date->daysInMonth;

                            if ($day_in_month < $day_date) {
                                $reminder = $inc_date->lastOfMonth()->format('Y-m-d');
                                $result[] = (['student_id' => $student->id, 'due_date' => $inc_date->lastOfMonth()->format('Y-m-d'), 'amount' => $accountancy->pivot->amount, 'name' => $accountancy->name . ' Bulan ' . formatDate($inc_date, 'F Y'), 'reminder' => Carbon::createFromFormat('Y-m-d', $reminder)->subDays($day_reminder)->format('Y-m-d'), 'accountancy_id' => $accountancy->id, 'index' => $count_monthly]);
                            } else {
                                $reminder = $inc_date->setDay($day_date)->format('Y-m-d');
                                $result[] = (['student_id' => $student->id, 'due_date' => $inc_date->setDay($day_date)->format('Y-m-d'), 'amount' => $accountancy->pivot->amount, 'name' => $accountancy->name . ' Bulan ' . formatDate($inc_date, 'F Y'), 'reminder' => Carbon::createFromFormat('Y-m-d', $reminder)->subDays($day_reminder)->format('Y-m-d'), 'accountancy_id' => $accountancy->id, 'index' => $count_monthly]);
                            }
                        }
                        $j++;
                    } else if ($period === 'once') {
                        $reminder = $start_date->addDays($date_range_once)->format('Y-m-d');
                        $result[] = (['student_id' => $student->id, 'due_date' => $reminder, 'amount' => $accountancy->pivot->amount, 'name' => $accountancy->name, 'reminder' => Carbon::createFromFormat('Y-m-d', $reminder)->subDays($day_reminder)->format('Y-m-d'), 'accountancy_id' => $accountancy->id, 'index' => 1]);
                    }
                }

                $results = json_decode(json_encode($result));

                $prev_student_invoices = StudentInvoice::whereHas('studentGrade', function ($query) use ($student_grade) {
                    $query->where('id', $student_grade->id);
                })->get();

                foreach ($prev_student_invoices as $key => $prev_student_invoice) {
                    $prev_student_invoice->update(['validity_status' => 0]);
                }

                foreach ($results as $key => $accountancy) {
                    $unique_id = StudentInvoiceService::generateInvoiceUniqueId($student_grade, $accountancy->accountancy_id, $accountancy->index);

                    $new_student_invoice = StudentInvoice::create([
                        'unique_id'        => $unique_id,
                        'student_id'       => $accountancy->student_id,
                        'student_grade_id' => $student_grade->id,
                        'name'             => $accountancy->name,
                        'amount'           => $accountancy->amount,
                        'status'           => 'unpaid',
                        'due_date'         => $accountancy->due_date,
                        'reminder'         => $accountancy->reminder,
                        'accountancy_id'   => $accountancy->accountancy_id,
                        'validity_status'  => 1
                    ]);

                    $prev_unique_id = StudentInvoiceService::getPreviousInvoiceUniqueIdSearch($unique_id, $student_grade->id);
                    $prev_student_invoice = StudentInvoice::where(['unique_id' => $prev_unique_id])->first();

                    if ($prev_student_invoice) {
                        $student_invoices_transations = $prev_student_invoice->studentInvoiceTransations;

                        foreach ($student_invoices_transations as $index => $student_invoices_transaction) {
                            $student_invoices_transaction->update(['student_invoice_id' => $new_student_invoice->id]);
                        }

                        $new_student_invoice->update([
                            'status' => $prev_student_invoice->status,
                            'payment_method' => $prev_student_invoice->payment_method,
                        ]);

                        if (Carbon::parse($prev_student_invoice->due_date) < now() && $prev_student_invoice->status != 'paid') {
                            $new_student_invoice->update([
                                'amount' => $prev_student_invoice->amount,
                            ]);
                        } else {
                            if ($new_student_invoice->amount < $prev_student_invoice->amount) {
                                if ($prev_student_invoice->status == 'paid') {
                                    $new_student_invoice->update([
                                        'amount' => $prev_student_invoice->amount,
                                    ]);
                                }

                                $amount = [];
                                foreach ($new_student_invoice->studentInvoiceTransations as $key => $invoiceTransaction) {
                                    $amount[] = $invoiceTransaction->pay;
                                }

                                if ($prev_student_invoice->status == 'unpaid' && $prev_student_invoice->payment_method == 'installment' && array_sum($amount) >= $new_student_invoice->amount) {
                                    $new_student_invoice->update([
                                        'status' => 'paid',
                                    ]);
                                }
                            }

                            if ($new_student_invoice->amount > $prev_student_invoice->amount && $prev_student_invoice->status == 'paid') {
                                $new_student_invoice->update([
                                    'status'         => 'unpaid',
                                    'payment_method' => 'installment',
                                ]);
                            }
                        }
                    }
                }
            }

            if ($student_capability->status != 'approve') {
                $student_capability->update([
                    'status'           => 'approve',
                    'student_grade_id' => $student_grade->id,
                    'approve_date'     => Carbon::now(),
                ]);
            }

            $latest_capability = studentCapability::where('student_grade_id', $student_grade->id)->latest()->first();
            if ($latest_capability) {
                $latest_capability->update([
                    'approve_date' => Carbon::now(),
                    'status' => 'approve',
                ]);
            }

            Artisan::call('invoice:duedate');

            return response()->json(['message' => 'Kesanggupan telah disepakati. Dan tagihan berhasil dibuat.'], 200);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => 'Kesanggupan gagal disepakati. Dan tagihan gagal dibuat.'], 500);
        }
    }

    /** Update kesanggupan santri */
    public function update(Request $request, StudentCapability $student_capability, StudentGrade $student_grade)
    {
        if ($request->query('status') == 'disapprove') {
            $request->validate(['amount' => new ArrayCannotContainNullRule($request->position)], [], ['amount' => 'kesanggupan']);
        }

        try {
            $student_capability->update([
                'note' => $request->note
            ]);

            if ($request->query('status') == 'disapprove') {
                $student_capability->accountancies()->detach();

                $amount = collect($request->input('amount', []))->filter(function ($value, $key) use ($request) {
                    return in_array($key, $request->position);
                })->values()->all();

                $student_cost_terms = StudentCostTerm::where([
                    'academic_year_id' => getAcademicYearId($student_grade->current_academic_year),
                    'grade'            => $student_grade->grade,
                    'applied'          => 1
                ])->when($request->account_id, function ($query) use ($request) {
                    $query->whereHas('accountancy', function ($query) use ($request) {
                        $query->whereIn('id', $request->account_id);
                    });
                })->get();

                foreach ($student_cost_terms as $index => $student_cost_term) {
                    $student_capability->accountancies()->attach($student_cost_term->accountancy_id, [
                        'amount' => array_key_exists($index, $amount) ? $amount[$index] : 0,
                    ]);
                }
            }

            return response()->json(['message' => 'Data berhasil diupdate.'], 200);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => 'Kesanggupan gagal dibuat.'], 500);
        }
    }

    /** Print bukti kesanggupan */
    public function print(StudentCapability $student_capability, StudentGrade $student_grade)
    {
        $amount = [];
        $accountancies = $student_capability->load('accountancies')->accountancies()->whereNotNull('parent_id')->where('is_student_cost', 1)->get();
        foreach ($accountancies->load('studentCostTerms') as $key => $item) {
            $amount[] = $item->pivot->amount;
        }
        $total = array_sum($amount);
        return view('print.capability', [
            'student_grade'  => $student_grade,
            'accountancies'  => $accountancies,
            'setting_school' => SettingSchool::first(),
            'total'          => $total,
            'academic_year'  => AcademicYear::find(getAcademicYearId($student_grade->current_academic_year))
        ]);
    }

    /** Download bukti kesanggupan */
    public function downloadPDF(StudentCapability $student_capability, StudentGrade $student_grade)
    {
        $amount = [];
        $accountancies = $student_capability->load('accountancies')->accountancies()->whereNotNull('parent_id')->where('is_student_cost', 1)->get();
        foreach ($accountancies->load('studentCostTerms') as $key => $item) {
            $amount[] = $item->pivot->amount;
        }
        $total = array_sum($amount);
        $pdf = PDF::loadView('download.capability-download', [
            'student_grade'  => $student_grade,
            'accountancies'  => $accountancies,
            'setting_school' => SettingSchool::first(),
            'total'          => $total,
            'academic_year'  => AcademicYear::find(getAcademicYearId($student_grade->current_academic_year))
        ]);
        $pdf->getDomPDF()->setHttpContext(
            stream_context_create([
                'ssl' => [
                    'allow_self_signed' => TRUE,
                    'verify_peer'       => FALSE,
                    'verify_peer_name'  => FALSE,
                ]
            ])
        );

        return $pdf->download("Kesanggupan - {$student_grade->fullname}.pdf");
    }
}
