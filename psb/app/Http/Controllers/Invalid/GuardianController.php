<?php

namespace App\Http\Controllers\Invalid;

use App\Models\Member;
use App\Models\Regency;
use App\Models\District;
use App\Models\Province;
use App\Models\SettingForm;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Invalid\GuardianRequest;
use App\Http\Traits\FormWizardTrait;

class GuardianController extends Controller
{
    use FormWizardTrait;

    /**
     * Menampilkan halaman data wali
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function showGuardianForm()
    {
        $guardian = session('invalid-registrant');

        $setting_forms = SettingForm::all();

        return view('invalid.data.guardian', [
            'guardian' => $guardian,
            'provinces' => Province::all(),
            'regencies' => Regency::where('province_id', $guardian->guardian_province_id)->get(),
            'districts' => District::where('regency_id', $guardian->guardian_regency_id)->get(),
            'settings' => $setting_forms,
            'alphabet' => $this->alpabhetIcon($setting_forms, 'guardian data')
        ]);
    }

    /**
     * Memvalidasi data wali
     *
     * @param \App\Http\Requests\Invalid\GuardianRequest $request
     *
     * @return void
     */
    public function validateGuardianData(GuardianRequest $request)
    {
        # code...
    }

    /**
     * Menyimpan data wali sementara di session
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function saveGuardianDataToSession(Request $request)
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
