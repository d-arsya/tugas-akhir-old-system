<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ActiveEwallet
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
        // Jika user belum memiliki ewallet maka akan diarahkan ke halaman pembuatan pin
        if (!$request->user()->ewallet()->exists()) {
            return redirect()->route('ewallet.createPin');
        }

        // Jika user sudah memiliki ewallet tapi tidak aktif maka akan diarahkan ke halaman inactive
        if (!$request->user()->ewallet()->first()->is_active) {
            return redirect()->route('ewallet.showInactivePage');
        }

        // // Jika setelah logout dari sistem maka user di haruskan login ewallet kembali
        if (!$request->session()->has('login_ewallet')) {
            return redirect()->route('ewallet.login');
        }

        return $next($request);
    }
}
