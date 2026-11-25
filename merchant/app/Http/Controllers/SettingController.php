<?php

namespace App\Http\Controllers;

use App\Http\Traits\UploadTraits;
use Arr;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Log;

use function PHPSTORM_META\map;

class SettingController extends Controller
{
    use UploadTraits;

    /** Show the application setting. */
    public function index()
    {
        return view('setting.index');
    }

    /** Update Account Data */
    public function update(Request $request)
    {
        try {
            if ($request->filled('password')) {
                $request->user()->update([
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                ]);
            } else if ($request->filled('email')) {
                if ($request->user()->email != $request->email) {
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

    /**
     * Resend email verification
     */
    public function resend(Request $request): RedirectResponse
    {
        $request->user()->sendEmailVerificationNotification();

        return redirect()->back();
    }

    /**
     * Update profile data
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $request->validate([
            'merchant_name'     => 'required|string|max:255',
            'phone'             => 'required|string|max:255',
            'address'           => 'required|string|max:255',
            'merchant-photo'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [], [
            'merchant_name'     => 'nama',
            'phone'             => 'no telepon',
            'address'           => 'alamat',
            'merchant-photo'    => 'foto',
        ]);

        try {
            auth()->user()->update(Arr::except($request->all(), ['merchant-photo']));

            if ($request->hasFile('merchant-photo')) {
                auth()->user()->update([
                    'photo' => $this->uploadFile($request->file('merchant-photo'), 'merchant-photo', auth()->user()),
                ]);
            }

            return response()->json([
                'message'   => 'Data berhasil diupdate.',
            ], 200);
        } catch (\Throwable $th) {
            info($th);

            return response()->json([
                'message'   => 'Data gagal diupdate.',
            ], 500);
        }
    }

    /**
     * Update two factor switch
     */
    public function updateTwoFactor(Request $request): JsonResponse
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
