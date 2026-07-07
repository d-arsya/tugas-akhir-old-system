<?php

namespace App\Exports;

use Illuminate\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DetailReportExport implements FromView, WithStyles
{
    public $detail_reports;

    protected $filters;

    public function __construct($detail_reports, $filters)
    {
        $this->detail_reports = $detail_reports;
        $this->filters = $filters;
    }

    public function view(): View
    {
        return view('export.detail-report', [
            'detail_reports' => $this->detail_reports,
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

        $last_column = max($this->detail_reports->count(), 1) + $start_column;

        return [
            'A'.$start_column.':I'.$last_column => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['argb' => '000000'],
                    ],
                ],
            ],

            'H'.($last_column + 1).':I'.($last_column + 1) => [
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
