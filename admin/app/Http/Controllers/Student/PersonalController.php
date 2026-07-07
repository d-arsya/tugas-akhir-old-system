<?php

namespace App\Http\Controllers\Student;

use App\Models\Level;
use App\Models\Regency;
use App\Models\Student;
use App\Models\District;
use App\Models\Province;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\Student\PersonalRequest;
use App\Models\Grade;
use App\Models\SubGrade;

class PersonalController extends Controller
{
    /**
     * Menampilkan form personal data
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function personal()
    {
        if (request()->query('sidebar') === 1) {
            session()->forget('student-personal-data');
        }

        $personal_data = $this->sessionData();

        return view('student.create.data.personal', [
            'personal_data' => $personal_data,
            'academic_years' => AcademicYear::where('id', '!=', 1)->orderBy('year', 'desc')->get(),
            'levels' => Level::latest()->get(),
            'provinces' => Province::all(),
            'regencies' => Regency::where('province_id', $personal_data->province_id)->get(),
            'districts' => District::where('regency_id', $personal_data->regency_id)->get(),
            'school_regencies' => Regency::where('province_id', $personal_data->school_province_id)->get(),
            'school_districts' => District::where('regency_id', $personal_data->school_regency_id)->get(),
            'grades' => Grade::orderBy('label')->get(),
            'sub_grades' => SubGrade::latest()->get()
        ]);
    }

    /**
     * Memvalidasi "Personal data"
     *
     * @param  \App\Http\Requests\Student\PersonalRequest $request
     *
     * @return \Illuminate\Http\Response
     */
    public function validatePersonalData(PersonalRequest $request)
    {
        return response()->json(['status' => 'success']);
    }

    /**
     * Menyimpan data pribadi sementara di session
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function savePersonalDataToSession(Request $request)
    {
        try {
            session(['student-personal-data' => new Student($request->all())]);

            return response()->json([
                'status' => 'success'
            ], 200);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json([
                'status' => 'failed'
            ], 500);
        }
    }

    /**
     * Membuat inisialisasi data identitas di session
     *
     * @return mixed
     */
    public function sessionData()
    {
        if (!session()->has('student-personal-data')) {
            session(['student-personal-data' => new Student([
                'gender' => 'male',
                'nationality' => 'wni',
                'live_with' => 'parent'
            ])]);
        }

        return session('student-personal-data');
    }
}
