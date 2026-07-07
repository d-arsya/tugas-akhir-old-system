<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class DemoEmailController extends Controller
{
    public function index(Request $request)
    {
        try {
            $member = Member::find($request->query('id'));
            $member->sendPasswordNotification();

            echo 'Email password kepada pendaftar berhasil dikirim bro..';
        } catch (\Exception $e) {
            echo 'Error - '.$e;
        }
    }
}
