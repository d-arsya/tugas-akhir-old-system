<?php

namespace App\Http\Traits;

use Illuminate\Support\Facades\Session;

trait DealingWithSession
{
    /**
     * Menghapus session berdasarkan nama
     *
     * @param  string $session_name
     * @return void
     */
    public function deleteSession(string $session_name)
    {
        Session::forget($session_name);
    }
}
