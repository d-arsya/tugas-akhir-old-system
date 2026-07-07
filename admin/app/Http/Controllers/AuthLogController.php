<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthLogController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('can:do-as-superadmin');
    }

    /**
     * Menampilkan halaman dashboard
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index(Request $request)
    {
        return view('auth-log.index');
    }

    /**
     * Data authentication log
     *
     * @return json
     */
    public function list(Request $request)
    {
        $this->middleware('can:do-as-superadmin');

        $logs = DB::table('auth_logs')->latest()->get();

        $no = 0;
        $data = array();
        foreach ($logs as $log) {
            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $log->email;
            $row[] = $this->manuallyGetBrowserName($log->user_agent);
            $row[] = $log->os;
            $row[] = $log->duration;
            $row[] = Carbon::parse($log->login_at)->diffForHumans();
            $row[] = formatDate($log->login_at, 'd F Y \j\a\m H:i:m');
            $row[] = formatDate($log->logout_at, 'd F Y \j\a\m H:i:m');
            $row[] = $log->login_status;
            $data[] = $row;
        }

        return response()->json([
            "data" => $data
        ]);
    }

    /**
     * Mengambil nama browser dari user agent
     *
     * @param mixed $user_agent
     *
     * @return mixed
     */
    protected function getBrowserName($user_agent)
    {
        try {
            $array_data = get_browser($user_agent);

            return optional($array_data)->browser;
        } catch (\Throwable $th) {
            return $user_agent;
        }
    }

    /**
     * Mengambil nama browser secara manual
     *
     * @param  string $user_agent
     * @return string
     */
    protected function manuallyGetBrowserName($user_agent)
    {
        if (strpos($user_agent, 'MSIE') !== FALSE) {
            $browser = 'Microsoft Internet Explorer';
        } elseif (strpos($user_agent, 'Chrome') !== FALSE) {
            $browser = 'Google Chrome';
        } elseif (strpos($user_agent, 'Firefox') !== FALSE) {
            $browser = 'Mozilla Firefox';
        } elseif (strpos($user_agent, 'Opera') !== FALSE) {
            $browser = 'Opera';
        } elseif (strpos($user_agent, 'Safari') !== FALSE) {
            $browser = 'Apple Safari';
        } else {
            $browser = 'Tidak diketahui';
        }

        return $browser;
    }

    /**
     * Create link to edit user
     *
     * @param mixed $user
     *
     * @return string
     */
    protected function userLink($user)
    {
        if (!$user) {
            return "";
        }

        $route = "";

        if ($user->isSuperadmin()) {
            $route = route('setting.myProfile');
        } else {
            $route = route('user.edit', $user->id);
        }

        return "<a href='{$route}'>{$user->name}</a>";
    }
}
