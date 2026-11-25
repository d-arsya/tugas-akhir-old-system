<?php

namespace App\Http\Controllers\Register;

use App\Models\Member;
use App\Models\SettingSchool;
use App\Http\Controllers\Controller;

class SuccessController extends Controller
{
    /**
     * Menampilkan halaman pendaftaran berhasil
     *
     * @param  mixed $id [registrant id]
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function showSuccessPage($id)
    {
        $registrant = Member::findOrFail($id);
        return view('register.success', [
            'registrant' => $registrant
        ]);
    }

    /**
     * Menampilkan halaman bukti pendaftaran berhasil
     *
     * @param  mixed $id [registrant id]
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function showRegistrationProof($id)
    {
        $registrant = Member::findOrFail($id);
        return view('print.registration', [
            'registrant' => $registrant,
            'setting_school' => SettingSchool::first(),
        ]);
    }
}
