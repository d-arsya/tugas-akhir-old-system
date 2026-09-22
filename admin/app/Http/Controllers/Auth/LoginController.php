<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\Setting;
use App\Models\BannedIp;
use App\Traits\LogTrait;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Notifications\TwoFactorCode;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Providers\RouteServiceProvider;
use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    use AuthenticatesUsers, LogTrait;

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
     * Menampilkan halaman login
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function showLoginForm()
    {
        return view('auth.login');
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
     * @param \App\Models\User $user
     *
     * @return void
     */
    protected function authenticated(Request $request, $user)
    {
        $setting = Setting::first();

        if (
            !in_array($request->ip(), $this->getLoggedIp($user))
            && $user->isSuperadmin()
            && !$user->is_blocked
            && $setting->enabled_2fa === 1
        ) {
            $code = $user->generateTwoFactorCode($request->ip());
            $user->notify(new TwoFactorCode($code, $user));

            $this->setLastLogStatusTo($user, 'Verification');
        }

        $this->removeThrottleCookie();

        $cookieLifetime = 10080; // Seminggu
        Cookie::queue(Cookie::make('status', 'admin', $cookieLifetime));

        $this->attemptSsoHandshake($request);
    }

    /**
     * Proxy the just-submitted credentials to the new admin API's own login
     * endpoint and relay its Set-Cookie response onto ours, so the new app
     * treats the browser as already logged in. Never throws — failure here
     * must not break Laravel's own login.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return void
     */
    private function attemptSsoHandshake(Request $request)
    {
        $apiUrl = config('services.new_admin.api_url');

        if (empty($apiUrl)) {
            return;
        }

        try {
            $jar = new \GuzzleHttp\Cookie\CookieJar();

            $response = Http::asJson()
                ->timeout(3)
                ->withOptions(['cookies' => $jar])
                ->post(rtrim($apiUrl, '/') . '/admin/auth/login', [
                    'email' => $request->input($this->username()),
                    'password' => $request->input('password'),
                ]);

            if ($response->failed()) {
                Log::warning('SSO handshake with new admin API failed', ['status' => $response->status()]);

                return;
            }

            foreach ($jar->toArray() as $cookie) {
                $minutes = isset($cookie['Expires'])
                    ? max(1, (int) ceil(($cookie['Expires'] - time()) / 60))
                    : 0;

                Cookie::queue(Cookie::make(
                    $cookie['Name'],
                    $cookie['Value'],
                    $minutes,
                    $cookie['Path'] ?? '/',
                    $cookie['Domain'] ?? null,
                    $cookie['Secure'] ?? false,
                    $cookie['HttpOnly'] ?? true,
                    false,
                    $cookie['SameSite'] ?? 'Lax'
                ));
            }
        } catch (\Throwable $e) {
            Log::warning('SSO handshake with new admin API errored', ['message' => $e->getMessage()]);
        }
    }

    /**
     * Mengambil ip yang ada di DB
     *
     * @param User $user
     *
     * @return array
     */
    protected function getLoggedIp(User $user)
    {
        return $user->twoFactors->pluck('two_factor_ip')->toArray();
    }

    /**
     * Remove Throttle Cookie
     *
     * @return void
     */
    public function removeThrottleCookie()
    {
        if (isset($_COOKIE['login-status'])) {
            setcookie('login-status', 'throttle', time() - 1);
        }

        if (isset($_COOKIE['throttle-end'])) {
            setcookie('throttle-end', now(), time() - 1);
        }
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
        Cookie::queue(Cookie::forget('access_token'));
        Cookie::queue(Cookie::forget('refresh_token'));
    }
}
