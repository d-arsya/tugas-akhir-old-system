<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\Member;
use App\Models\Setting;
use App\Models\BannedIp;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Notifications\TwoFactorCode;
use Illuminate\Support\Facades\Lang;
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
    protected function authenticated(Request $request, $user)
    {
        if (
            !in_array($request->ip(), $this->getLoggedIp($user))
            && !$user->is_blocked
            && !$user->hasVerifiedEmail() == false
            && $user->enabled_2fa == 1
            && !$this->activeKbmStarted($user)
        ) {
            $code = $user->generateTwoFactorCode($request->ip());
            $user->sendEmailTwoFactorNotification($code);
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
    protected function getLoggedIp(Member $user)
    {
        return $user->twoFactors->pluck('two_factor_ip')->toArray();
    }

    /**
     * Cek apakah tahun ajaran sudah berjalan
     *
     * @param  mixed $user
     * @return bool
     */
    protected function activeKbmStarted($user)
    {
        $active_kbm = AcademicYear::find($user->academic_year_id)->active_kbm;

        if ($active_kbm < now()) {
            return true;
        }

        return false;
    }
}
