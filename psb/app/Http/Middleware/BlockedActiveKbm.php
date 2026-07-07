<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Lang;

class BlockedActiveKbm
{
    /**
     * Siswa tidak akan bisa login ketika tahun ajaran sudah berjalan.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $active_kbm = AcademicYear::find(auth()->user()->academic_year_id)->active_kbm;

        if ($active_kbm < now()) {
            if ($request->ajax()) {
                auth()->logout();
                return response()->json([
                    'status' => 'kbm_already_started',
                    'message' => [
                        'error' => [Lang::get('auth.active-kbm.banned')]
                    ]
                ], 404);
            }

            auth()->logout();

            return redirect()->route('login.form')->withError(Lang::get('auth.active-kbm.banned'));
        }

        return $next($request);
    }
}
