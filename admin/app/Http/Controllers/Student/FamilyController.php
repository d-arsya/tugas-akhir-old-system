<?php

namespace App\Http\Controllers\Student;

use App\Models\Regency;
use App\Models\District;
use App\Models\Province;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\Student\FamilyRequest;
use App\Http\Requests\Student\IdentityRequest;
use Illuminate\Validation\ValidationException;

class FamilyController extends Controller
{
    /**
     * Menampilkan halaman create registrant family
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function family()
    {
        // session()->forget('student-family-data');
        $this->validatePreviousData();

        $family = $this->sessionData();

        return view('student.create.data.family', [
            'family' => $family,
            'provinces' => Province::all(),
            'regencies' => Regency::where('province_id', $family->family_province_id)->get(),
            'districts' => District::where('regency_id', $family->family_regency_id)->get(),
        ]);
    }

    /**
     * Memvalidasi data keluarga
     *
     * @param  \App\Http\Requests\Student\FamilyRequest $request
     *
     * @return \Illuminate\Http\Response
     */
    public function validateFamilyData(FamilyRequest $request)
    {
        return response()->json(['status' => 'success']);
    }

    /**
     * Menyimpan data keluarga sementara di session
     *
     * @param  \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function saveFamilyDataToSession(Request $request)
    {
        try {
            session(['student-family-data' => new Student($request->all())]);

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
        $request = new IdentityRequest();
        $identity_data = (new IdentityController())->sessionData();
        $validator = Validator::make($identity_data->toArray(), $request->rules(), $request->messages(), $request->attributes());
        if ($validator->fails()) {
            throw (new ValidationException($validator))
                ->redirectTo(route('student.create.data.identity'));
        }
    }

    /**
     * Membuat inisialisasi data keluarga di session
     *
     * @return mixed
     */
    public function sessionData()
    {
        if (!session()->has('student-family-data')) {
            session([
                'student-family-data' => new Student([])
            ]);
        }

        return session('student-family-data');
    }
}
