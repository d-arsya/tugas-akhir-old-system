<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class AllTransactionHistoryExport implements WithMultipleSheets
{
    protected Collection $collection;

    protected Request $request;

    protected string $dateSuffix;

    protected string $typeSuffix;

    protected string $statusSuffix;

    public function __construct(Collection $collection, Request $request, string $dateSuffix, string $typeSuffix, string $statusSuffix)
    {
        $this->collection = $collection;
        $this->request = $request;
        $this->dateSuffix = $dateSuffix;
        $this->typeSuffix = $typeSuffix;
        $this->statusSuffix = $statusSuffix;
    }

    public function sheets(): array
    {
        return [
            new TransactionHistoryExport($this->collection, $this->request, 'income', $this->dateSuffix, 'ISI SALDO', $this->statusSuffix),
            new TransactionHistoryExport($this->collection, $this->request, 'expense', $this->dateSuffix, 'TARIK SALDO', $this->statusSuffix),
            new TransactionHistoryExport($this->collection, $this->request, 'purchase', $this->dateSuffix, 'JUAL BELI', $this->statusSuffix),
        ];
    }
}
