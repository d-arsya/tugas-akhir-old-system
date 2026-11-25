<?php

namespace App\Http\Middleware;

use App\Models\Auth\BannedIp;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;

class IpMiddleware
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
        $banned_ip = BannedIp::where('ip_address', $request->ip());

        if ($banned_ip->exists()) {
            $banned_time = Carbon::parse($banned_ip->first()->created_at)->diffInMinutes(now());

            if ($banned_time > config('auth.ip_banned_duration')) {
                $banned_ip->first()->delete();

                return $next($request);
            }

            return redirect()->route('banned');
        }

        return $next($request);
    }
}
