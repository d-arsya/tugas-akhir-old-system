<?php

namespace App\Http\Controllers\Auth;

use Closure;
use App\Http\Controllers\Controller;
use App\Http\Traits\Auth\ThrottleResetEmail;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails, ThrottleResetEmail;

    /**
     * Maksimal percobaan login
     *
     * @var int
     */
    protected $maxAttempts = 5;

    /**
     * Display the form to request a password reset link.
     *
     * @return \Illuminate\View\View
     */
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    /**
     * Send a reset link to the given user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function sendResetLinkEmail(Request $request)
    {
        $this->validateEmail($request);

        if (
            method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)
        ) {
            $this->fireLockoutEvent($request);

            $response = $this->broker()::RESET_THROTTLED;

            $seconds = $this->limiter()->availableIn(
                $this->throttleKey($request)
            );

            setcookie('reset-password-throttle-end', now()->addSeconds($seconds), time() + $seconds);

            return $this->sendResetLinkFailedResponse($request, $response);
        }

        $response = $this->sendResetLink(
            $this->credentials($request)
        );

        $this->incrementLoginAttempts($request);

        return $response === Password::RESET_LINK_SENT
            ? $this->sendResetLinkResponse($request, $response)
            : $this->sendResetLinkFailedResponse($request, $response);
    }

    /**
     * Send a password reset link to a user.
     *
     * @param  array  $credentials
     * @param  \Closure|null  $callback
     * @return string
     */
    public function sendResetLink(array $credentials, Closure $callback = null)
    {
        $user = $this->broker()->getUser($credentials);

        if (is_null($user)) {
            return $this->broker()::INVALID_USER;
        }

        $token = app('auth.password.broker')->createToken($user);
        
        for ($i=0; $i < $this->maxAttempts; $i++) {
            $this->limiter()->hit($this->throttleKey(request()));
        }

        if ($callback) {
            $callback($user, $token);
        } else {
            $user->sendPasswordResetNotification($token);
        }

        return $this->broker()::RESET_LINK_SENT;
    }

    /**
     * Mengecek apakah baru saja membuat token reset password
     *
     * @param Member $user
     *
     * @return boolean
     */
    protected function recentlyCreatedToken(Student $user)
    {
        $password_reset = DB::table('student_password_resets')->where('email', $user->email)->first();

        if ($password_reset && Carbon::parse($password_reset->created_at)->diffInSeconds(now()) < $this->decaySeconds()) {
            return true;
        }

        return false;
    }
}
