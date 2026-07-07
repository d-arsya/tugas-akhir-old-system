<?php

namespace App\Exports;

use App\Models\Registrant;
use App\Models\SettingForm;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class RegistrantExport implements FromView
{
    /**
     * Status penerimaan pendaftar
     *
     * @var mixed
     */
    public $approval_status;

    /**
     * Data tahun ajaran
     *
     * @var mixed
     */
    public $academic_year;

    /**
     * __construct
     *
     * @param  string $approval_status
     * @param  mixed $academic_year
     * @return void
     */
    public function __construct($academic_year, $approval_status = null)
    {
        $this->approval_status = $approval_status;
        $this->academic_year = $academic_year;
    }

    /**
     * @return Illuminate\Contracts\View\View
     */
    public function view(): View
    {
        return view('export.registrant', [
            'registrants' => $this->getRegistrants(),
            'academic_year' => $this->academic_year,
            'title' => exportTitleRegistrant($this->approval_status),
            'setting_forms' => SettingForm::all()
        ]);
    }

    /**
     * Mengambil data pendaftar
     *
     * @return Collection
     */
    protected function getRegistrants()
    {
        if (!$this->approval_status) {
            return $this->academic_year->registrants;
        }

        if ($this->approval_status == 'wait') {
            return $this->academic_year
                        ->load(['registrants' => function ($query) {
                            $query
                                ->whereNull('approval_status')
                                ->orWhere('approval_status', 'wait')
                                ->count();
                        }])->registrants;
        }

        return $this->academic_year->registrants()->where("approval_status", $this->approval_status)->get();
    }
}
