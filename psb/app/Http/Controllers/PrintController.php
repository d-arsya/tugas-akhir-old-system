<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\SettingAnnc;
use App\Models\SettingForm;
use App\Models\SettingSchool;
use Illuminate\Http\Request;

class PrintController extends Controller
{
    /**
     * Menampilkan bukti penerimaan
     *
     * @param  \App\Models\Member $registrant
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function printApprovalProof(Member $registrant)
    {
        return view('print.registration-accepted', [
            'setting_school' => SettingSchool::first(),
            'setting_annc' => SettingAnnc::first(),
            'registrant' => $registrant
        ]);
    }

    /**
     * Menampilkan bukti penolakan
     *
     * @param  \App\Models\Member $registrant
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function printRejectedProof(Member $registrant)
    {
        return view('print.registration-rejected', [
            'setting_school' => SettingSchool::first(),
            'setting_annc' => SettingAnnc::first(),
            'registrant' => $registrant
        ]);
    }

    /**
     * Menampilkan bukti penolakan tes indent
     *
     * @param  \App\Models\Member $registrant
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function printIndentRejectedProof(Member $registrant)
    {
        return view('print.registration-indent-failed', [
            'setting_school' => SettingSchool::first(),
            'setting_annc' => SettingAnnc::first(),
            'registrant' => $registrant
        ]);
    }
}
