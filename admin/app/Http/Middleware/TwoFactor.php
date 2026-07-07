<?php

namespace App\Http\Middleware;

use App\Models\AuthenticationLog;
use App\Models\Setting;
use App\Traits\LogTrait;
use Closure;
use Illuminate\Http\Request;

class TwoFactor
{
    use LogTrait;

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();
        $setting = Setting::first();

        if(
            auth()->check()
            && $user->twoFactors->contains('two_factor_ip', $request->ip())
            && optional($user->twoFactors->where('two_factor_ip', $request->ip())->first())->two_factor_code
            && $setting->enabled_2fa === 1
        )
        {
            $two_factor = $user->twoFactors->where('two_factor_ip', $request->ip())->first();

            if($two_factor->two_factor_expires_at->lt(now()))
            {
                $user->deleteTwoFactorCode($request->ip());
                auth()->logout();

                $this->setLastLogStatusTo($user, 'Verification');

                return redirect()->route('login.form')
                    ->with('error', 'The two factor code has expired. Please login again.');
            }

            if(!$request->is('verify*'))
            {
                return redirect()->route('verify.index');
            }
        }

        return $next($request);
    }
}
