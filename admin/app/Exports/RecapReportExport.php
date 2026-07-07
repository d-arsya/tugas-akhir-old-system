<?php

namespace App\Exports;

use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RecapReportExport implements FromView, WithStyles
{
    public $recap_reports;
    
    public $first_reports;
    
    public $last_reports;

    protected $filters;

    public function __construct($recap_reports, $filters, $first_reports, $last_reports)
    {
        $this->recap_reports = $recap_reports;
        $this->first_reports = $first_reports;
        $this->last_reports = $last_reports;
        $this->filters = $filters;
    }

    public function view(): View
    {
        return view('export.recap-report', [
            'recap_reports' => $this->recap_reports,
            'first_reports' => $this->first_reports,
            'last_reports' => $this->last_reports,
            'filters' => $this->filters
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        $start_column = 4;

        if (
            $this->filters['academic_year'] ||
            $this->filters['grade'] ||
            $this->filters['sub_grade']
        ) {
            $start_column = 5;
        }

        $last_column = max($this->recap_reports->count(),1 ) + $start_column;

        return [
            'A' . $start_column . ':C' . $last_column => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['argb' => '000000'],
                    ],
                ],
            ],

            'B' . ($last_column + 1) . ':C' . ($last_column + 1) => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['argb' => '000000'],
                    ],
                ],
            ]
        ];
    }
}
