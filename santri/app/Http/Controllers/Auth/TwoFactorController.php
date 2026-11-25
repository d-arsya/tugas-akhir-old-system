<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Lang;
use App\Providers\RouteServiceProvider;

class TwoFactorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('auth.twofactor');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'two_factor_code' => 'integer|required',
        ]);

        $student = auth()->user();

        if ($request->input('two_factor_code') === optional($student->twoFactors->where('two_factor_ip', $request->ip())->first())->two_factor_code) {
            $student->resetTwoFactorCode($request->ip());

            if ($student->email === null) {
                return redirect()->route('checkEmail.index');
            } else {
                return redirect(RouteServiceProvider::HOME);
            }
        }

        return redirect()->back()->withErrors(['two_factor_code' => Lang::get('auth.two-factor.invalid')]);
    }

    /**
     * Resend Twofactor code
     *
     * @param Request $request
     *
     * @return void
     */
    public function resend(Request $request)
    {
        $user = auth()->user();
        $code = $user->generateTwoFactorCode($request->ip());
        $user->sendEmailTwoFactorNotification($code);

        return redirect()->back()->withMessage(Lang::get('auth.two-factor.resent'));
    }
}