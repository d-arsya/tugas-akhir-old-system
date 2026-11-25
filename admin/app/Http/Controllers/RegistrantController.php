<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Level;
use App\Models\Regency;
use App\Models\Student;
use App\Models\District;
use App\Models\Province;
use App\Models\Registrant;
use App\Models\SettingForm;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Models\AcademicYear;
use App\Models\StudentGrade;
use Illuminate\Http\Request;
use App\Models\SettingSchool;
use App\Models\DiseaseHistory;
use App\Http\Traits\UUIDTraits;
use App\Exports\RegistrantExport;
use App\Http\Traits\UploadTraits;
use App\Models\LevelAcademicYear;
use App\Imports\RegistrantsImport;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Lang;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Services\StudentService;
use App\Http\Traits\DealingWithSession;
use App\Http\Services\RegistrantService;
use App\Exports\RegistrantImportTemplate;
use App\Http\Services\SettingFormService;
use App\Http\Services\AcademicYearService;
use App\Http\Requests\Register\UpdateRequest;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\Register\StatusDataRequest;

class RegistrantController extends Controller
{
    use UploadTraits, UUIDTraits, DealingWithSession;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('registrant.index');
    }

    /**
     * List tahun ajaran
     *
     * @return \Illuminate\Http\Response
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
            $editUrl = route('registrant.showAcademicYear', ['academic_year' => $academic_year->id]);
            $deleteUrl = route('academic-year.destroy', ['academic_year' => $academic_year->id]);

            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $academic_year->year;
            $row[] = $academic_year->registrants->count() . " Peserta";
            $row[] = $academic_year->registrants->where('registration_path', 'reguler')->count() . " Peserta";
            $row[] = $academic_year->registrants->where('registration_path', 'indent')->count() . " Peserta";
            $row[] = $academic_year->registrants->where('approval_status', 'approve')->count() . " Peserta";
            $row[] = $academic_year->registrants->where('approval_status', 'reject')->count() . " Peserta";
            $row[] = AcademicYearService::getStatus($academic_year);
            $row[] = StudentService::editButton($editUrl);
            $data[] = $row;
        }

        return response()->json([
            'data' => $data
        ]);
    }

    /**
     * Download data pendaftar
     *
     * @return \Illuminate\Http\Response
     */
    public function download(AcademicYear $academic_year, $approval_status = null)
    {
        return Excel::download(new RegistrantExport($academic_year, $approval_status), 'Data PSB tahun ' . sanitizeFileName($academic_year->year) . '.xlsx');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AcademicYear  $academic_year
     * @return \Illuminate\Http\Response
     */
    public function showAcademicYear(AcademicYear $academic_year)
    {
        return view('registrant.registrant', [
            'academic_year'             => $academic_year,
            'registrant_count'          => $academic_year->registrants->count(),
            'new_registrant_count'      => $academic_year->load(['registrants' => function ($query) {
                $query
                    ->whereNull('approval_status')
                    ->orWhere('approval_status', 'wait')
                    ->orWhere('approval_status', 'reserve')
                    ->count();
            }])
                ->registrants
                ->count(),
            'approve_registrant_count'  => $academic_year->registrants()->where('approval_status', 'approve')->count(),
            'reject_registrant_count'   => $academic_year->registrants()->where('approval_status', 'reject')->count(),
            'levels'                    => Level::where('status', 'show')->get(),
            'setting_forms'             => SettingForm::all()
        ]);
    }

    /**
     * Mendownload template import registrant
     *
     * @return \Illuminate\Http\Response
     */
    function exportTemplate()
    {
        // return view('export.registrant-import-template', [
        //     'setting_forms' => SettingForm::all()
        // ]);

        return Excel::download(new RegistrantImportTemplate(), 'Template import pendaftar.xlsx');
    }

    /**
     * @return \Illuminate\Contracts\View\View
     */
    public function importTemplate()
    {
        return view('export.registrant-import-template', [
            'setting_forms' => SettingForm::all()
        ]);
    }

    /**
     * Menampilkan halaman import pendaftar
     *
     * @param  \App\Models\AcademicYear $academic_year
     * @return \Illuminate\View\View
     */
    public function showImportPage(AcademicYear $academic_year)
    {
        return view('registrant.import.index', compact('academic_year'));
    }

    /**
     * import data pendaftar
     *
     * @param  \App\Models\AcademicYear $academic_year
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function import(AcademicYear $academic_year, Request $request)
    {
        $request->validate(['file' => 'required|file|max:4096'], [], ['file' => 'pilih file']);

        try {
            ini_set('max_execution_time', '0');
            $registrant_import = new RegistrantsImport($academic_year);
            Excel::import($registrant_import, $request->file);

            Log::info(round(memory_get_peak_usage() / 1024) . 'KB');

            session()->forget($academic_year->id . '-failed-data');

            $row_count = $registrant_import->getRowCount();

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

            foreach ($registrant_import->failures() as $failure) {
                Log::info($failure);
                if (in_array($failure->row(), $row_failure)) {
                    continue;
                } else {
                    array_push($row_failure, $failure->row());
                }

                $fail_count++;
                $failed_data[] = collect($failure->values())->only(
                    getInputStatus($setting_forms, 1) ? Str::slug(getInputLabel($setting_forms, 1), '_') : 'no', 'email'
                )->toArray();
            }

            if ($fail_count === 0) {
                return response()->json([
                    'message' => Lang::get('admin.import-success', ['society' => 'pendaftar']),
                    'redirect' => route('registrant.showAcademicYear', $academic_year->id)
                ]);
            }

            if ($fail_count != $registrant_import->getRowCount()) {
                session([$academic_year->id . '-failed-data' => $failed_data]);
                return response()->json([
                    'partial' => 1,
                    'redirect' => route('registrant.showAcademicYear', $academic_year->id)
                ]);
            }

            return response()->json(['message' => Lang::get('admin.import-failed')], 500);
        } catch (\Throwable $th) {
            Log::info($th);
            return response()->json(['message' => Lang::get('admin.import-failed')], 500);
        }
    }

    /**
     * Mengambil list PSB baru
     *
     * @param  \App\Models\AcademicYear $academic_year
     * @return \Illuminate\Http\Response
     */
    public function getNewRegistrantList(AcademicYear $academic_year)
    {
        $registrants = $academic_year->load(['registrants' => function ($query) {
            $query
                ->whereNull('approval_status')
                ->orWhere('approval_status', 'wait')
                ->orWhere('approval_status', 'reserve')
                ->latest();
        }])->registrants;

        $no = 0;
        $data = array();
        foreach ($registrants as $index => $registrant) {
            $editUrl = route('registrant.edit', [
                'registrant' => $registrant->id
            ]);
            $deleteUrl = route('registrant.destroy', [
                'registrant' => $registrant->id,
            ]);

            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $registrant->registrant_id;
            $row[] = $registrant->fullname;
            $row[] = $registrant->school_name;
            $row[] = $registrant->level->name;
            $row[] = RegistrantService::datatableDate($registrant->created_at, 'Y-m-d H:i:s', 'd-m-Y, H:i');
            $row[] = Str::title($registrant->registration_path);
            $row[] = RegistrantService::progressLabel($registrant);
            $row[] = RegistrantService::getAction($registrant, $editUrl, $deleteUrl, 'new');
            $data[] = $row;
        }

        return response()->json([
            'data' => $data
        ]);
    }

    /**
     * Mengambil list PSB diterima
     *
     * @param  \App\Models\AcademicYear $academic_year
     * @return \Illuminate\Http\Response
     */
    public function getApprovedRegistrantList(AcademicYear $academic_year)
    {
        $registrants = $academic_year->registrants->where('approval_status', 'approve');

        $no = 0;
        $data = array();
        foreach ($registrants as $index => $registrant) {
            $editUrl = route('registrant.edit', [
                'registrant' => $registrant->id
            ]);
            $deleteUrl = route('registrant.destroy', [
                'registrant' => $registrant->id,
            ]);

            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $registrant->registrant_id;
            $row[] = $registrant->fullname;
            $row[] = $registrant->nis;
            $row[] = $registrant->school_name;
            $row[] = $registrant->level->name;
            $row[] = RegistrantService::datatableDate($registrant->created_at, 'Y-m-d H:i:s', 'd-m-Y, H:i');
            $row[] = Str::title($registrant->registration_path);
            $row[] = RegistrantService::getAction($registrant, $editUrl, $deleteUrl, 'approve');
            $data[] = $row;
        }

        return response()->json([
            'data' => $data
        ]);
    }

    /**
     * Mengambil list PSB tidak diterima
     *
     * @param  \App\Models\AcademicYear $academic_year
     * @return \Illuminate\Http\Response
     */
    public function getRejectedRegistrantList(AcademicYear $academic_year)
    {
        $registrants = $academic_year->registrants->where('approval_status', 'reject');

        $no = 0;
        $data = array();
        foreach ($registrants as $index => $registrant) {
            $editUrl = route('registrant.edit', [
                'registrant' => $registrant->id
            ]);
            $deleteUrl = route('registrant.destroy', [
                'registrant' => $registrant->id,
            ]);

            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $registrant->registrant_id;
            $row[] = $registrant->fullname;
            $row[] = $registrant->school_name;
            $row[] = $registrant->level->name;
            $row[] = RegistrantService::datatableDate($registrant->created_at, 'Y-m-d H:i:s', 'd-m-Y, H:i');
            $row[] = Str::title($registrant->registration_path);
            $row[] = RegistrantService::datatableDate($registrant->updated_at, 'Y-m-d H:i:s', 'd-m-Y, H:i');
            $row[] = RegistrantService::getAction($registrant, $editUrl, $deleteUrl, 'reject');
            $data[] = $row;
        }

        return response()->json([
            'data' => $data
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Registrant  $registrant
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function edit(Registrant $registrant)
    {
        return view('registrant.edit', [
            'registrant' => $registrant,
            'provinces' => Province::all(),
            'regencies' => Regency::where('province_id', $registrant->province_id)->get(),
            'districts' => District::where('regency_id', $registrant->regency_id)->get(),
            'school_regencies' => Regency::where('province_id', $registrant->school_province_id)->get(),
            'school_districts' => District::where('regency_id', $registrant->school_regency_id)->get(),
            'family_regencies' => Regency::where('province_id', $registrant->family_province_id)->get(),
            'family_districts' => District::where('regency_id', $registrant->family_regency_id)->get(),
            'guardian_regencies' => Regency::where('province_id', $registrant->guardian_province_id)->get(),
            'guardian_districts' => District::where('regency_id', $registrant->guardian_regency_id)->get(),
            'levels' => Level::latest()->get(),
            'setting_forms' => SettingForm::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\Register\UpdateRequest  $request
     * @param  \App\Models\Registrant  $registrant
     *
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Registrant $registrant)
    {
        try {
            $all_data = array_merge(collect($request->validated())->except([
                'disease_name', 'disease_status', 'email', 'password', 'password_confirmation',
            ])->toArray(), array_filter($this->getAttachmentData($request)), [
                'date_of_birth' => $request->has('date_of_birth') ? formatDate($request->date_of_birth, 'Y-m-d') : $registrant->date_of_birth,
            ]);

            $registrant->update($all_data);

            $this->updateDiseaseHistory($registrant, $request->input('disease_name', []), $request->input('disease_status', []));

            $this->createAccount($request, $registrant);

            return response()->json(['message' => Lang::get('admin.update-success')]);
        } catch (\Throwable $th) {
            Log::info($th);
            return response()->json(['message' => Lang::get('admin.update-failed')], 500);
        }
    }

    /**
     * Mengupload gambar dan mengembalikan path gambar dalam bentuk array.
     *
     * @param \Illuminate\Http\Request $request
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
            'attach_birth_certificate' => $this->uploadFile($request->attach_birth_certificate)
        ];
    }

    /**
     * Mengupdate data riwayat penyakit
     *
     * @param  \App\Models\Registrant $registrant
     * @param  array $disease_names
     * @param  array $disease_status
     *
     * @return void|null
     */
    protected function updateDiseaseHistory(Registrant $registrant, array $disease_names, array $disease_status)
    {
        if (!$registrant->registered_by_admin) {
            return null;
        }

        $registrant->deleteDiseaseHistories();

        foreach (Arr::wrap($disease_names) as $key => $disease_name) {
            if (empty($disease_name) && empty($disease_status[$key])) {
                continue;
            }

            DiseaseHistory::create([
                'society_id' => $registrant->id,
                'society' => 'registrant',
                'disease_name' => $disease_name,
                'disease_status' => $disease_status[$key]
            ]);
        }
    }

    /**
     * Membuat akun pendaftar dan mengirim password ke email registrant
     *
     * @param  \App\Http\Requests\Register\UpdateRequest  $request
     * @param  \App\Models\Registrant  $registrant
     * @return void
     */
    protected function createAccount(UpdateRequest $request, Registrant $registrant)
    {
        $registrant->update(['email' => $request->email]);

        if ($request->filled('password')) {
            $registrant->update(['password' => Hash::make($request->password)]);
            $registrant->sendPasswordNotification($request->password);
            $registrant->sendEmailVerificationNotification();
        }
    }

    /**
     * Update status data valid or invalid
     *
     * @param  \App\Http\Requests\Register\StatusDataRequest  $request
     * @param  \App\Models\Registrant  $registrant
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateStatusData(StatusDataRequest $request, Registrant $registrant)
    {
        try {
            $request->sendEmailIfInvalid();

            $this->checkQuotaFull($request, $registrant);

            $this->createStudent($request, $registrant);

            $registrant->update($request->validated());

            return response()->json(['message' => Lang::get('admin.update-success')]);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => Lang::get('admin.update-failed')], 500);
        }
    }

    /**
     * Membuat data santri jika pendaftar di terima
     *
     * @param  mixed $request
     * @param  mixed $registrant
     * @return void
     */
    protected function createStudent($request, $registrant)
    {
        if ($request->approval_status === 'approve') {
            $gradeArray = Grade::where('level_id', $registrant->level_id)->pluck('label')->toArray();

            if ($registrant->email && Student::where('email', $registrant->email)->exists()) {
                throw ValidationException::withMessages([
                    'email' => 'Email sudah ada di data santri.'
                ]);
            }

            $registrant->update([
                'nis' => $this->generateMasterId($registrant->academic_year_id)
            ]);

            $student_account = Student::create([
                'email' => $registrant->email,
                'password' => $registrant->password,
                'is_blocked' => 0,
                'blocked_at' => $registrant->blocked_at,
                'enabled_2fa' => 1,
                'academic_year_id' => $registrant->academic_year_id,
                'nis' => $registrant->nis,
                'password' => $registrant->password,
                'email_verified_at' => $registrant->email_verified_at,
                'remember_token' => $registrant->remember_token,
                'student_status' => 'active',
                'source' => 'pendaftaran',
            ]);

            $student = StudentGrade::create(array_merge(collect($registrant->toArray())->except([
                'id',
                'registrant_id',
                'registration_path',
                'data_validation',
                'data_validation_note',
                'indent_test',
                'regular_test',
                'test_announcement',
                'approval_status',
                'email',
                'password',
                'is_blocked',
                'blocked_at',
                'enabled_2fa',
                'password',
                'email_verified_at',
                'remember_token',
                'academic_year_id',
                'nis',
                'source'
            ])->toArray(), [
                'student_id' => $student_account->id,
                'registered_by_admin' => 0,
                'grade_note' => 'pendaftaran',
                'grade_status' => 'active',
                'grade' => !empty($gradeArray) ? min($gradeArray) : 1,
                'created_at' => now(),
                'updated_at' => now(),
                'current_academic_year' => AcademicYear::find($student_account->academic_year_id)->year
            ]));

            foreach ($registrant->diseaseHistories() as $key => $disease_history) {
                DiseaseHistory::create([
                    'society_id' => $student->id,
                    'society' => 'student',
                    'disease_name' => $disease_history->disease_name,
                    'disease_status' => $disease_history->disease_status
                ]);
            }
        }
        Log::info($registrant);
    }

    /**
     * Cek apakah quota penuh atau tidak
     *
     * @param  mixed $request
     * @param  mixed $registrant
     * @return void|bool|Illuminate\Validation\ValidationException
     */
    protected function checkQuotaFull($request, $registrant)
    {
        if ($request->approval_status != 'approve') {
            return false;
        }

        $quota = LevelAcademicYear::where([
            'level_id' => $registrant->level_id,
            'academic_year_id' => $registrant->academic_year_id
        ])->first();

        $registrant_count = Registrant::where([
            'level_id' => $registrant->level_id,
            'academic_year_id' => $registrant->academic_year_id,
            'approval_status' => 'approve'
        ])->count();

        $academic_year_ids = AcademicYear::orderBy('year')->pluck('id')->toArray();
        $academic_year_index = array_search($registrant->academic_year_id, $academic_year_ids);
        array_splice($academic_year_ids, $academic_year_index, AcademicYear::count() - $academic_year_index);

        $student_count = StudentGrade::whereHas('student', function($query) use ($academic_year_ids) {
            $query->where('academic_year_id', $academic_year_ids);
        })
        ->where([
            'level_id' => $registrant->level_id,
            'grade_note' => 'tinggal kelas'
        ])->count();

        $remaining_quota = $quota->quota - ($registrant_count + $student_count);

        if ($remaining_quota <= 0) {
            throw ValidationException::withMessages([
                'quota_full' => 'Kuota sudah penuh'
            ]);
        }
    }

    /**
     * Print data registrant
     *
     * @param  \App\Models\Registrant $registrant
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function print(Registrant $registrant)
    {
        $setting_forms = SettingForm::all();

        return view('print.registrant', [
            'registrant' => $registrant,
            'setting_school' => SettingSchool::first(),
            'setting_forms' => $setting_forms,
            'alphabet' => SettingFormService::printAlphabetIcon($setting_forms)
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Registrant  $registrant
     * @return \Illuminate\Http\Response
     */
    public function destroy(Registrant $registrant)
    {
        try {
            $registrant->delete();

            return response()->json([
                'message' => Lang::get('admin.delete-success')
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());

            return response()->json([
                'message' => Lang::get('admin.delete-failed')
            ]);
        }
    }

    /**
     * Menghapus session data yang gagal
     *
     * @param  \App\Models\AcademicYear $academic_year
     * @return \Illuminate\Http\Response
     */
    public function deleteSessionFailedData(AcademicYear $academic_year)
    {
        $this->deleteSession($academic_year->id . '-failed-data');
        return redirect()->back();
    }
}
