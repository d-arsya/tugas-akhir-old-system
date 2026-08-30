<?php

namespace App\Http\Controllers;

use App\Exports\AlumniExport;
use App\Exports\AlumniImportTemplate;
use App\Http\Requests\Alumni\AlumniRequest;
use App\Http\Services\AcademicYearService;
use App\Http\Services\AlumniService;
use App\Http\Services\SettingFormService;
use App\Http\Services\StudentService;
use App\Http\Traits\DealingWithSession;
use App\Http\Traits\UploadTraits;
use App\Imports\AlumniImport;
use App\Models\AcademicYear;
use App\Models\Alumni;
use App\Models\DiseaseHistory;
use App\Models\District;
use App\Models\Level;
use App\Models\Major;
use App\Models\Province;
use App\Models\Regency;
use App\Models\SettingForm;
use App\Models\SettingSchool;
use App\Models\Student;
use App\Models\StudentGrade;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class AlumniController extends Controller
{
    use DealingWithSession, UploadTraits;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('alumni.index', [
            'setting_forms' => SettingForm::all(),
        ]);
    }

    /**
     * List tahun ajaran.
     *
     * @return \Illuminate\Http\Response
     */
public function list()
{
    $alumnis = Alumni::select(
        DB::raw("EXTRACT(YEAR FROM graduate_year)::int as graduate_year")
    )
    ->groupBy(DB::raw("EXTRACT(YEAR FROM graduate_year)"))
    ->orderBy(DB::raw("EXTRACT(YEAR FROM graduate_year)"), 'desc')
    ->get();

    $no = 0;
    $data = [];

    foreach ($alumnis as $alumni) {
        $alumni_count = Alumni::whereYear('graduate_year', $alumni->graduate_year)
            ->whereHas('academicYear', function ($query) {
                $query->where('id', '!=', 1);
            })
            ->get();

        $delete_url = route(
            'alumni.destroyByGraduationYear',
            $alumni->graduate_year
        );

        $edit_url = route(
            'alumni',
            $alumni->graduate_year
        );

        $no++;

        $row = [];
        $row[] = $no;
        $row[] = $alumni->graduate_year;
        $row[] = $alumni_count->count();
        $row[] = $alumni_count->where('gender', 'male')->count();
        $row[] = $alumni_count->where('gender', 'female')->count();
        $row[] = AlumniService::getAction(
            $alumni->graduate_year,
            $edit_url,
            $delete_url
        );

        $data[] = $row;
    }

    return response()->json([
        'data' => $data,
    ]);
}

    public function listArchive()
    {
        $alumnis = Alumni::whereHas('academicYear', function ($query) {
            $query->where('id', 1);
        })->get();

        $no = 0;
        $data = [];
        foreach ($alumnis as $key => $alumni) {
            $delete_url = route('alumni.destroy', $alumni->id);
            $edit_url = route('alumni.edit', $alumni->id);

            $no++;
            $row = [];
            $row[] = $no;
            $row[] = StudentService::dbPhoto($alumni->attach_photo);
            $row[] = $alumni->fullname;
            $row[] = $alumni->alumni_phone;
            $row[] = getProvinceName($alumni->alumni_province_id);
            $row[] = getRegencyName($alumni->alumni_regency_id);
            $row[] = $alumni->alumni_talent;
            $row[] = AcademicYearService::getAction($alumni, $edit_url, $delete_url);
            $data[] = $row;
        }

        return response()->json([
            'data' => $data,
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function graduationYear()
    {
        return view('alumni.alumni', [
            'provinces' => Province::all(),
            'setting_forms' => SettingForm::all(),
        ]);
    }

    /**
     * List alumni bedasarkan tahun ajaran.
     *
     * @return \Illuminate\Http\Response
     */
    public function listByYear(Request $request)
    {
        $alumnis = Alumni::whereYear('graduate_year', $request->graduation_year)->whereHas('academicYear', function ($query) {
            $query->where('id', '!=', 1);
        })->get();

        $no = 0;
        $data = [];
        foreach ($alumnis as $key => $alumni) {
            $delete_url = route('alumni.destroy', $alumni->id);
            $edit_url = route('alumni.edit', $alumni->id);

            $no++;
            $row = [];
            $row[] = $no;
            $row[] = StudentService::dbPhoto($alumni->attach_photo);
            $row[] = $alumni->fullname;
            $row[] = $alumni->alumni_phone;
            $row[] = getProvinceName($alumni->alumni_province_id);
            $row[] = getRegencyName($alumni->alumni_regency_id);
            $row[] = $alumni->alumni_talent;
            $row[] = AcademicYearService::getAction($alumni, $edit_url, $delete_url);
            $data[] = $row;
        }

        return response()->json([
            'data' => $data,
        ]);
    }

    /**
     * Mendownload template import registrant
     *
     * @return \Illuminate\Http\Response
     */
    public function exportTemplate()
    {
        // return view('export.alumni-import-template', [
        //     'setting_forms' => SettingForm::all()
        // ]);

        return Excel::download(new AlumniImportTemplate(), 'Template import alumni.xlsx');
    }

    /**
     * Menampilkan halaman import alumni
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function showImportPage(Alumni $alumni)
    {
        return view('alumni.import.index', compact('alumni'));
    }

    /**
     * Import data Alumni
     *
     * @param  mixed  $graduation_year
     * @return \Illuminate\Http\Response
     */
    public function import($graduation_year, Request $request)
    {
        $request->validate(['file' => 'required|file|min:4'], [], ['file' => 'pilih file']);

        try {
            $alumni_import = new AlumniImport($graduation_year);
            Excel::import($alumni_import, $request->file);

            session()->forget($graduation_year.'-alumni-failed-data');

            $row_count = $alumni_import->getRowCount();

            if ($row_count === 0) {
                return response()->json([
                    'empty' => 1,
                    'message' => Lang::get('admin.import-empty'),
                ], 500);
            }

            $fail_count = 0;
            $failed_data = [];
            $setting_forms = SettingForm::all();
            $row_failure = 0;

            foreach ($alumni_import->failures() as $failure) {
                if ($row_failure === $failure->row()) {
                    continue;
                } else {
                    $row_failure = $failure->row();
                }

                $fail_count++;
                $failed_data[] = collect($failure->values())->only(
                    getInputStatus($setting_forms, 1) ? Str::slug(getInputLabel($setting_forms, 1), '_') : 'no', 'email_alumni'
                )->toArray();
            }

            if ($fail_count === 0) {
                return response()->json([
                    'message' => Lang::get('admin.import-success', ['society' => 'pendaftar']),
                    'redirect' => route('alumni', $graduation_year),
                ]);
            }

            if ($fail_count < $alumni_import->getRowCount()) {
                session([$graduation_year.'-alumni-failed-data' => $failed_data]);

                return response()->json([
                    'partial' => 1,
                    'redirect' => route('alumni', $graduation_year),
                ]);
            }

            return response()->json(['message' => Lang::get('admin.import-failed')], 500);
        } catch (\Throwable $th) {
            Log::info($th);

            return response()->json(['message' => Lang::get('admin.import-failed')], 500);
        }
    }

    /**
     * Download data alumni
     *
     * @param  mixed  $graduation_year
     * @return void
     */
    public function download($graduation_year)
    {
        return Excel::download(new AlumniExport($graduation_year), 'Hasil export data alumni.xlsx');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Alumni $alumni)
    {
        return view('alumni.edit', [
            'alumni' => $alumni,
            'provinces' => Province::all(),
            'alumni_regencies' => Regency::where('province_id', $alumni->alumni_province_id)->get(),
            'alumni_districts' => District::where('regency_id', $alumni->alumni_regency_id)->get(),
            'regencies' => Regency::where('province_id', $alumni->province_id)->get(),
            'districts' => District::where('regency_id', $alumni->regency_id)->get(),
            'school_regencies' => Regency::where('province_id', $alumni->school_province_id)->get(),
            'school_districts' => District::where('regency_id', $alumni->school_regency_id)->get(),
            'family_regencies' => Regency::where('province_id', $alumni->family_province_id)->get(),
            'family_districts' => District::where('regency_id', $alumni->family_regency_id)->get(),
            'guardian_regencies' => Regency::where('province_id', $alumni->guardian_province_id)->get(),
            'guardian_districts' => District::where('regency_id', $alumni->guardian_regency_id)->get(),
            'academic_years' => AcademicYear::orderBy('year', 'desc')->get(),
            'majors' => optional(Level::find($alumni->level_id))->majors ?? collect([new Major()]),
            'setting_forms' => SettingForm::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function update(AlumniRequest $request, Alumni $alumni)
    {
        try {
            $all_data = array_merge(collect($request->validated())->except([
                'disease_name', 'disease_status',
            ])->toArray(), array_filter($this->getAttachmentData($request)), [
                'date_of_birth' => $request->has('date_of_birth') ? formatDate($request->date_of_birth, 'Y-m-d') : $alumni->date_of_birth,
            ]);

            $alumni->update($all_data);

            $this->updateDiseaseHistory($alumni, $request->input('disease_name', []), $request->input('disease_status', []));

            return response()->json([
                'message' => Lang::get('admin.update-success'),
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());

            return response()->json([
                'message' => Lang::get('admin.update-failed'),
            ], 500);
        }
    }

    /**
     * Mengupdate data riwayat penyakit
     *
     *
     * @return void|null
     */
    protected function updateDiseaseHistory(Alumni $alumni, array $disease_names, array $disease_status)
    {
        $alumni->deleteDiseaseHistories();

        foreach (Arr::wrap($disease_names) as $key => $disease_name) {
            if (empty($disease_name) && empty($disease_status[$key])) {
                continue;
            }

            DiseaseHistory::create([
                'society_id' => $alumni->id,
                'society' => 'alumni',
                'disease_name' => $disease_name,
                'disease_status' => $disease_status[$key],
            ]);
        }
    }

    /**
     * Mengupload gambar dan mengembalikan path gambar dalam bentuk array.
     *
     *
     * @return array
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
            'attach_birth_certificate' => $this->uploadFile($request->attach_birth_certificate),
        ];
    }

    /**
     * Print data alumni
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function print(Alumni $alumni)
    {
        $setting_forms = SettingForm::all();

        return view('print.alumni', [
            'alumni' => $alumni,
            'setting_school' => SettingSchool::first(),
            'setting_forms' => $setting_forms,
            'alphabet' => SettingFormService::printAlphabetIcon($setting_forms, true),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy(Alumni $alumni)
    {
        try {
            $student = StudentGrade::find($alumni->student_id);
            if ($student) {
                $student->update([
                    'grade_status' => 'active',
                    'grade_note' => $student->prev_grade_note,
                ]);

                $student->student->update([
                    'is_blocked' => 0,
                ]);
            }

            $alumni->delete();

            return response()->json([
                'message' => Lang::get('admin.delete-success'),
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());

            return response()->json([
                'message' => Lang::get('admin.delete-failed'),
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function destroyByGraduationYear(Request $request)
    {
        try {
            $alumnis = Alumni::whereYear('graduate_year', $request->graduation_year)->get();

            $students = Student::whereIn('id', $alumnis->pluck('student_id')->toArray())->get();
            foreach ($students as $index => $student) {
                $student->update([
                    'grade_status' => 'active',
                    'grade_note' => $student->prev_grade_note,
                ]);

                $student->studentAccount->update([
                    'is_blocked' => 0,
                ]);
            }

            Alumni::destroy($alumnis->pluck('id')->toArray());

            return response()->json([
                'message' => Lang::get('admin.delete-success'),
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());

            return response()->json([
                'message' => Lang::get('admin.delete-failed'),
            ], 500);
        }
    }

    /**
     * Menghapus session data yang gagal
     *
     * @param  string  $graduation_year
     * @return void
     */
    public function deleteSessionFailedData($graduation_year)
    {
        $this->deleteSession($graduation_year.'-alumni-failed-data');
    }
}
