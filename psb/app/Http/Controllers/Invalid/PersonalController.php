<?php

namespace App\Http\Controllers\Invalid;

use App\Models\Member;
use App\Models\Regency;
use App\Models\District;
use App\Models\Province;
use App\Models\SettingForm;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Invalid\PersonalRequest;

class PersonalController extends Controller
{
    /**
     * Menampilkan halaman register data personal
     *
     * @return \Illuminate\Http\Response
     */
    public function showPersonalForm()
    {
        // session()->forget('registrant');

        if (!session()->has('invalid-registrant')) {
            $registrant = array_merge(auth()->user()->toArray(), $this->diseaseHistoriesData());

            session([
                'invalid-registrant' => new Member($registrant)
            ]);
        }

        $registrant = session('invalid-registrant');

        return view('invalid.data.personal', [
            'registrant' => $registrant,
            'provinces' => Province::all(),
            'regencies' => Regency::where('province_id', $registrant->province_id)->get(),
            'districts' => District::where('regency_id', $registrant->regency_id)->get(),
            'school_provinces' => Province::all(),
            'school_regencies' => Regency::where('province_id', $registrant->school_province_id)->get(),
            'school_districts' => District::where('regency_id', $registrant->school_regency_id)->get(),
            'settings' => SettingForm::all()
        ]);
    }

    /**
     * Kondisional menambahkan data riwayat penyakit
     *
     * @return array
     */
    protected function diseaseHistoriesData()
    {
        $diesease_history = auth()->user()->diseaseHistories();

        if (count($diesease_history)) {
            return [
                'disease_name' => $diesease_history->pluck('disease_name'),
                'disease_status' => $diesease_history->pluck('disease_status')
            ];
        }

        return [
            'disease_name' => collect([0 => null]),
            'disease_status' => collect([0 => null])
        ];
    }

    /**
     * Memvalidasi step 2 "Personal data"
     *
     * @param  \App\Http\Requests\Invalid\PersonalRequest $request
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
            $collection = collect(session('invalid-registrant')->toArray());

            $updated_data = $collection->replace($request->all())->toArray();

            session(['invalid-registrant' => new Member($updated_data)]);

            return response()->json([
                'status' => 'success'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
