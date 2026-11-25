<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Level;
use App\Models\Major;
use App\Models\Alumni;
use App\Models\Regency;
use App\Models\Student;
use App\Models\District;
use App\Models\Province;
use App\Models\SubGrade;
use App\Models\Registrant;
use App\Models\SettingForm;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Models\AcademicYear;
use App\Models\StudentGrade;
use Illuminate\Http\Request;
use App\Models\SettingSchool;
use App\Exports\StudentExport;
use App\Imports\StudentImport;
use App\Models\DiseaseHistory;
use App\Models\StudentInvoice;
use App\Http\Traits\UploadTraits;
use App\Http\Services\UserService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Lang;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Services\StudentService;
use App\Exports\StudentImportTemplate;
use Illuminate\Support\Facades\Schema;
use App\Http\Traits\DealingWithSession;
use App\Http\Services\RegistrantService;
use App\Http\Services\SettingFormService;
use Illuminate\Support\Facades\Validator;
use App\Http\Services\AcademicYearService;
use App\Http\Requests\Student\UpdateRequest;
use App\Http\Requests\Student\ImportExcelRequest;
use App\Http\Requests\Student\SelectGradeRequest;
use App\Models\Ewallet;
use App\Models\StudentCapability;
use Symfony\Component\HttpKernel\Exception\HttpException;

class StudentController extends Controller
{
    use UploadTraits, DealingWithSession;

    /**
     * Menampilkan data tahun ajaran.
     */
    public function index(Request $request)
    {
        return view('student.index');
    }

    /**
     * List jumlah siswa berdasarkan tahun ajaran
     */
    public function academicYearList()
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
            $editUrl = route('student.grades', $academic_year->id);

            $student_grade = StudentGrade::where('current_academic_year', $academic_year->year);

            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $academic_year->year;
            $row[] = (clone $student_grade)->newQuery()->groupBy('level_id')->pluck('level_id')->count() . " Jenjang";
            $row[] = (clone $student_grade)->newQuery()->groupBy('grade')->pluck('grade')->count() . " Kelas";
            $row[] = (clone $student_grade)->newQuery()->count() . " Santri";
            $row[]  = AcademicYearService::getStatusAkademik($academic_year);
            $row[] = StudentService::editButton($editUrl);
            $data[] = $row;
        }

        return response()->json([
            'data' => $data
        ]);
    }

    /**
     * Menampilkan halman list kelas
     */
    public function grades(AcademicYear $academic_year)
    {
        return view('student.grade', [
            'academic_year' => $academic_year->year,
            'grades' => Grade::all(),
            'sub_grades' => SubGrade::all()
        ]);
    }

    /**
     * List jumlah siswa berdasarkan tahun kelas
     */
    public function gradeList(AcademicYear $academic_year)
    {
        $student_grades = StudentGrade::query()
            ->where('current_academic_year', $academic_year->year)
            ->select('grade', 'level_id')
            ->distinct()
            ->orderBy('grade', 'desc')
            ->with('level')
            ->get();

        $no = 0;
        $data = array();
        foreach ($student_grades as $index => $student_grade) {
            $editUrl = route('student.students', [
                'academic_year' => $academic_year->id,
                'grade' => $student_grade->grade,
                'level_id' => $student_grade->level_id
            ]);
            $deleteUrl = route('student.deleteStudentByGrade', [
                'academic_year' => $academic_year->id,
                'grade' => $student_grade->grade,
            ]);

            $student_grades = StudentGrade::where('current_academic_year', $academic_year->year)->get();

            $no++;
            $row = array();
            $row[] = $no;
            $row[] = 'Kelas ' . $student_grade->grade;
            $row[] = $student_grade->level->name;
            $row[] = $student_grades->where('grade', $student_grade->grade)->where('level_id', $student_grade->level_id)->count() . " Santri";
            $row[] = $student_grades->where('grade', $student_grade->grade)->where('level_id', $student_grade->level_id)->where('grade_status', 'active')->count() . " Santri";
            $row[] = $student_grades->where('grade', $student_grade->grade)->where('level_id', $student_grade->level_id)->where('grade_note', 'naik kelas')->count() . " Santri";
            $row[] = $student_grades->where('grade', $student_grade->grade)->where('level_id', $student_grade->level_id)->where('grade_note', 'tinggal kelas')->count() . " Santri";
            $row[] = AcademicYearService::getAction($student_grade, $editUrl, $deleteUrl);
            $data[] = $row;
        }

        return response()->json([
            'data' => $data
        ]);
    }

    /**
     * Memilih kelas dan subkelas sebelum diredirect ke halaman import
     */
    public function selectGrade(SelectGradeRequest $request, AcademicYear $academic_year)
    {
        return response()->json(['redirect' => route('student.showImportPage', [
            'academic_year' => $academic_year->id,
            'grade' => $request->grade,
            'sub_grade' => $request->sub_grade
        ])]);
    }

    /**
     * Menampilkan halaman import santri
     */
    public function showImportPage(AcademicYear $academic_year, Request $request)
    {
        $form_request = new SelectGradeRequest;

        $validate = Validator::make([
            'grade' => $request->grade,
            'sub_grade' => $request->sub_grade
        ], $form_request->rules(), $form_request->messages(), $form_request->attributes());

        if ($validate->fails()) {
            abort(404);
        }

        return view('student.import.index', [
            'academic_year' => AcademicYear::find($academic_year->id),
            'grade' => $request->grade,
            'sub_grade' => $request->sub_grade
        ]);
    }

    /**
     * Mengexport template import santri
     */
    public function exportTemplate()
    {
        return Excel::download(new StudentImportTemplate(), 'Template import santri.xlsx');
    }

    public function importTemplate()
    {
        return view('export.student-import-template', [
            'setting_forms' => SettingForm::all()
        ]);
    }

    /**
     * Mengimport santri
     */
    public function import(AcademicYear $academic_year, ImportExcelRequest $request)
    {
        try {
            ini_set('max_execution_time', '0');
            $student_import = new StudentImport($academic_year, $request->grade, $request->sub_grade);
            Excel::import($student_import, $request->file);

            Log::info(round(memory_get_peak_usage() / 1024) . 'KB');

            $session_failed_import_name = $academic_year->id . $request->grade . $student_import->getLevelID() . '-student-import-failed-data';

            session()->forget($session_failed_import_name);

            $row_count = $student_import->getRowCount();

            if ($row_count === 0) {
                return response()->json([
                    'empty' => 1,
                    'message' => Lang::get('admin.import-empty')
                ], 500);
            }

            $fail_count = 0;
            $failed_data = [];
            $setting_forms = SettingForm::all();
            $row_failure = [];

            foreach ($student_import->failures() as $failure) {
                Log::info($failure);
                if (in_array($failure->row(), $row_failure)) {
                    continue;
                } else {
                    array_push($row_failure, $failure->row());
                }

                $fail_count++;
                $failed_data[] = collect($failure->values())->only(
                    getInputStatus($setting_forms, 1) ? Str::slug(getInputLabel($setting_forms, 1), '_') : 'no',
                    'email'
                )->toArray();
            }

            if ($fail_count === 0) {
                return response()->json([
                    'message' => Lang::get('admin.import-success', ['society' => 'pendaftar']),
                    'redirect' => route('student.students', [
                        'academic_year' => $academic_year->id,
                        'grade' => $request->grade,
                        'level_id' => $student_import->getLevelID()
                    ])
                ]);
            }

            if ($fail_count != $student_import->getRowCount()) {
                session([$session_failed_import_name => $failed_data]);
                return response()->json([
                    'partial' => 1,
                    'redirect' => route('student.students', [
                        'academic_year' => $academic_year->id,
                        'grade' => $request->grade,
                        'level_id' => $student_import->getLevelID()
                    ])
                ]);
            }

            return response()->json(['message' => Lang::get('admin.import-failed')], 500);
        } catch (\Throwable $th) {
            Log::info($th);
            return response()->json(['message' => Lang::get('admin.import-failed')], 500);
        }
    }

    public function deleteSessionFailedData(AcademicYear $academic_year, Request $request)
    {
        $session_failed_import_name = $academic_year->id . $request->grade . $request->level_id . '-student-import-failed-data';
        $this->deleteSession($session_failed_import_name);
    }

    /**
     * Menampilkan halaman list siswa
     */
    public function students(AcademicYear $academic_year, $grade, $level_id)
    {
        $student = StudentGrade::query()
            ->where('current_academic_year', $academic_year->year)
            ->where([
                'grade' => $grade,
                'level_id' => $level_id
            ])
            ->first();

        if (!$student) {
            return redirect()->route('student.grades', $academic_year->id);
        }

        $grades = Grade::all()->pluck('label');

        return view('student.student', [
            'student' => $student,
            'majors' => Major::where('level_id', $level_id)->get(),
            'max_grade' => empty($grades->toArray()) ? [0] : max($grades->toArray()),
            'academic_year' => AcademicYear::find($academic_year->id),
            'setting_forms' => SettingForm::all(),
            'sub_grades' => SubGrade::all()
        ]);
    }

    /**
     * List siwa
     */
    public function studentList(AcademicYear $academic_year, $grade, $level_id)
    {
        $student_grades = StudentGrade::query()
            ->where('current_academic_year', $academic_year->year)
            ->where([
                'grade' => $grade,
                'level_id' => $level_id
            ])
            ->latest()
            ->get();

        $no = 0;
        $data = array();
        foreach ($student_grades as $index => $student_grade) {
            $editUrl = route('student.edit', $student_grade->id);
            $deleteUrl = route('student.delete', $student_grade->id);

            $no++;
            $row = array();
            $row[] = StudentService::checkbox($student_grade->id, $index);
            $row[] = $no;
            $row[] = StudentService::dbPhoto($student_grade->attach_photo);
            $row[] = $student_grade->student->nis;
            $row[] = $student_grade->fullname;
            $row[] = RegistrantService::datatableDate($student_grade->date_of_birth, 'Y-m-d', 'd-m-Y');
            $row[] = $student_grade->father_fullname ?? $student_grade->mother_fullname;
            $row[] = $student_grade->major_name;
            $row[] = StudentService::setSubGrade($student_grade->sub_grade);
            $row[] = StudentService::kbmStatus($student_grade);
            $row[] = UserService::getAccountStatus($student_grade->student->is_blocked);
            $row[] = AcademicYearService::getAction($student_grade, $editUrl, $deleteUrl);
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
        session()->forget('student-personal-data');

        session([
            'student-personal-data' => new Student([
                'gender' => 'male',
                'nationality' => 'wni',
                'live_with' => 'parent',
                'academic_year_id' => request()->query('academic_year'),
                'grade' => request()->query('grade'),
                'level_id' => request()->query('level_id'),
                'disabled' => true
            ])
        ]);

        return redirect()->route('student.create.data.personal');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StudentGrade $student_grade)
    {
        $grades = Grade::all()->pluck('label');

        return view('student.edit', [
            'student_grade' => $student_grade,
            'provinces' => Province::all(),
            'regencies' => Regency::where('province_id', $student_grade->province_id)->get(),
            'districts' => District::where('regency_id', $student_grade->regency_id)->get(),
            'school_regencies' => Regency::where('province_id', $student_grade->school_province_id)->get(),
            'school_districts' => District::where('regency_id', $student_grade->school_regency_id)->get(),
            'family_regencies' => Regency::where('province_id', $student_grade->family_province_id)->get(),
            'family_districts' => District::where('regency_id', $student_grade->family_regency_id)->get(),
            'guardian_regencies' => Regency::where('province_id', $student_grade->guardian_province_id)->get(),
            'guardian_districts' => District::where('regency_id', $student_grade->guardian_regency_id)->get(),
            'academic_years' => AcademicYear::all(),
            'levels' => Level::latest()->get(),
            'grades' => Grade::orderBy('label', 'desc')->get(),
            'sub_grades' => SubGrade::latest()->get(),
            'majors' => optional(Level::find($student_grade->level_id))->majors ?? collect([new Major()]),
            'setting_forms' => SettingForm::all(),
            'max_grade' => empty($grades->toArray()) ? [0] : max($grades->toArray())
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, StudentGrade $student_grade)
    {
        try {
            $oldStudentName = $student_grade->fullname;
            $all_data = array_merge(collect($request->validated())->except([
                'disease_name', 'disease_status', 'nis', 'email', 'password', 'is_blocked', 'password_confirmation'
            ])->toArray(), array_filter($this->getAttachmentData($request)), [
                'date_of_birth' => $request->has('date_of_birth') ? formatDate($request->date_of_birth, 'Y-m-d') : $student_grade->date_of_birth,
                'level_id' => $request->level_id
            ]);

            $this->updateRegistrantNISP($request->validated(), $student_grade->student);

            $this->updateGrade($request, $student_grade);

            $student_grade->update($all_data);

            $this->updateStudentAccount($request, $student_grade);

            $this->updateDiseaseHistory($student_grade, $request->input('disease_name', []), $request->input('disease_status', []));

            Ewallet::where('ewalletable_name', $oldStudentName)->orWhere('student_name', $oldStudentName)->update([
                'student_name' => $request->validated()['fullname'],
                'ewalletable_name' => $request->validated()['fullname'],
            ]);

            return response()->json(['message' => Lang::get('admin.update-success')]);
        } catch (\Throwable $th) {
            Log::info($th);

            if ($th->getMessage() === 'level-failed') {
                return response()->json(['message' => Lang::get('admin.level-failed')], 500);
            }

            return response()->json(['message' => Lang::get('admin.update-failed')], 500);
        }
    }

    /**
     * Update nisp pendaftar jika nisp santri diupdate.
     */
    protected function updateRegistrantNISP(array $request_data, $student)
    {
        $registrant = Registrant::firstWhere('nis', $student->nis);

        if ($request_data['nis'] != $student->nis && $registrant) {
            $registrant->nis = $request_data['nis'];
            $registrant->save();
        }
    }

    /**
     * Cek apakah siswa yang diganti jenjangnya
     * sudah memiliki riwayat kbm
     *
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    protected function checkLevelUpdate($request, $student)
    {
        if ($student->grade_notes != 'pendaftaran' && $request->level_id != $student->level_id) {
            throw new HttpException(500, 'level-failed');
        }
    }

    /**
     * Mengupdate kelas jika ganti jenjang
     *
     */
    protected function updateGrade($request, $student_grade)
    {
        if ($request->level_id != $student_grade->level_id) {
            $grades = Grade::where('level_id', $request->level_id)->pluck('label')->toArray();
            $lowestGrade = min(
                !empty($grades) ? $grades : [1]
            );

            $student_grade->update([
                'grade' => $lowestGrade
            ]);
        }
    }

    /**
     * Mengupload gambar dan mengembalikan path gambar dalam bentuk array.
     */
    protected function getAttachmentData(Request $request)
    {
        return [
            'attach_certificate' => $this->uploadFile($request->attach_certificate),
            'attach_photo' => $this->uploadFile($request->attach_photo),
            'attach_family_card' => $this->uploadFile($request->attach_family_card),
            'attach_ksp' => $this->uploadFile($request->attach_ksp),
            'attach_kip' => $this->uploadFile($request->attach_kip),
            'attach_report_card' => $this->uploadFile($request->attach_report_card),
            'attach_birth_certificate' => $this->uploadFile($request->attach_birth_certificate)
        ];
    }

    /**
     * Mengupdate data akun santri
     *
     */
    protected function updateStudentAccount(UpdateRequest $request, StudentGrade $student_grade)
    {
        $student_grade->student->update(Arr::only($request->validated(), ['nis', 'email', 'is_blocked', 'academic_year_id']));

        if ($request->filled('password')) {
            $student_grade->student->update(['password' => Hash::make($request->password)]);
        }
    }

    /**
     * Mengupdate data riwayat penyakit
     *
     *
     */
    protected function updateDiseaseHistory(StudentGrade $student_grade, array $disease_names, array $disease_status)
    {
        $student_grade->deleteDiseaseHistories();

        foreach (Arr::wrap($disease_names) as $key => $disease_name) {
            if (empty($disease_name) && empty($disease_status[$key])) {
                continue;
            }

            DiseaseHistory::create([
                'society_id' => $student_grade->id,
                'society' => 'student',
                'disease_name' => $disease_name,
                'disease_status' => $disease_status[$key]
            ]);
        }
    }

    /**
     * Menduplikasi data siswa ke kelas selanjutnya.
     */
    public function nextGrades(Request $request)
    {
        try {
            $fail = 0;
            $academic_year_fail = 0;

            foreach ($request->id as $key => $id) {
                $student = StudentGrade::where([
                    'id' => $id,
                ])->first();

                if (!StudentService::hasNextAcademicYear($student->current_academic_year)) {
                    $academic_year_fail++;
                    continue;
                }

                if ($student->grade_status === 'inactive') {
                    $fail++;
                    continue;
                }

                $grades = Grade::orderBy('label', 'asc')->pluck('label')->toArray();
                $next_grade = $student->grade;

                foreach ($grades as $index => $grade) {
                    if ($grade > $next_grade) {
                        $next_grade = $grade;
                        break;
                    }
                }

                $replicate_student = $student->replicate();
                $replicate_student->save();

                $replicate_student->update([
                    'grade_note' => 'kenaikan kelas',
                    'grade' => $next_grade,
                    'level_id' => Grade::with('level')->where('label', $next_grade)->first()->level->id,
                    'current_academic_year' => StudentService::nextAcademicYear($replicate_student->current_academic_year)
                ]);

                foreach ($student->diseaseHistories() as $index => $disease_history) {
                    $replicate_disease = $disease_history->replicate(['society_id']);
                    $replicate_disease->society_id = $replicate_student->id;
                    $replicate_disease->save();
                }

                $student->update([
                    'grade_status' => 'inactive',
                    'grade_note' => 'naik kelas',
                    'prev_grade_note' => $student->grade_note
                ]);
            }

            if ($academic_year_fail === count($request->id)) {
                throw new HttpException(500, 'Academic year not found');
            }

            if ($fail === count($request->id)) {
                throw new HttpException(500, 'Semua aksi gagal');
            }

            return response()->json(['message' => Lang::get('admin.update-success')]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());

            if ($th->getMessage() == 'Academic year not found') {
                return response()->json(['message' => 'Belum ada tahun ajaran diatasnya.<br> Silakan buat tahun ajaran baru di<br> master tahun ajaran'], 500);
            }

            if ($th->getMessage() == 'Semua aksi gagal') {
                return response()->json(['message' => $th->getMessage()], 500);
            }

            return response()->json(['message' => Lang::get('admin.update-failed')], 500);
        }
    }

    /**
     * Mengupdate status kbm siswa saat tinggal kelas.
     */
    public function stayGrades(Request $request)
    {
        try {
            $fail = 0;
            $academic_year_fail = 0;

            foreach ($request->id as $key => $id) {
                $student = StudentGrade::find($id);

                if (!StudentService::hasNextAcademicYear($student->current_academic_year)) {
                    $academic_year_fail++;
                    continue;
                }

                if (
                    $student->grade_note === 'tinggal kelas' ||
                    $student->grade_status === 'inactive'
                ) {
                    $fail++;
                    continue;
                }

                $replicate_student = $student->replicate();
                $replicate_student->save();

                $replicate_student->update([
                    'grade_status'          => 'active',
                    'grade_note'            => 'tinggal kelas',
                    'prev_grade_note'       => $student->grade_note,
                    'current_academic_year' => StudentService::nextAcademicYear($student->current_academic_year)
                ]);

                foreach ($student->diseaseHistories() as $index => $disease_history) {
                    $replicate_disease = $disease_history->replicate(['society_id']);
                    $replicate_disease->society_id = $replicate_student->id;
                    $replicate_disease->save();
                }

                $student->update([
                    'grade_status'          => 'inactive',
                    'grade_note'            => 'tinggal kelas',
                    'prev_grade_note'       => $student->grade_note
                ]);
            }

            if ($academic_year_fail === count($request->id)) {
                throw new HttpException(500, 'Academic year not found');
            }

            if ($fail === count($request->id)) {
                throw new HttpException(500, 'Semua aksi gagal');
            }

            return response()->json(['message' => Lang::get('admin.update-success')]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());

            if ($th->getMessage() == 'Academic year not found') {
                return response()->json(['message' => 'Belum ada tahun ajaran diatasnya.<br> Silakan buat tahun ajaran baru di<br> master tahun ajaran'], 500);
            }

            if ($th->getMessage() == 'Semua aksi gagal') {
                return response()->json(['message' => $th->getMessage()], 500);
            }

            return response()->json(['message' => Lang::get('admin.update-failed')], 500);
        }
    }

    /**
     * Mengupdate status kbm siswa saat lulus.
     */
    public function graduate(Request $request)
    {
        try {
            $fail = 0;

            foreach ($request->id as $key => $id) {
                $student_grade = StudentGrade::find($id);
                if (
                    $student_grade->grade_note === 'keluar' ||
                    $student_grade->grade_status === 'inactive'
                ) {
                    $fail++;
                    continue;
                }

                $student_grade->update([
                    'grade_status' => 'inactive',
                    'grade_note' => 'lulus',
                    'prev_grade_note' => $student_grade->grade_note
                ]);

                $student_grade->student->update([
                    'is_blocked' => 1,
                    'student_status' => 'inactive'
                ]);

                $this->createAlumni($student_grade);
            }

            if ($fail === count($request->id)) {
                throw new HttpException(500, 'Semua aksi gagal');
            }

            return response()->json(['message' => Lang::get('admin.update-success')]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());

            if ($th->getMessage() == 'Semua aksi gagal') {
                return response()->json(['message' => $th->getMessage()], 500);
            }

            return response()->json(['message' => Lang::get('admin.update-failed')], 500);
        }
    }

    /**
     * Membuat data alumni jika santri lulus
     */
    protected function createAlumni(StudentGrade $student_grade)
    {
        $student_data_grade = Alumni::where('student_id', $student_grade->id);
        if ($student_data_grade->exists()) { // mencegah duplikasi, cek apakah data siswa sudah memiliki data alumni
            return false;
        }

        $filteredStudent = array_intersect_key(
            $student_grade->toArray(),
            collect(array_flip(Schema::getColumnListing((new Alumni)->getTable())))->except(['id', 'student_id'])->toArray()
        );

        $alumni = Alumni::create($filteredStudent + [
            'student_id'       => $student_grade->id,
            'nis'              => $student_grade->student->nis,
            'academic_year_id' => $student_grade->student->academic_year_id,
            'alumni_email'     => $student_grade->student->email,
            'graduate_at'      => now(),
            'graduate_year'    => now()->setYear(explode("/", $student_grade->current_academic_year)[1])
        ]);

        foreach ($student_grade->diseaseHistories() as $key => $disease_history) {
            DiseaseHistory::create([
                'society_id'     => $alumni->id,
                'society'        => 'alumni',
                'disease_name'   => $disease_history->disease_name,
                'disease_status' => $disease_history->disease_status
            ]);
        }
    }

    /**
     * Mengupdate status kbm siswa saat dropout.
     */
    public function dropout(Request $request)
    {
        $request->validate([
            'dropout_note' => 'sometimes|required|string'
        ], [], [
            'dropout_note' => 'alasan dikeluarkan'
        ]);

        try {
            foreach ($request->id as $key => $id) {
                $student_grade = StudentGrade::with('student')->find($id);
                $student_grade->update([
                    'grade_status' => 'inactive',
                    'grade_note' => 'keluar',
                    'dropout_note' => $request->dropout_note
                ]);

                $student_grade->student->update([
                    'student_status' => 'inactive',
                    'is_blocked' => 1
                ]);

                $this->deleteUnpaidInvoice($student_grade->student->id);
            }

            return response()->json(['message' => Lang::get('admin.update-success')]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => Lang::get('admin.update-failed')], 500);
        }
    }

    /**
     * Menghapus invoice yang belum dibayar
     */
    protected function deleteUnpaidInvoice($student_grade_id)
    {
        $invoice_id = StudentInvoice::where('student_grade_id', $student_grade_id)->where('status', 'unpaid')->whereDate('due_date', '>', now())->pluck('id')->toArray();
        StudentInvoice::destroy($invoice_id);
    }

    /**
     * Menghapus kesanggupan
     */
    protected function deleteCapability($student_grade_id)
    {
        $capability_id = StudentCapability::where('student_grade_id', $student_grade_id)->pluck('id')->toArray();
        StudentCapability::destroy($capability_id);
    }

    /**
     * Menghapus alumni
     *
     * Jika santri telah lulus dan data alumni telah dibuat
     * kemudian admin mengganti kbm note siswa ke tinggal kelas / dropout
     * maka data alumni santri yang bersangkutan akan di hapus.
     *
     */
    protected function deleteAlumni($student_id)
    {
        $alumni = Alumni::where('student_id', $student_id);
        if ($alumni->exists()) {
            $alumni->delete();
        }
    }

    /**
     * download data santri
     */
    public function download(AcademicYear $academic_year, $grade, $level_id)
    {
        if (
            StudentGrade::query()
            ->where('current_academic_year', $academic_year->year)
            ->where([
                'grade' => $grade,
                'level_id' => $level_id
            ])
            ->latest()
            ->count() == 0
        ) {
            return redirect()->route('student.grades', $academic_year->id);
        }

        return Excel::download(new StudentExport($academic_year, $grade, $level_id), 'Hasil export data santri.xlsx');
    }

    /**
     * Update jurusan siswa
     */
    public function updateMajor(Request $request)
    {
        try {
            foreach ($request->id as $key => $id) {
                $student = StudentGrade::find($id);
                $student->update([
                    'major_name' => $request->major,
                ]);
            }

            return response()->json(['message' => Lang::get('admin.update-success')]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => Lang::get('admin.update-failed')], 500);
        }
    }

    /**
     * Update subkelas siswa
     */
    public function updateSubGrade(Request $request)
    {
        try {
            foreach ($request->id as $key => $id) {
                $student_grade = StudentGrade::find($id);
                $student_grade->update([
                    'sub_grade' => $request->sub_grade,
                ]);
            }

            return response()->json(['message' => Lang::get('admin.update-success')]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => Lang::get('admin.update-failed')], 500);
        }
    }

    /**
     * Update status akun siswa
     */
    public function updateStatus(Request $request)
    {
        try {
            foreach ($request->id as $key => $id) {
                $student_grade = StudentGrade::find($id);
                $student_grade->student->update([
                    'is_blocked' => $request->is_blocked,
                ]);
            }

            return response()->json(['message' => Lang::get('admin.update-success')]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => Lang::get('admin.update-failed')], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StudentGrade $student_grade)
    {
        try {
            if ($student_grade->grade_status === 'inactive') {
                throw new HttpException(500, 'Siswa tidak aktif');
            }

            $this->updateKbmNote($student_grade->student->nis, $student_grade->grade);

            $student_grade->delete();

            $this->deleteUnpaidInvoice($student_grade->id);
            $this->deleteCapability($student_grade->id);

            return response()->json([
                'message' => Lang::get('admin.delete-success')
            ]);
        } catch (\Throwable $th) {
            Log::info($th);

            return response()->json([
                'message' => Lang::get('admin.delete-failed')
            ], 500);
        }
    }

    /**
     * Mengupdate status kbm di kelas sebelumnya
     */
    protected function updateKbmNote($nis, $grade)
    {
        $grades = Grade::orderBy('label', 'desc')->pluck('label')->toArray();
        $prev_grade = $grade;

        foreach ($grades as $index => $loop_grade) {
            if ($loop_grade < $prev_grade) {
                $prev_grade = $loop_grade;
                break;
            }
        }

        $current_grade_student =  StudentGrade::whereHas('student', function ($query) use ($nis) {
            $query->where('nis', $nis);
        })
            ->where([
                'grade_status' => 'active',
                'grade'        => $grade,
            ])->first();

        $lower_grade_student = StudentGrade::whereHas('student', function ($query) use ($nis) {
            $query->where('nis', $nis);
        })
            ->where([
                'grade' => $prev_grade,
            ])->first();

        if ($lower_grade_student && $current_grade_student->grade_note != 'tinggal kelas') {
            $lower_grade_student->update([
                'grade_status' => 'active',
                'grade_note' => $lower_grade_student->prev_grade_note,
            ]);

            if ($current_grade_student->grade_note === 'keluar') {
                $lower_grade_student->student->update([
                    'is_blocked' => 0
                ]);
            }
        }

        if ($current_grade_student->grade_note == 'tinggal kelas') {
            $prev_year_student = StudentGrade::whereHas('student', function ($query) use ($nis) {
                $query->where('nis', $nis);
            })->where([
                'grade_status'          => 'inactive',
                'current_academic_year' => AcademicYearService::getPreviousAcademicYear($current_grade_student->current_academic_year)
            ])->first();

            $prev_year_student->update([
                'grade_status' => 'active',
                'grade_note' => $prev_year_student->prev_grade_note,
            ]);
        }
    }

    /**
     * Menghapus siswa berdasarkan id tahun ajaran
     */
    public function deleteStudentByAcademicYear(AcademicYear $academic_year)
    {
        try {
            $academic_year->delete();

            return response()->json([
                'message' => Lang::get('admin.delete-success')
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());

            return response()->json([
                'message' => Lang::get('admin.delete-failed')
            ], 500);
        }
    }

    /**
     * Menghapus siswa berdasarkan kelas
     */
    public function deleteStudentByGrade(AcademicYear $academic_year, $grade)
    {
        try {
            $student_grades = StudentGrade::query()
                ->where('current_academic_year', $academic_year->year)
                ->where([
                    'grade' => $grade,
                    'grade_status' => 'active'
                ]);

            $fail = 0;

            foreach ($student_grades->get() as $key => $student_grade) {
                if ($student_grade->grade_status === 'inactive' && $student_grade->grade_note != 'keluar') {
                    $fail++;
                    continue;
                }

                $this->updateKbmNote($student_grade->student->nis, $student_grade->grade);

                $this->deleteUnpaidInvoice($student_grade->student->id);
            }

            if ($fail === $student_grades->count()) {
                throw new HttpException(500, 'Semua aksi gagal');
            }

            StudentGrade::destroy($student_grades->pluck('id'));

            return response()->json([
                'message' => Lang::get('admin.delete-success')
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());

            return response()->json([
                'message' => Lang::get('admin.delete-failed')
            ], 500);
        }
    }

    /**
     * Mencetak data santri
     */
    public function print(StudentGrade $student_grade)
    {
        $setting_forms = SettingForm::all();

        return view('print.student', [
            'student' => $student_grade,
            'setting_school' => SettingSchool::first(),
            'setting_forms' => $setting_forms,
            'alphabet' => SettingFormService::printAlphabetIcon($setting_forms)
        ]);
    }
}
