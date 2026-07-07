<?php

namespace App\Http\Controllers\Invalid;

use App\Models\Member;
use App\Models\Regency;
use App\Models\District;
use App\Models\Province;
use App\Models\SettingForm;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Invalid\FamilyRequest;
use App\Http\Traits\FormWizardTrait;

class FamilyController extends Controller
{
    use FormWizardTrait;

    /**
     * Menampilkan halaman data keluarga
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function showFamilyForm()
    {
        $family = session('invalid-registrant');

        $setting_forms = SettingForm::all();

        return view('invalid.data.family', [
            'family' => $family,
            'provinces' => Province::all(),
            'regencies' => Regency::where('province_id', $family->family_province_id)->get(),
            'districts' => District::where('regency_id', $family->family_regency_id)->get(),
            'settings' => $setting_forms,
            'alphabet' => $this->alpabhetIcon($setting_forms, 'family data')
        ]);
    }

    /**
     * Memvalidasi data keluarga
     *
     * @param \App\Http\Requests\Invalid\FamilyRequest $request
     *
     * @return void
     */
    public function validateFamilyData(FamilyRequest $request)
    {
        # code...
    }

    /**
     * Menyimpan data identitas sementara di session
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function saveFamilyDataToSession(Request $request)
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
