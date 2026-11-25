<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Level;
use App\Models\Student;
use Illuminate\Support\Arr;
use App\Models\AcademicYear;
use App\Models\StudentGrade;
use Illuminate\Http\Request;
use App\Http\Services\GradeService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Lang;
use App\Http\Services\RegistrantService;
use App\Http\Requests\AcademicYearRequest;
use App\Http\Services\AcademicYearService;

class AcademicYearController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('academic-year.index');
    }

    /**
     * List academic years
     */
    public function list()
    {
        $academic_years = AcademicYear::with('registrants')
            ->get()
            ->sortByDesc(function ($item) {
                // Ambil 4 digit angka pertama jika ada
                preg_match('/\d+/', $item->year, $matches);
                return isset($matches[0]) ? (int)$matches[0] : 0;
            })
            ->values();
        $no = 0;
        $data = array();
        foreach ($academic_years as $index => $academic_year) {
            $editUrl = route('academic-year.edit', ['academic_year' => $academic_year->id]);
            $deleteUrl = route('academic-year.destroy', ['academic_year' => $academic_year->id]);

            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $academic_year->year;
            $row[] = $academic_year->cost_date_start ? $academic_year->getCostPeriodAttribute() : '-';
            $row[] = AcademicYearService::getStatus($academic_year);
            $row[] = AcademicYearService::getStatusAkademik($academic_year);
            $row[] = AcademicYearService::delegateAction($academic_year, $editUrl, $deleteUrl);
            $data[] = $row;
        }

        return response()->json([
            'data' => $data
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('academic-year.create', [
            'levels' => Level::where('status', 'show')->latest()->get()
        ]);
    }

    /**
     * Data level di create academic year
     */
    public function levelList()
    {
        $levels = Level::where('status', 'show')->latest()->get();

        $no = 0;
        $data = array();
        foreach ($levels as $index => $level) {
            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $level->name;
            $row[] = "";
            $row[] = 0;
            $row[] = 0;
            $row[] = "";
            $row[] = AcademicYearService::addQuota($level);
            $data[] = $row;
        }

        return response()->json([
            'data' => $data
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AcademicYearRequest $request)
    {
        try {
            $academic_status = AcademicYear::where('is_current', 1)->first();
            if ($request->is_current == 1) {
                if ($academic_status) {
                    $academic_status->update([
                        'is_current' => 0
                    ]);
                }
            }
            $academic_year = AcademicYear::create(
                Arr::except($request->validated(), ['start_year', 'level_id', 'quota', 'cost_date_start', 'cost_date_end']) + [
                    'year' => "{$request->start_year}/" . ($request->start_year + 1)
                ]
            );

            $academic_year->update([
                'cost_date_start' => formatFromTo($request->cost_date_start, 'd/m/Y', 'Y-m-d'),
                'cost_date_end'   => formatFromTo($request->cost_date_end, 'd/m/Y', 'Y-m-d')
            ]);

            foreach (Arr::wrap($request->quota) as $key => $quota) {
                $academic_year->levels()->attach([
                    $request->level_id[$key] => [
                        'quota' => $quota
                    ]
                ]);
            }

            return response()->json(['message' => Lang::get('admin.create-success')]);
        } catch (\Throwable $th) {
            Log::info($th);
            return response()->json(['message' => Lang::get('admin.create-failed')], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AcademicYear $academicYear)
    {
        return view('academic-year.edit', [
            'academic_year' => $academicYear,
            'levels' => Level::where('status', 'show')->latest()->get()
        ]);
    }

    /**
     * Data level untuk halaman edit academic year
     */
    public function editLevelList($id)
    {
        $levels = Level::where('status', 'show')->latest()->get();

        $no = 0;
        $data = array();
        foreach ($levels as $index => $level) {
            $grades = Grade::where('level_id', $level->id)->pluck('label')->toArray();
            $lowestGrade = min(
                !empty($grades) ? $grades : [1]
            );
            $academic_year = AcademicYear::with([
                'levels',
                'registrants' => function ($query) use ($level) {
                    $query->where('level_id', $level->id);
                },
            ])->find($id);
            $registrant_count = $academic_year->registrants->where('approval_status', 'approve')->count();
            $student_count = StudentGrade::query()
                ->where([
                    'level_id' => $level->id,
                    'current_academic_year' => $academic_year->year,
                    'grade' => $lowestGrade
                ])
                ->where(function ($query) {
                    $query->where('grade_note', 'tinggal kelas')->orWhere('grade_note', 'kenaikan kelas');
                })->count();

            $quota = optional(optional($level->academicYears->firstWhere('id', $academic_year->id))->pivot)->quota ?? 0;

            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $level->name;
            $row[] = $quota;
            $row[] = $registrant_count;
            $row[] = $student_count;
            $row[] = AcademicYearService::getRemainingQuota($quota, $registrant_count, $student_count);
            $row[] = AcademicYearService::addQuota($level);
            $data[] = $row;
        }

        return response()->json([
            'data' => $data
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AcademicYearRequest $request, AcademicYear $academicYear)
    {
        try {
            $academic_status = AcademicYear::where('is_current', 1)->where('id', '!=', $academicYear->id)->first();
            if ($request->is_current == 1) {
                if ($academic_status) {
                    $academic_status->update([
                        'is_current' => 0
                    ]);
                }
            }

            $academicYear->update(
                Arr::except($request->validated(), ['level_id', 'quota', 'cost_date_start', 'cost_date_end'])
            );

            $academicYear->update([
                'cost_date_start' => formatFromTo($request->cost_date_start, 'd/m/Y', 'Y-m-d'),
                'cost_date_end'   => formatFromTo($request->cost_date_end, 'd/m/Y', 'Y-m-d')
            ]);

            $sync_data = [];
            foreach (Arr::wrap($request->quota) as $key => $quota) {
                $sync_data[$request->level_id[$key]] = [
                    'quota' => $quota
                ];
            }

            $academicYear->levels()->sync($sync_data);

            return response()->json(['message' => Lang::get('admin.update-success')]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => Lang::get('admin.update-failed')], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AcademicYear $academic_year)
    {
        try {
            $academic_year->delete();

            session()->flash('delete', 'success');

            return response()->json([
                'message' => Lang::get('admin.delete-success'),
                'redirect' => route('academic-year.index')
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => Lang::get('admin.delete-failed'), 500]);
        }
    }

    /**
     * Menampilkan form hapus tahun akademik
     */
    public function showDeleteForm(AcademicYear $academic_year)
    {
        return view('academic-year.delete.delete', [
            'academic_year' => $academic_year
        ]);
    }

    /**
     * Menampilkan halaman delegate registrant
     */
    public function showDelegateRegistrantForm(AcademicYear $academic_year)
    {;
        return view('academic-year.delete.delegate-registrant', [
            'academic_year' => $academic_year,
            'registrant_status' => in_array(0, $academic_year->registrants->pluck('is_blocked')->toArray()),
            'academic_years' => AcademicYear::whereNotIn('id', [$academic_year->id])->latest()->get()
        ]);
    }

    /**
     * Mengupdate pendaftar ke tahun ajaran baru
     */
    public function delegateRegistrant(AcademicYear $academic_year, Request $request)
    {
        // $this->validate(
        //     $request,
        //     ['academic_year_id' => 'required'],
        //     ['academic_year_id.required' => 'Kolom tahun ajaran wajib untuk dipilih.'],
        // );

        try {
            foreach ($academic_year->registrants as $key => $registrant) {
                $registrant->update(['academic_year_id' => 1]);
            }

            if (StudentGrade::where(['current_academic_year' => $academic_year->year])->count()) {
                return response()->json([
                    'message' => Lang::get('admin.delegate-success', ['society' => 'PSB']),
                    'redirect' => route('academic_year.showDelegateStudentForm', $academic_year->id)
                ]);
            }

            if ($academic_year->alumnis->count()) {
                return response()->json([
                    'message' => Lang::get('admin.delegate-success', ['society' => 'PSB']),
                    'redirect' => route('academic_year.showDelegateAlumniForm', $academic_year->id)
                ]);
            }

            $academic_year->delete();

            session()->flash('delete', 'success');

            return response()->json([
                'message' => Lang::get('admin.delegate-success', ['society' => 'PSB']),
                'redirect' => route('academic-year.index'),
            ]);
        } catch (\Throwable $th) {
            Log::info($th);
            return response()->json(['message' => Lang::get('admin.delegate-failed', ['society' => 'PSB'])], 500);
        }
    }

    /**
     * Menampilkan halaman delegate santri
     */
    public function showDelegateStudentForm(AcademicYear $academic_year)
    {
        $account_status = in_array(0, Student::whereHas('studentGrades', function ($query) use ($academic_year) {
            $query->where('current_academic_year', $academic_year->year);
        })->pluck('is_blocked')->toArray());
        $student_status = in_array('active', Student::whereHas('studentGrades', function ($query) use ($academic_year) {
            $query->where('current_academic_year', $academic_year->year);
        })->pluck('student_status')->toArray());
        return view('academic-year.delete.delegate-student', [
            'academic_year' => $academic_year,
            'student_status' => $student_status,
            'account_status' => $account_status,
            'academic_years' => AcademicYear::whereNotIn('id', [$academic_year->id])->latest()->get()
        ]);
    }

    /**
     * Mengupdate santri ke tahun ajaran baru
     */
    public function delegateStudent(AcademicYear $academic_year, Request $request)
    {
        // $this->validate(
        //     $request,
        //     ['academic_year_id' => 'required'],
        //     ['academic_year_id.required' => 'Kolom tahun ajaran wajib untuk dipilih.'],
        // );

        try {
            foreach ($academic_year->students as $key => $student) {
                $student->update(['academic_year_id' => 1]);
            }

            $student_grades = StudentGrade::where('current_academic_year', $academic_year->year)->get();
            foreach ($student_grades as $index => $student_grade) {
                $student_grade->update([
                    'current_academic_year' => 'archive',
                    'grade_status' => 'inactive'
                ]);
            }

            if ($academic_year->alumnis->count()) {
                return response()->json([
                    'message' => Lang::get('admin.delegate-success', ['society' => 'Santri']),
                    'redirect' => route('academic_year.showDelegateAlumniForm', $academic_year->id)
                ]);
            }

            $academic_year->delete();

            session()->flash('delete', 'success');

            return response()->json([
                'message' => Lang::get('admin.delegate-success', ['society' => 'Santri']),
                'redirect' => route('academic-year.index'),
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => Lang::get('admin.delegate-failed', ['society' => 'Santri'])], 500);
        }
    }

    /**
     * Menampilkan halaman delegate alumni
     */
    public function showDelegateAlumniForm(AcademicYear $academic_year)
    {
        return view('academic-year.delete.delegate-alumni', [
            'academic_year' => $academic_year,
            'academic_years' => AcademicYear::whereNotIn('id', [$academic_year->id])->latest()->get()
        ]);
    }

    /**
     * Mengupdate alumni ke tahun ajaran baru
     */
    public function delegateAlumni(AcademicYear $academic_year, Request $request)
    {
        // $this->validate(
        //     $request,
        //     ['academic_year_id' => 'required'],
        //     ['academic_year_id.required' => 'Kolom tahun ajaran wajib untuk dipilih.'],
        // );

        try {
            foreach ($academic_year->alumnis as $key => $registrant) {
                $registrant->update(['academic_year_id' => 1]);
            }

            // $this->updateQuota($academic_year, $request);

            // $academic_year->levels()->detach();

            $academic_year->delete();

            session()->flash('delete', 'success');

            return response()->json([
                'message' => Lang::get('admin.delegate-success', ['society' => 'Alumni']),
                'redirect' => route('academic-year.index'),
                'delete' => 'success'
            ]);
        } catch (\Throwable $th) {
            Log::info($th);
            return response()->json(['message' => Lang::get('admin.delegate-failed', ['society' => 'Alumni'])], 500);
        }
    }

    /**
     * Update pivot quota
     */
    protected function updateQuota($academic_year, $request)
    {
        $new_academic_year = AcademicYear::find($request->academic_year_id);

        foreach ($new_academic_year->levels as $index => $level) {
            $quota = $academic_year->levels()->where('levels.id', $level->id)->first()->pivot->quota;
            $level->pivot->update(['quota' => $level->pivot->quota + $quota]);
        }
    }
}
