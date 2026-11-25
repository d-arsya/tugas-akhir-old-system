<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Notifications\TwoFactorCode;
use App\Traits\LogTrait;
use Illuminate\Support\Facades\Lang;

class TwoFactorController extends Controller
{
    use LogTrait;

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

        $user = auth()->user();

        if($request->input('two_factor_code') === optional($user->twoFactors->where('two_factor_ip', $request->ip())->first())->two_factor_code)
        {
            $user->resetTwoFactorCode($request->ip());

            $this->setLastLogStatusTo($user, 'Logged In');

            return redirect()->route('dashboard.index');
        }

        return redirect()->back()->withErrors(['two_factor_code' => Lang::get('auth.two-factor.invalid')]);
    }

    /**
     * Resend Twofactor code
     *
     * @return void
     */
    public function resend(Request $request)
    {
        $user = auth()->user();
        $code = $user->generateTwoFactorCode($request->ip());
        $user->notify(new TwoFactorCode($code, $user));

        return redirect()->back()->withMessage(Lang::get('auth.two-factor.resent'));
    }
}
