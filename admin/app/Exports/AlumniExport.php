<?php

namespace App\Exports;

use App\Models\Alumni;
use App\Models\SettingForm;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class AlumniExport implements FromView
{
    /**
     * Tahun kelulusan
     *
     * @var mixed
     */
    protected $graduation_year;

    /**
     * Konstruktor
     *
     * @param  mixed $graduation_year
     * @return void
     */
    public function __construct($graduation_year)
    {
        $this->graduation_year = $graduation_year;
    }

    /**
    * @return \Illuminate\Contracts\View\View
    */
    public function view(): View
    {
        return view('export.alumni', [
            'alumnis' => Alumni::query()
                ->whereYear('graduate_year', $this->graduation_year)
                ->latest()
                ->get(),
            'graduation_year' => $this->graduation_year,
            'setting_forms' => SettingForm::all()
        ]);
    }
}
