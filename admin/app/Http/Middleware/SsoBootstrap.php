<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\NewAdminSsoService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SsoBootstrap
{
    /**
     * Auto-login the matching local user when the browser carries a valid
     * refresh_token cookie from the new admin app but no Laravel session yet.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('web')->check()) {
            $refreshToken = $request->cookie('refresh_token');

            if ($refreshToken) {
                $result = app(NewAdminSsoService::class)->refresh($refreshToken);
                $email = $result['user']['email'] ?? null;

                if ($email) {
                    $localUser = User::where('email', $email)->first();

                    if ($localUser && !$localUser->is_blocked) {
                        Auth::guard('web')->login($localUser);
                        $request->session()->regenerate();
                    }
                }
            }
        }

        return $next($request);
    }
}
