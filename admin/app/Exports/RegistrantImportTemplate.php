<?php

namespace App\Exports;

use App\Models\SettingForm;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RegistrantImportTemplate implements FromView, WithStyles, ShouldAutoSize
{
    /**
     * @return View
     */
    public function view(): View
    {
        $setting_forms = SettingForm::all();

        return view('export.registrant-import-template', [
            'setting_forms' => $setting_forms
        ]);
    }

    /**
     * Custom styling for export
     *
     * @param  \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet) {
        return [
            '2' => [
                'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
            ],
            '3' => [
                'alignment' => ['horizontal' => 'center'],
            ]
        ];
    }
}
