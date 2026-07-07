<?php

namespace App\Http\Controllers\Registrant;

use App\Models\Level;
use App\Models\Regency;
use App\Models\District;
use App\Models\Province;
use App\Models\Registrant;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\Register\PersonalRequest;
use App\Models\SettingForm;

class PersonalController extends Controller
{
    /**
     * Menampilkan form personal data
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function personal()
    {
        // session()->flush();

        $personal_data = $this->sessionData();

        return view('registrant.create.data.personal', [
            'personal_data' => $personal_data,
            'academic_years' => AcademicYear::where('id', '!=', 1)->orderBy('year', 'desc')->get(),
            'levels' => Level::where('status', 'show')->get(),
            'provinces' => Province::all(),
            'regencies' => Regency::where('province_id', $personal_data->province_id)->get(),
            'districts' => District::where('regency_id', $personal_data->regency_id)->get(),
            'school_regencies' => Regency::where('province_id', $personal_data->school_province_id)->get(),
            'school_districts' => District::where('regency_id', $personal_data->school_regency_id)->get(),
        ]);
    }

    /**
     * Memvalidasi "Personal data"
     *
     * @param  \App\Http\Requests\Register\PersonalRequest $request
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
            session(['personal-data' => new Registrant($request->all())]);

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
        if (!session()->has('personal-data')) {
            session(['personal-data' => new Registrant([
                'gender' => 'male',
                'nationality' => 'wni',
                'live_with' => 'parent'
            ])]);
        }

        return session('personal-data');
    }
}