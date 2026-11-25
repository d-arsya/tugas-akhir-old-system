<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use App\Models\SettingSchool;
use App\Http\Requests\Register\EmailRequest;

class RegisterController extends Controller
{
    /**
     * Menampilkan halaman register email
     *
     * @return \Illuminate\Http\Response
     */
    public function showRegisterEmailForm()
    {
        $academic_year = AcademicYear::where('status', 1)->with(['levels' => function ($q) {
            $q->where('status', 'show');
        }]);

        session(['academic_year' => $academic_year->orderBy('year', 'desc')->first()]);

        if (!$academic_year->exists()) {
            return view('register.closed');
        }

        return view('register.email', [
            'email' => $this->sessionData(),
            'setting' => SettingSchool::first(),
            'levels' => $academic_year->orderBy('year', 'desc')->first()->levels
        ]);
    }

    /**
     * Memvalidasi step 1 "Email data"
     *
     * @param  \App\Http\Requests\Register\EmailRequest $request
     *
     * @return \Illuminate\Http\Response
     */
    public function validateEmailData(EmailRequest $request)
    {
        return response()->json(['status' => 'success']);
    }

    /**
     * Menyimpan data email sementara di session
     *
     * @param \Illuminate\Http\Request $request
     */
    public function saveEmailDataToSession(Request $request)
    {
        try {
            session(['email-data' => new Member($request->all())]);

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
     * Membuat inisialisasi data email di session
     *
     * @return mixed
     */
    public function sessionData()
    {
        if (!session()->has('email-data')) {
            session([
                'email-data' => new Member([])
            ]);
        }

        return session('email-data');
    }
}
