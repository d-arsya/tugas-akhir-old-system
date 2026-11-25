<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class EwalletsExport implements FromView, ShouldAutoSize
{
    /**
     * Define ewallets property.
     */
    protected Collection $ewallets;

    protected string $memberSuffix;

    protected string $statusSuffix;

    /**
     * Define constructor.
     */
    public function __construct(Collection $ewallets, string $memberSuffix, string $statusSuffix)
    {
        $this->ewallets = $ewallets;
        $this->memberSuffix = $memberSuffix;
        $this->statusSuffix = $statusSuffix;
    }

    /**
     * Define view implement.
     */
    public function view(): View
    {
        return view('export.ewallet', [
            'ewallets' => $this->ewallets,
            'ewalletsTotalSaldo' => $this->ewallets->sum('total_balance'),
            'memberSuffix' => $this->memberSuffix,
            'statusSuffix' => $this->statusSuffix,
        ]);
    }
}
