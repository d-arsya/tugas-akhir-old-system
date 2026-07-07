<?php

namespace App\Http\Controllers\Register;

use App\Models\Member;
use App\Models\Regency;
use App\Models\District;
use App\Models\Province;
use App\Models\SettingForm;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\RegisterController;
use App\Http\Requests\Register\EmailRequest;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\Register\PersonalRequest;

class PersonalController extends Controller
{
    /**
     * Menampilkan halaman register data personal
     *
     * @return \Illuminate\Http\Response
     */
    public function showPersonalForm()
    {
        // session()->forget('personal-data');

        $this->validatePreviousData();

        $personal = $this->sessionData();

        return view('register.data.personal', [
            'personal' => $personal,
            'provinces' => Province::all(),
            'regencies' => Regency::where('province_id', $personal->province_id)->get(),
            'districts' => District::where('regency_id', $personal->regency_id)->get(),
            'school_provinces' => Province::all(),
            'school_regencies' => Regency::where('province_id', $personal->school_province_id)->get(),
            'school_districts' => District::where('regency_id', $personal->school_regency_id)->get(),
            'settings' => SettingForm::all()
        ]);
    }

    /**
     * Memvalidasi step 2 "Personal data"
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
            session(['personal-data' => new Member($request->all())]);

            return response()->json([
                'status' => 'success'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Membuat inisialisasi data personal di session
     *
     * @return mixed
     */
    public function sessionData()
    {
        if (!session()->has('personal-data')) {
            session([
                'personal-data' => new Member([
                    'gender' => 'male',
                    'nationality' => 'wni',
                    'live_with' => 'parent'
                ])
            ]);
        }

        return session('personal-data');
    }

    /**
     * Memvalidasi data sebelumnya untuk mencegah melompati step
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validatePreviousData()
    {
        $request = new EmailRequest();
        $personal_data = (new RegisterController())->sessionData();
        $validator = Validator::make($personal_data->toArray(), $request->rules(), $request->messages(), $request->attributes());
        if ($validator->fails()) {
            throw (new ValidationException($validator))
                ->redirectTo(route('register.email'));
        }
    }
}
