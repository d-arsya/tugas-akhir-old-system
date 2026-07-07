<?php

namespace App\Http\Controllers;

use App\Models\SettingAnnc;
use App\Models\SettingForm;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        return view('dashboard.index', [
            'setting_annc' => SettingAnnc::first(),
            'registrant_status' => $this->getRegistrantStatus()
        ]);
    }

    /**
     * Method getRegistrantStatus
     *
     * @return string
     */
    protected function getRegistrantStatus()
    {
        if (auth()->user()->data_validation == 'invalid') {
            return 'invalid';
        }

        if (auth()->user()->data_validation == 'fixed') {
            return 'fixed';
        }

        if (auth()->user()->approval_status == 'approve') {
            return 'approve';
        }

        if (auth()->user()->approval_status == 'reject') {
            return 'failed';
        }

        if (auth()->user()->indent_test == 'failed' && auth()->user()->regular_test == null) {
            return 'indent failed';
        }

        return 'wait';
    }
}
