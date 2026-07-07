<?php

namespace App\Exceptions;

use Throwable;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\AuthenticationLog;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;


class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $exception
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Throwable
     */
    public function render($request, Throwable $exception)
    {
        if ($exception instanceof TokenMismatchException) {
            if ($request->ajax()) {
                return response()->json([
                    'status' => 'session_expired',
                    'message' => Lang::get('auth.expired')
                ], 419);
            }            
        }

        if ($exception instanceof MethodNotAllowedHttpException) {
            if (!$request->ajax()) {
                abort(404);
            }
        }

        return parent::render($request, $exception);
    }


    /**
     * Method unauthenticated
     *
     * @param Request $request
     * @param AuthenticationException $exception
     *
     * @return void
     */
    public function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->ajax()) {
            return response()->json(['error' => 'Unauthenticated.'], 401);
        }

        if (Cookie::get('status') == 'admin') {
            Cookie::queue(Cookie::forget('status'));

            $this->setAuthLogStatusToLogout();

            return redirect()
                ->guest(route('login.form'))
                ->with('error', Lang::get('auth.expired'));
        }

        return redirect()->guest(route('login.form'));
    }

    protected function setAuthLogStatusToLogout()
    {
        $session_id = Cookie::get('session_id');
        $auth_log = AuthenticationLog::where('session_id', $session_id)->first();

        if ($auth_log) {
            $auth_log->logout_at = now();
            $auth_log->duration = Carbon::parse($auth_log->login_at)->diffAsCarbonInterval();
            $auth_log->login_status = 'Logged Out';

            $auth_log->save();

            Cookie::queue(Cookie::forget('session_id'));
        }
    }
}
