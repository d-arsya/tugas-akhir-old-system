<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\SettingRequest;

class SettingController extends Controller
{
    /** Show the application setting. */
    public function index()
    {
        return view('setting.index');
    }

    /** Update Account Data */
    public function update(SettingRequest $request)
    {
        try {
            if ($request->filled('password')) {
                $request->user()->update([
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                ]);
            } else if($request->filled('email')) {
                if($request->user()->email != $request->email) {
                    $request->user()->update([
                        'email' => $request->email,
                        'email_verified_at' => null,
                    ]);
                    $request->user()->sendEmailVerificationNotification();
                }
            }


            return response()->json(['message' => 'Data berhasil diupdate.'], 200);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => 'Data gagal diupdate.'], 500);
        }
    }

    public function resend(Request $request)
    {
        $request->user()->sendEmailVerificationNotification();

        return redirect()->back();
    }

    /** Mengaktifkan / menonaktifkan 2 factor authentication */
    public function updateTwoFactor(Request $request)
    {
        $request->validate([
            'enabled_2fa' => 'required|boolean'
        ]);

        try {
            $setting = $request->user();

            $setting->update([
                'enabled_2fa' => $request->enabled_2fa
            ]);

            return response()->json(['message' => 'Data berhasil diupdate.'], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Data gagal diupdate.'], 500);
        }
    }
}
