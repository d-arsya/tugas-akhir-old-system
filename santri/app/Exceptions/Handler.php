<?php

namespace App\Exceptions;

use mysqli;
use Throwable;
use PDOException;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\AuthenticationLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Illuminate\Auth\Access\AuthorizationException;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var string[]
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var string[]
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

        if (Cookie::get('status') === 'admin') {
            Cookie::queue(Cookie::forget('status'));
            return redirect()
                ->guest(route('login.form'))
                ->with('error', Lang::get('auth.expired'));
        }

        return redirect()->guest(route('login.form'));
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

            abort(419);
        }

        if ($exception instanceof MethodNotAllowedHttpException) {
            if (!$request->ajax()) {
                abort(404);
            }
        }

        if ($exception instanceof AuthorizationException) {
            if (!$request->ajax()) {
                abort(403);
            }

            return response()->json([
                'message' => __('This action is unauthorized.')
            ], 403);
        }

        if ($exception instanceof PDOException) {
            if (!$request->ajax()) {
                $servername = config('database.connections.pgsql.host');
                $username = config('database.connections.pgsql.username');
                $password = config('database.connections.pgsql.password');
                $db_name = config('database.connections.mysql.database');

                try {
                    // Create connection
                    $conn = new mysqli($servername, $username, $password);
                } catch (\Throwable $th) {
                    return redirect('/database-not-found');
                }

                if (!$conn->select_db($db_name)) {
                    // Create database
                    $sql = "CREATE DATABASE " . $db_name;
                    $conn->query($sql);

                    // Roll back all migrations and migrate them again
                    Artisan::call('migrate:refresh');

                    // Fill tables with user seeds
                    Artisan::call('db:seed --class=UserSeeder');
                    Artisan::call('db:seed --class=ErrorPageEditorSeeder');
                    Artisan::call('db:seed --class=SettingSeeder');
                }

                return redirect('/');
            }
        }

        return parent::render($request, $exception);
    }
}
