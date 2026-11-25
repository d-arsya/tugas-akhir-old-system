<?php

namespace App\Http\Controllers;

use App\Http\Requests\SettingRequest;
use App\Http\Traits\UploadTrait;
use App\Models\Member;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    use UploadTrait;

    /**
     * Show the application setting.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $setting = Setting::first();

        return view('setting.setting', compact('setting'));
    }

    /**
     * Update MyProfile Data
     *
     * @param Member $request
     *
     * @return void
     */
    public function updateMyProfile(Request $request)
    {
        $request->validate(
            ['name' => 'required|string'],
            [],
            ['name' => 'nama']
        );

        try {
            auth()->user()->update([
                'fullname' => $request->name
            ]);
            return response()->json(['message' => 'Data berhasil diupdate.'], 200);
        } catch (\Throwable $th) {
            // return response()->json(['message' => $th->getMessage()], 500);
            return response()->json(['message' => 'Data gagal diupdate.'], 500);
        }
    }

    /**
     * Update Account Data
     *
     * @param Member $request
     *
     * @return void
     */
    public function updateSetting(SettingRequest $request)
    {
        try {
            if ($request->filled('password')) {
                auth()->user()->update([
                    'password' => Hash::make($request->password),
                ]);
            }

            return response()->json(['message' => 'Data berhasil diupdate.'], 200);
        } catch (\Throwable $th) {
            // return response()->json(['message' => $th->getMessage()], 500);
            return response()->json(['message' => 'Data gagal diupdate.'], 500);
        }
    }

    /**
     * Mengaktifkan / menonaktifkan 2 factor authentication
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function update2faStatus(Request $request)
    {
        $request->validate([
            'enabled_2fa' => 'required|boolean'
        ]);

        try {
            $setting = auth()->user();

            $setting->update([
                'enabled_2fa' => $request->enabled_2fa
            ]);

            return response()->json(['message' => 'Data berhasil diupdate.'], 200);
        } catch (\Throwable $th) {
            // return response()->json(['message' => $th->getMessage()], 500);
            return response()->json(['message' => 'Data gagal diupdate.'], 500);
        }
    }
}
