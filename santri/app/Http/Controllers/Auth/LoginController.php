<?php

namespace App\Http\Controllers\Auth;

use App\Models\Student;
use App\Models\BannedIp;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use App\Providers\RouteServiceProvider;
use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Maksimal percobaan login
     *
     * @var int
     */
    protected $maxAttempts = 4;

    /**
     * Waktu delay dalam satuan menit
     *
     * @var int
     */
    protected $decayMinutes = 1;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Validate the user login request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validateLogin(Request $request)
    {
        $request->validate([
            $this->username() => ['required', 'string'],
            'password' => 'required|string',
        ]);
    }

    /**
     * Get the login username to be used by the controller.
     *
     * @return string
     */
    public function username()
    {
        return 'nis';
    }

    /**
     * Get the throttle key for the given request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */
    protected function throttleKey(Request $request)
    {
        return  'login-throttle|' . $request->ip();
    }

    /**
     * Redirect the user after determining they are locked out.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function sendLockoutResponse(Request $request)
    {
        $seconds = $this->limiter()->availableIn(
            $this->throttleKey($request)
        );

        setcookie('throttle-end', now()->addSeconds($seconds), time() + $seconds);

        if ($seconds > 0) {
            $this->saveIpToDatabase($request, $seconds);
        }

        throw ValidationException::withMessages([
            $this->username() => 'Terlalu banyak upaya masuk.',
        ])->status(Response::HTTP_TOO_MANY_REQUESTS);
    }

    /**
     * Menyimpan ip yang dibanned ke database
     *
     * @param Request $request
     *
     * @return void
     */
    protected function saveIpToDatabase(Request $request, $seconds)
    {
        if (isset($_COOKIE['login-status'])) {
            $ip = BannedIp::where('ip_address', $request->ip());

            if (!$ip->exists()) {
                BannedIp::create([
                    'ip_address' => $request->ip()
                ]);
            }
        } else {
            setcookie('login-status', 'throttle', time() + $seconds);
        }
    }

    /**
     * After authenticated
     *
     * @param \App\Models\Member $user
     *
     * @return void
     */
    protected function authenticated(Request $request, $student)
    {
        if (
            !in_array($request->ip(), $this->getLoggedIp($student))
            && !$student->is_blocked
            && $student->enabled_2fa === 1
            && $student->email != null
        ) {
            $code = $student->generateTwoFactorCode($request->ip());
            $student->sendEmailTwoFactorNotification($code);
        } else if ($student->email === null) {
            return redirect()->route('checkEmail.index');
        }

        $cookieLifetime = 10080; // Seminggu
        Cookie::queue(Cookie::make('status', 'admin', $cookieLifetime));
    }

    /**
     * Mengambil ip yang ada di DB
     *
     * @param Member $user
     *
     * @return array
     */
    protected function getLoggedIp(Student $student)
    {
        return $student->twoFactors->pluck('two_factor_ip')->toArray();
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function login(Request $request)
    {
        $this->validateLogin($request);

        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if (method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        if (Auth::attempt(['nis' => $request->nis, 'password' => $request->password, 'deleted_at' => null])) {
            if ($request->hasSession()) {
                $request->session()->put('auth.password_confirmed_at', time());
            }

            return $this->sendLoginResponse($request);
        }

        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }

    /**
     * The user has logged out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    protected function loggedOut(Request $request)
    {
        Cookie::queue(Cookie::forget('status'));
    }
}
