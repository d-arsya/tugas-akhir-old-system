<?php

namespace App\Http\Controllers;

use App\Notifications\InvalidDataNotification;
use App\Mail\Mailer;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class DemoEmailController extends Controller
{
    public function index(Request $request)
    {
        $data = [
            'name' => 'Doe',
        ];

        try {
            Mail::to('registrant.psb@mail.com')->send(new InvalidDataNotification($data));
            echo 'Email password kepada pendaftar berhasil dikirim bro..';
        } catch (\Exception $e) {
            echo 'Error - '.$e;
        }
    }
}
