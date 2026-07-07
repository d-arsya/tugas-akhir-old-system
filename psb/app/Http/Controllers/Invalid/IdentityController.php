<?php

namespace App\Http\Controllers\Invalid;

use App\Models\Member;
use App\Models\SettingForm;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Invalid\IdentityRequest;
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

        $identity = session('invalid-registrant');

        $setting_forms = SettingForm::all();

        return view('invalid.data.identity', [
            'identity' => $identity,
            'settings' => $setting_forms,
            'alphabet' => $this->alpabhetIcon($setting_forms, 'identity data')
        ]);
    }

    /**
     * Memvalidasi data identitas
     *
     * @param \App\Http\Requests\Invalid\IdentityRequest $request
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
