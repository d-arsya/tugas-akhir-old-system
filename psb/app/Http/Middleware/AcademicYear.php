<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\AcademicYear as AYM;
use Illuminate\Http\Request;

class AcademicYear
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
        $academic_year = AYM::where('status', 1)->with(['levels' => function ($q) {
            $q->where('status', 'show');
        }]);

        session(['academic_year' => $academic_year->orderBy('year', 'desc')->first()]);

        if (!$academic_year->exists()) {
            return redirect()->route('register.email');
        }

        return $next($request);
    }
}
