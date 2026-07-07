<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Development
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
        if (env('APP_DEBUG') === 'true') {
            return $next($request);
        }

        abort(404);
    }
}
