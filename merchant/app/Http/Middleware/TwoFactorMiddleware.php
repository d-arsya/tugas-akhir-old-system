<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TwoFactorMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (
            auth()->check()
            && $user->twoFactors->contains('two_factor_ip', $request->ip())
            && optional($user->twoFactors->where('two_factor_ip', $request->ip())->first())->two_factor_code
        ) {
            $two_factor = $user->twoFactors->where('two_factor_ip', $request->ip())->first();

            if ($two_factor->two_factor_expires_at->lt(now())) {
                $user->deleteTwoFactorCode($request->ip());
                auth()->logout();

                return redirect()->route('login')
                    ->with('error', 'Kode two factor telah kedaluwarsa. Silakan login kembali.');
            }

            if (!$request->is('verify*')) {
                return redirect()->route('verify.index');
            }
        }

        return $next($request);
    }
}
