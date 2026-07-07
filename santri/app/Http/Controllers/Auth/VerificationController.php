<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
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
        $student = Student::findOrFail($id);

        return $student->hasVerifiedEmail()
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
        $student = Student::find($request->id);
        $student->sendEmailVerificationNotification();
        return back()->with('success', Lang::get('auth.verification.sent'));
    }

    /* Verifikasi email
     *
     * @param  mixed $id
     * @return void
     */
    public function verify(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        if ($request->query('expires') < time()) {
            return redirect()->route('verification.notice', $id)->with('error', Lang::get('auth.verification-expired'));
        }

        if (! hash_equals((string) $request->route('id'), (string) $student->getKey())) {
            throw new AuthorizationException;
        }

        if (! hash_equals((string) $request->route('hash'), sha1($student->getEmailForVerification()))) {
            throw new AuthorizationException;
        }

        if (!$student->hasVerifiedEmail()) {
            $student->markEmailAsVerified();

            event(new Verified($student));
            $student->generateIpAfterRegister($request->ip());
        }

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
