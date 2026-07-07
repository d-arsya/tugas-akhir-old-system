<?php

namespace App\Http\Controllers\Auth;

use App\Models\Member;
use App\Models\Patient;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Lang;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\VerifiesEmails;
use Illuminate\Auth\Access\AuthorizationException;

class VerificationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Email Verification Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling email verification for any
    | user that recently registered with the application. Emails may also
    | be re-sent if the user didn't receive the original email message.
    |
    */

    use VerifiesEmails;

    /*
     * Where to redirect users after patient verification.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /*
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /*
     * Show the email verification notice.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\View\View
     */
    public function show($id)
    {
        $member = Member::findOrFail($id);

        return $member->hasVerifiedEmail()
            ? redirect($this->redirectPath())
            : view('auth.verify');
    }

    /*
     * Mengirim email verifikasi
     *
     * @param  mixed $request
     * @return void
     */
    public function send(Request $request)
    {
        $member = Member::find($request->id);
        $member->sendEmailVerificationNotification();
        return back()->with('success', Lang::get('auth.verification.sent'));
    }

    /* Verifikasi email
     *
     * @param  mixed $id
     * @return void
     */
    public function verify(Request $request, $id)
    {
        $member = Member::findOrFail($id);

        if ($request->query('expires') < time()) {
            return redirect()->route('verification.notice', $id)->with('error', Lang::get('auth.verification-expired'));
        }

        if (! hash_equals((string) $request->route('id'), (string) $member->getKey())) {
            throw new AuthorizationException;
        }

        if (! hash_equals((string) $request->route('hash'), sha1($member->getEmailForVerification()))) {
            throw new AuthorizationException;
        }

        if (!$member->hasVerifiedEmail()) {
            $member->markEmailAsVerified();

            event(new Verified($member));
            $member->generateIpAfterRegister($request->ip());
        }

        $this->guard()->login($member);

        return redirect('/');
    }

    /* guard
     *
     * @return object
     */
    public function guard(): object
    {
        return Auth::guard('');
    }
}