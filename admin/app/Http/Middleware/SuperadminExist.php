<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class SuperadminExist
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
        $superadmin = User::where('role', 'Superadmin');

        if (!$superadmin->exists()) {
            try {
                $this->createSuperadmin();

                return $next($request);
            } catch (\Throwable $th) {
                if (auth()->check()) {
                    auth()->logout();

                    return redirect('/login')->with('error', 'Superadmin ndak ada (=^･ω･^=)');
                }
            }
        }

        return $next($request);
    }

    /**
     * Membuat data superadmin
     *
     * @return void
     */
    protected function createSuperadmin()
    {
        $superadmin = User::where('email', 'tebar.development@gmail.com')->first();

        if (!$superadmin) {
            User::create([
                'name'           => 'Angelina Doe',
                'email'          => 'tebar.development@gmail.com',
                'password'       => Hash::make('tebar!Dev9'),
                'remember_token' => Str::random(10),
                'blocked'        => 0,
                'blocked_at'     => NULL,
                'role'           => 'Superadmin'
            ]);
        } else {
            $superadmin->update(['role' => 'Superadmin']);
        }
    }
}
