<?php

namespace App\Http\Controllers\Registrant;

use App\Models\Regency;
use App\Models\District;
use App\Models\Province;
use App\Models\Registrant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\Register\FamilyRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\Register\GuardianRequest;

class GuardianController extends Controller
{
    /**
     * Menampilkan halaman create registrant guardian
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function guardian()
    {
        // session()->forget('guardian-data');
        $this->validatePreviousData();

        $guardian = $this->sessionData();

        return view('registrant.create.data.guardian', [
            'guardian' => $guardian,
            'provinces' => Province::all(),
            'regencies' => Regency::where('province_id', $guardian->guardian_province_id)->get(),
            'districts' => District::where('regency_id', $guardian->guardian_regency_id)->get(),
        ]);
    }

    /**
     * Memvalidasi data wali
     *
     * @param  \App\Http\Requests\Register\GuardianRequest $request
     *
     * @return \Illuminate\Http\Response
     */
    public function validateGuardianData(GuardianRequest $request)
    {
        return response()->json(['status' => 'success']);
    }

    /**
     * Menyimpan data wali sementara di session
     *
     * @param  \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function saveGuardianDataToSession(Request $request)
    {
        try {
            session(['guardian-data' => new Registrant($request->all())]);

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
     * Memvalidasi data sebelumnya untuk mencegah melompati step
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validatePreviousData()
    {
        $request = new FamilyRequest();
        $family_data = (new FamilyController())->sessionData();
        $validator = Validator::make($family_data->toArray(), $request->rules(), $request->messages(), $request->attributes());
        if ($validator->fails()) {
            throw (new ValidationException($validator))
                ->redirectTo(route('registrant.create.data.family'));
        }
    }

    /**
     * Membuat inisialisasi data wali di session
     *
     * @return mixed
     */
    public function sessionData()
    {
        if (!session()->has('guardian-data')) {
            session([
                'guardian-data' => new Registrant([])
            ]);
        }

        return session('guardian-data');
    }
}
