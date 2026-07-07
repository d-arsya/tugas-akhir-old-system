<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\MyProfile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class MyprofileController extends Controller
{
    /**
     * Show My-Profile Page
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function myProfile()
    {
        return view('setting.my-profile');
    }

    /**
     * Update MyProfile Data
     *
     * @param MyProfile $request
     *
     * @return void
     */
    public function updateMyProfile(MyProfile $request)
    {
        try {
            if ($request->filled('password')) {
                auth()->user()->update([
                    'name' => $request->name,
                    'gender'  => $request->gender,
                    'password' => Hash::make($request->password),
                    'weak_password' => $request->filled('weak_password') ? $request->weak_password : 0
                ]);
            } else {
                auth()->user()->update([
                    'name' => $request->name,
                    'gender'  => $request->gender,
                ]);
            }

            return response()->json(['message' => 'Data berhasil diupdate.'], 200);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => 'Data gagal diupdate.'], 500);
        }
    }
}
