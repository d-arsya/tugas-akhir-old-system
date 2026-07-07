<?php

namespace App\Exceptions;

use Throwable;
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
            return redirect()
                ->guest(route('login.form'))
                ->with('error', Lang::get('auth.expired'));
        }

        return redirect()->guest(route('login.form'));
    }

    /**
     * Custom Method render
     *
     * @param  mixed $request
     * @param  Throwable $throw
     *
     * @return void
     */
    public function render($request, Throwable $throw)
    {
        if (!$request->expectsJson() && $throw instanceof MethodNotAllowedHttpException) {
            abort(404);
        }

        if ($throw instanceof TokenMismatchException) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'session_expired',
                    'message' => [
                        'error' => [Lang::get('auth.expired')]
                    ]
                ], 404);
            }
        }

        return parent::render($request, $throw);
    }
}
