<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Lang;

class ActiveMember
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (auth()->user()->blocked) {
            if ($request->ajax()) {
                auth()->logout();
                return response()->json([
                    'status' => 'session_expired',
                    'message' => [
                        'error' => [Lang::get('auth.banned')]
                    ]
                ], 404);
            }

            auth()->logout();

            return redirect()->route('login.form')->withError(Lang::get('auth.banned'));
        }

        return $next($request);
    }
}
