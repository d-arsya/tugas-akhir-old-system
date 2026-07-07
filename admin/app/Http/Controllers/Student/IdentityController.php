<?php

namespace App\Http\Controllers\Student;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\Student\IdentityRequest;
use App\Http\Requests\Student\PersonalRequest;
use Illuminate\Validation\ValidationException;

class IdentityController extends Controller
{
    /**
     * Menampilkan halaman create Student identity
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function identity()
    {
        // session()->forget('student-identity-data');

        $this->validatePreviousData();

        return view('student.create.data.identity', [
            'identity' => $this->sessionData()
        ]);
    }

    /**
     * Memvalidasi data identitas
     *
     * @param  \App\Http\Requests\Student\IdentityRequest $request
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
            session(['student-identity-data' => new Student($request->all())]);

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
                ->redirectTo(route('student.create.data.personal'));
        }
    }

    /**
     * Membuat inisialisasi data identitas di session
     *
     * @return mixed
     */
    public function sessionData()
    {
        if (!session()->has('student-identity-data')) {
            session([
                'student-identity-data' => new Student([
                    'visual_condition' => 'normal',
                    'hearing_condition' => 'normal',
                    'reading' => 'jilid'
                ])
            ]);
        }

        return session('student-identity-data');
    }
}
