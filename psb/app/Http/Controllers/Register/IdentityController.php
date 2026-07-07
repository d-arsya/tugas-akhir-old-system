<?php

namespace App\Http\Controllers\Register;

use App\Models\Member;
use App\Models\SettingForm;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\Register\IdentityRequest;
use App\Http\Requests\Register\PersonalRequest;
use App\Http\Controllers\Register\PersonalController;
use App\Http\Traits\FormWizardTrait;

class IdentityController extends Controller
{
    use FormWizardTrait;

    /**
     * Menampilkan halaman register data identitas
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function showIdentityForm()
    {
        // session()->forget('identity-data');

        $this->validatePreviousData();

        $setting_forms = SettingForm::all();

        return view('register.data.identity', [
            'identity' => $this->sessionData(),
            'settings' => $setting_forms,
            'alphabet' => $this->alpabhetIcon($setting_forms, 'identity data')
        ]);
    }

    /**
     * Memvalidasi data identitas
     *
     * @param \App\Http\Requests\Register\IdentityRequest $request
     *
     * @return void
     */
    public function validateIdentityData(IdentityRequest $request)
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
    public function saveIdentityDataToSession(Request $request)
    {
        try {
            session(['identity-data' => new Member($request->all())]);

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
     * Membuat inisialisasi data identity di session
     *
     * @return mixed
     */
    public function sessionData()
    {
        if (!session()->has('identity-data')) {
            session(['identity-data' => new Member([
                'visual_condition' => 'normal',
                'hearing_condition' => 'normal',
                'reading' => 'jilid'
            ])]);
        }

        return session('identity-data');
    }

    /**
     * Memvalidasi data sebelumnya untuk mencegah melompati step
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validatePreviousData()
    {
        $request = new PersonalRequest();
        $personal_data = (new PersonalController())->sessionData();
        $validator = Validator::make($personal_data->toArray(), $request->rules(), $request->messages(), $request->attributes());
        if ($validator->fails()) {
            throw (new ValidationException($validator))
                ->redirectTo(route('register.data.personal'));
        }
    }
}
