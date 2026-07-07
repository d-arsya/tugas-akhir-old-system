<?php

namespace App\Exports;

use App\Models\SettingForm;
use App\Models\AcademicYear;
use App\Models\StudentGrade;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentExport implements FromView, WithStyles
{
    /**
     * Tahun ajaran
     *
     * @var mixed
     */
    protected $academic_year;

    /**
     * kelas
     *
     * @var mixed
     */
    protected $grade;

    /**
     * ID jenjang
     *
     * @var mixed
     */
    protected $level_id;

    /**
     * Konstruktor
     *
     * @param  mixed $academic_year
     * @param  mixed $grade
     * @param  mixed $level_id
     * @return void
     */
    public function __construct(AcademicYear $academic_year, $grade, $level_id)
    {
        $this->academic_year = $academic_year;
        $this->grade = $grade;
        $this->level_id = $level_id;
    }

    /**
     * @return \Illuminate\Contracts\View\View
     */
    public function view(): View
    {
        $setting_forms = SettingForm::all();
        return view('export.student', [
            'student_grades' => StudentGrade::query()
                ->where('current_academic_year', $this->academic_year->year)
                ->where([
                    'grade' => $this->grade,
                    'level_id' => $this->level_id
                ])
                ->latest()
                ->get(),
            'academic_year' => $this->academic_year->year,
            'grade'         => $this->grade,
            'setting_forms' => $setting_forms,
            'column_count'  => $this->getColumnCount($setting_forms)
        ]);
    }

    /**
     * Custom style
     *
     * @param  \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        $initial_row = 5;
        $student_grade = StudentGrade::query()
            ->where('current_academic_year', $this->academic_year->year)
            ->where([
                'grade' => $this->grade,
                'level_id' => $this->level_id
            ])
            ->latest()
            ->get();
        $setting_forms = SettingForm::all();
        $alphabet = range('A', 'Z');
        $end_letter = $alphabet[$this->getColumnCount($setting_forms) - 1];

        $border_cell = 'A' . $initial_row . ':' . $end_letter . ($initial_row + $student_grade->count());

        return [
            'A' => ['alignment' => ['vertical' => 'center']],
            'B' => ['alignment' => ['vertical' => 'center']],
            'C' => ['alignment' => ['vertical' => 'center']],
            'D' => ['alignment' => ['vertical' => 'center', 'wrapText' => true]],
            'E' => ['alignment' => ['vertical' => 'center', 'wrapText' => true]],
            'F' => ['alignment' => ['vertical' => 'center', 'wrapText' => true]],
            'G' => ['alignment' => ['vertical' => 'center']],
            'H' => ['alignment' => ['vertical' => 'center']],
            'I' => ['alignment' => ['vertical' => 'center']],
            'J' => ['alignment' => ['vertical' => 'center']],
            'K' => ['alignment' => ['vertical' => 'center']],
            'L' => ['alignment' => ['vertical' => 'center']],
            'M' => ['alignment' => ['vertical' => 'center']],
            'N' => ['alignment' => ['vertical' => 'center']],
            'O' => ['alignment' => ['vertical' => 'center']],
            'P' => ['alignment' => ['vertical' => 'center']],
            'Q' => ['alignment' => ['vertical' => 'center']],
            'R' => ['alignment' => ['vertical' => 'center']],
            'S' => ['alignment' => ['vertical' => 'center']],
            'T' => ['alignment' => ['vertical' => 'center']],
            'U' => ['alignment' => ['vertical' => 'center', 'wrapText' => true]],
            $border_cell => ['borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]]
        ];

        // BACKUP
        // return $sheet
        //     ->getStyle('A:H')
        //     ->getAlignment()
        //     ->applyFromArray(
        //         array('vertical' => 'center')
        //     )
        //     ->setWrapText(true);
    }

    /**
     * Menghitung jumlah kolom untuk colspan title
     */
    protected function getColumnCount($setting_forms)
    {
        $initial_count = 3;
        $list_id = [14, 5, 6, 13, 9, 10, 24, 19, 37, 41, 40, 43, 44, 48, 47, 50, 54, 58];
        foreach ($list_id as $index => $id) {
            getInputStatus($setting_forms, $id) ? $initial_count++ : false;
        }
        return $initial_count;
    }
}
