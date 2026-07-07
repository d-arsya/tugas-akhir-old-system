<?php

namespace App\Exports;

use Illuminate\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ArrearReportExport implements FromView, WithStyles
{
    public $arrear_reports;

    protected $filters;

    public function __construct($arrear_reports, $filters)
    {
        $this->arrear_reports = $arrear_reports;
        $this->filters = $filters;
    }

    public function view(): View
    {
        return view('export.arrear-report', [
            'arrear_reports' => $this->arrear_reports,
            'filters' => $this->filters,
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        $start_column = 4;

        if (
            isset($this->filters['academic_year']) ||
            isset($this->filters['grade']) ||
            isset($this->filters['sub_grade'])
        ) {
            $start_column = 5;
        }

        $last_column = max($this->arrear_reports->count(), 1) + $start_column;

        return [
            'A'.$start_column.':H'.$last_column => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['argb' => '000000'],
                    ],
                ],
            ],

            'G'.($last_column + 1).':H'.($last_column + 1) => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['argb' => '000000'],
                    ],
                ],
            ],
        ];
    }
}
