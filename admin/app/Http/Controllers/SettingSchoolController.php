<?php

namespace App\Http\Controllers;

use App\Models\Regency;
use App\Models\District;
use App\Models\Province;
use App\Models\SettingSchool;
use App\Http\Traits\UploadTraits;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Lang;
use App\Http\Requests\Setting\School;

class SettingSchoolController extends Controller
{
    use UploadTraits;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $settingSchool  = SettingSchool::first();

        return view('setting.school', [
            'school' => $settingSchool,
            'provinces' => Province::all(),
            'regencies' => Regency::where('province_id', $settingSchool->province_id)->get(),
            'districts' => District::where('regency_id', $settingSchool->regency_id)->get()
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\Setting\School  $request
     * @param  \App\Models\SettingSchool  $settingSchool
     *
     * @return \Illuminate\Http\Response
     */
    public function update(School $request, SettingSchool $school)
    {
        try {
            if ($request->empty_logo) {
                File::delete('storage/' . $school->logo);
                $school->logo = null;
                $school->save();
            }

            if ($request->empty_favicon) {
                File::delete('storage/' . $school->favicon);
                $school->favicon = null;
                $school->save();
            }

            if (!$school) {
                SettingSchool::create(
                    $request->except('logo', 'favicon')
                        + ['logo' => $this->uploadFile($request->logo)]
                        + ['favicon' => $this->uploadFile($request->favicon)]
                );
            } else {
                $image_data = array_filter(
                    [
                        'logo' => $this->uploadFile($request->logo),
                        'favicon' => $this->uploadFile($request->favicon)
                    ],
                    'strlen'
                );

                if (array_key_exists('logo', $image_data)) {
                    File::delete('storage/' . $school->logo);
                }

                if (array_key_exists('favicon', $image_data)) {
                    File::delete('storage/' . $school->favicon);
                }

                $updateData = $request->except('logo', 'favicon')
                    + $image_data;

                $school->fill($updateData);
                $school->save();
            }

            return response()->json([
                'message' => Lang::get('admin.update-success')
            ], 200);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json([
                'message' => Lang::get('admin.update-failed')
            ], 500);
        }
    }
}
