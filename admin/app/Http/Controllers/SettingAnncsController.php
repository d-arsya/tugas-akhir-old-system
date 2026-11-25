<?php

namespace App\Http\Controllers;

use App\Http\Requests\Setting\Announcement;
use App\Models\SettingAnncs;
use Illuminate\Support\Facades\Lang;

class SettingAnncsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('setting.annc', [
            'annc' => SettingAnncs::first()
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\Setting\Announcement $request
     * @param  \App\Models\SettingAnncs  $settingAnncs
     * @return \Illuminate\Http\Response
     */
    public function update(Announcement $request, SettingAnncs $announcement)
    {
        try {
            $announcement->update($request->validated());

            return response()->json([
                'message' => Lang::get('admin.update-success')
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ], 500);
            return response()->json([
                'message' => Lang::get('admin.update-failed')
            ], 500);
        }
    }
}
