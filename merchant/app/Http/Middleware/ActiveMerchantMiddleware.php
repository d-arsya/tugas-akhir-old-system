<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Lang;
use Symfony\Component\HttpFoundation\Response;

class ActiveMerchantMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->user()->is_blocked) {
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
