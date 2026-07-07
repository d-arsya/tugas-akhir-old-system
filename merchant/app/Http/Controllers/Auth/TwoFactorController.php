<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Lang;

class TwoFactorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('auth.twofactor');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'two_factor_code' => 'integer|required',
        ]);

        $merchant = auth()->user();

        if ($request->input('two_factor_code') === optional($merchant->twoFactors->where('two_factor_ip', $request->ip())->first())->two_factor_code) {
            $merchant->resetTwoFactorCode($request->ip());

            if ($merchant->email === null) {
                return redirect()->route('checkEmail.index');
            } else {
                return redirect(RouteServiceProvider::HOME);
            }
        }

        return redirect()->back()->withErrors(['two_factor_code' => Lang::get('auth.two-factor.invalid')]);
    }

    /**
     * Resend the two factor code.
     */
    public function resend(Request $request)
    {
        $user = auth()->user();
        $code = $user->generateTwoFactorCode($request->ip());
        $user->sendEmailTwoFactorNotification($code);

        return redirect()->back()->withMessage(Lang::get('auth.two-factor.resent'));
    }
}
