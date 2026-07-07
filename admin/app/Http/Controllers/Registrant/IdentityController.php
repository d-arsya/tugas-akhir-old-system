<?php

namespace App\Http\Controllers\Registrant;

use App\Models\Registrant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\Register\IdentityRequest;
use App\Http\Requests\Register\PersonalRequest;

class IdentityController extends Controller
{
    /**
     * Menampilkan halaman create registrant identity
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function identity()
    {
        // session()->forget('identity-data');

        $this->validatePreviousData();

        return view('registrant.create.data.identity', [
            'identity' => $this->sessionData()
        ]);
    }

    /**
     * Memvalidasi data identitas
     *
     * @param  \App\Http\Requests\Register\IdentityRequest $request
     *
     * @return \Illuminate\Http\Response
     */
    public function validateIdentityData(IdentityRequest $request)
    {
        return response()->json(['status' => 'success']);
    }

    /**
     * Menyimpan data identitas sementara di session
     *
     * @param  \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function saveIdentityDataToSession(Request $request)
    {
        try {
            session(['identity-data' => new Registrant($request->all())]);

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
        $request = new PersonalRequest();
        $personal_data = (new PersonalController())->sessionData();
        $validator = Validator::make($personal_data->toArray(), $request->rules(), $request->messages(), $request->attributes());
        if ($validator->fails()) {
            throw (new ValidationException($validator))
                ->redirectTo(route('registrant.create.data.personal'));
        }
    }

    /**
     * Membuat inisialisasi data identitas di session
     *
     * @return mixed
     */
    public function sessionData()
    {
        if (!session()->has('identity-data')) {
            session([
                'identity-data' => new Registrant([
                    'visual_condition' => 'normal',
                    'hearing_condition' => 'normal',
                    'reading' => 'jilid'
                ])
            ]);
        }

        return session('identity-data');
    }
}
