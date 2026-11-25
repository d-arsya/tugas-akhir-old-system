<?php

namespace App\Http\Controllers;

use App\Models\SettingForm;
use App\Http\Requests\Setting\Form;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Lang;
use App\Http\Services\SettingFormService;

class SettingFormController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $setting_forms = SettingForm::orderBy('id')->get();

        return view('setting.form', [
            'personal_datas' => $setting_forms->whereIn('id', range(1, 13)),
            'previous_schools' => $setting_forms->whereIn('id', range(19, 21)),
            'identity_numbers' => $setting_forms->whereIn('id', range(14, 18)),
            'health_datas' => $setting_forms->where('sub_group', 'data kesehatan kamu'),
            'achievments' => $setting_forms->where('sub_group', 'prestasi belajar yang pernah kamu raih'),
            'religious_achievments' => $setting_forms->where('sub_group', 'prestasi dinniyah'),
            'gifts' => $setting_forms->where('sub_group', 'bakat menonjol lain beserta prestasi'),
            'family_datas'   => $setting_forms->where('sub_group', 'ayah kandung & ibu kandung'),
            'family_address' => $setting_forms->where('sub_group', 'alamat orang tua'),
            'guardian_datas' => $setting_forms->where('sub_group', 'identitas wali'),
            'guardian_address' => $setting_forms->where('sub_group', 'alamat wali'),
            'attachments' => $setting_forms->where('group', 'attachment data'),
            'alphabet_identity' => SettingFormService::alpabhetIcon($setting_forms, 'identity data'),
            'alphabet_family' => SettingFormService::alpabhetIcon($setting_forms, 'family data'),
            'alphabet_guardian' => SettingFormService::alpabhetIcon($setting_forms, 'guardian data')
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\Setting\Form  $request
     * @param  \App\Models\SettingForm  $settingForm
     * @return \Illuminate\Http\Response
     */
    public function update(Form $request, SettingForm $form)
    {
        try {
            $form->update($request->validated());

            return response()->json([
                'id' => $form->id,
                'view' => $this->index()->render(),
                'message' => Lang::get('admin.update-success')
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => Lang::get('admin.update-failed')
            ], 500);
        }
    }
}
