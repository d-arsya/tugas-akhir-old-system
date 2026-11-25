<?php

namespace App\Http\Controllers\Auth;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Lang;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Validation\Rules\Password;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Support\Facades\Password as PasswordFacades;

class CreatePasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Get the password reset validation rules.
     *
     * @return array
     */
    protected function rules()
    {
        return [
            'token' => 'required',
            'email' => 'required|email',
            'password' => ['bail', 'required', 'required_with:password_confirmation', 'confirmed', 'min:8'],
            'weak_password' => 'sometimes|required'
        ];
    }

    /**
     * Display the creaet password view for the given token.
     *
     * If no token is present, display the link request form.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string|null  $token
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function showCreateForm(Request $request, $token = null)
    {
        if (!$token) {
            return redirect()->route('password.request')->with('error', Lang::get('passwords.token'));
        } else {
            $checkToken = DB::table('user_password_resets')->where('email', $request->email)->first();
            // Jika token tidak ada
            if (!$checkToken) {
                return redirect()->route('password.request')->with('error', Lang::get('passwords.token'));
            }
            // Jika token tidak valid
            if (!Hash::check($token, $checkToken->token)) {
                return redirect()->route('password.request')->with('error', Lang::get('passwords.token'));
            }
            // Jika token expired
            if ($this->tokenExpired($checkToken->created_at)) {
                return redirect()->route('password.request')->with('error', Lang::get('passwords.expired'));
            };

            return view('auth.passwords.create')->with(
                ['token' => $token, 'email' => $request->email]
            );
        }
    }

    /**
     * Determine if the token has expired.
     *
     * @param  string  $createdAt
     * @return bool
     */
    protected function tokenExpired($createdAt)
    {
        return Carbon::parse($createdAt)->addSeconds(config('auth.passwords.users.expire') * 60)->isPast();
    }

    /**
     * Reset the given user's password.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function reset(Request $request)
    {
        $request->validate($this->rules(), $this->validationErrorMessages());

        // Here we will attempt to reset the user's password. If it is successful we
        // will update the password on an actual user model and persist it to the
        // database. Otherwise we will parse the error and return the response.
        $response = $this->broker()->reset(
            $this->credentials($request), function ($user, $password) use ($request) {
                $this->resetPassword($user, $password, $request);
            }
        );

        // If the password was successfully reset, we will redirect the user back to
        // the application's home authenticated view. If there is an error we can
        // redirect them back to where they came from with their error message.
        return $response === PasswordFacades::PASSWORD_RESET
                    ? $this->sendResetResponse($request, $response)
                    : $this->sendResetFailedResponse($request, $response);
    }

    /**
     * Get the password reset validation error messages.
     *
     * @return array
     */
    protected function validationErrorMessages()
    {
        return [
            'weak_password.required' => 'Konfirmasi menggunakan password lemah wajib untuk diisi.'
        ];
    }

    /**
     * Reset the given user's password.
     *
     * @param  \Illuminate\Contracts\Auth\CanResetPassword  $user
     * @param  string  $password
     * @return void
     */
    protected function resetPassword($user, $password, $request)
    {
        $this->setUserPassword($user, $password);

        $user->setRememberToken(Str::random(60));

        $user->weak_password = $request->filled('weak_password') ? $request->weak_password : 0;

        $user->save();

        event(new PasswordReset($user));

        $this->guard()->login($user);
    }
}
