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
use App\Http\Requests\Register\GuardianRequest;
use App\Http\Controllers\Register\FamilyController;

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
        $this->validatePreviousData();

        $guardian = $this->sessionData();

        $setting_forms = SettingForm::all();

        return view('register.data.guardian', [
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
     * @param \App\Http\Requests\Register\GuardianRequest $request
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
            session(['guardian-data' => new Member($request->all())]);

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
     * Membuat inisialisasi data guardian di session
     *
     * @return mixed
     */
    public function sessionData()
    {
        if (!session()->has('guardian-data')) {
            session(['guardian-data' => new Member()]);
        }

        return session('guardian-data');
    }

    /**
     * Memvalidasi data sebelumnya untuk mencegah melompati step
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validatePreviousData()
    {
        $request = new FamilyRequest();
        $guardian_data = (new FamilyController())->sessionData();
        $validator = Validator::make($guardian_data->toArray(), $request->rules(), $request->messages(), $request->attributes());
        if ($validator->fails()) {
            throw (new ValidationException($validator))
                ->redirectTo(route('register.data.family'));
        }
    }
}
