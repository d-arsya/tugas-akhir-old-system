<?php

namespace App\Http\Controllers\Register;

use App\Models\Member;
use App\Models\Regency;
use App\Models\District;
use App\Models\Province;
use App\Models\SettingForm;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Traits\FormWizardTrait;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\Register\FamilyRequest;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\Register\IdentityRequest;
use App\Http\Controllers\Register\IdentityController;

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
        $this->validatePreviousData();

        $family = $this->sessionData();

        $setting_forms = SettingForm::all();

        return view('register.data.family', [
            'family' => $family,
            'provinces' => Province::all(),
            'regencies' => Regency::where('province_id', $family->family_province_id)->get(),
            'districts' => District::where('regency_id', $family->family_regency_id)->get(),
            'settings' => SettingForm::all(),
            'alphabet' => $this->alpabhetIcon($setting_forms, 'family data')
        ]);
    }

    /**
     * Memvalidasi data keluarga
     *
     * @param \App\Http\Requests\Register\FamilyRequest $request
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
            session(['family-data' => new Member($request->all())]);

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
     * Membuat inisialisasi data family di session
     *
     * @return mixed
     */
    public function sessionData()
    {
        if (!session()->has('family-data')) {
            session(['family-data' => new Member()]);
        }

        return session('family-data');
    }

    /**
     * Memvalidasi data sebelumnya untuk mencegah melompati step
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validatePreviousData()
    {
        $request = new IdentityRequest();
        $identity_data = (new IdentityController())->sessionData();
        $validator = Validator::make($identity_data->toArray(), $request->rules(), $request->messages(), $request->attributes());
        if ($validator->fails()) {
            throw (new ValidationException($validator))
                ->redirectTo(route('register.data.identity'));
        }
    }
}