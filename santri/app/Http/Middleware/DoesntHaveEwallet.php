<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DoesntHaveEwallet
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()->ewallet()->exists()) {
            return redirect()->route('ewallet.index');
        }

        return $next($request);
    }
}
