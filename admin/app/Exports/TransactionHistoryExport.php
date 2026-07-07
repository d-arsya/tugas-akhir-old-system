<?php

namespace App\Exports;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class TransactionHistoryExport implements FromView, WithColumnFormatting, WithEvents
{
    protected Collection $transactions;

    protected Request $request;

    protected string $status;

    protected $type = null;

    private int $transactionsTotal = 0;

    protected string $dateSuffix;

    protected string $typeSuffix;

    protected string $statusSuffix;

    public function __construct(Collection $transactions, Request $request, $type, string $dateSuffix, string $typeSuffix, string $statusSuffix)
    {
        $this->transactions = $transactions;
        $this->request = $request;
        $this->type = $type;
        $this->dateSuffix = $dateSuffix;
        $this->typeSuffix = $typeSuffix;
        $this->statusSuffix = $statusSuffix;
        $this->getTotalTransaction();
    }

    public function columnFormats(): array
    {
        return [
            'B' => '0',
        ];
    }

    public function getTotalTransaction()
    {
        foreach ($this->filteredTransactions() as $transaction) {
            $this->transactionsTotal += $transaction['total_items_price'];
        }
    }

    public function registerEvents(): array
    {
        if ($this->type == 'purchase' || $this->request->type == 'purchase') {
            $minimumRow = 4;
            $currentRow = $minimumRow;
            $rowsToDelete = [];

            foreach ($this->transactions as $i => $transaction) {
                $itemsCount = $transaction->ewalletTransactionItems->count();
                $currentRow += $itemsCount > 0 ? $itemsCount : 1;
                if ($itemsCount > 1) {
                    array_push($rowsToDelete, $currentRow);

                    continue;
                }
                if ($i == 0) {
                    $currentRow -= 1;
                }
            }

            return [
                AfterSheet::class => function (AfterSheet $event) use ($rowsToDelete) {
                    $sheet = $event->sheet->getDelegate();

                    foreach ($rowsToDelete as $i => $row) {
                        $sheet->removeRow($row);
                    }
                },
            ];
        } else {
            return [];
        }
    }

    public function view(): View
    {
        return view('export.transaction-history', [
            'type' => $this->request->ewallet_type ?? $this->type,
            'transactions' => $this->filteredTransactions(),
            'transactionsTotal' => $this->transactionsTotal,
            'transactionType' => $this->typeLabel($this->request->ewallet_type ?? $this->type),
            'dateSuffix' => $this->dateSuffix,
            'typeSuffix' => $this->typeSuffix,
            'statusSuffix' => $this->statusSuffix,
        ]);
    }

    protected function typeLabel($type)
    {
        switch ($type) {
            case 'purchase': return 'JUAL BELI';
            case 'income': return 'ISI SALDO';
            case 'expense': return 'TARIK SALDO';
            default: return 'SEMUA TRANSAKSI';
        }
    }

    protected function filteredTransactions()
    {
        return $this->transactions
            ->when($this->request->ewallet_status != null, fn ($query) => $query->where('status', $this->request->ewallet_status))
            ->when($this->request->ewallet_search != null, fn ($query) => $query
                ->filter(fn ($value, $key) => str_contains($value->code, $this->request->ewallet_search) ||
                    str_contains($value->payment_method, $this->request->ewallet_search) ||
                    str_contains($value->name, $this->request->ewallet_search) ||
                    str_contains($value->total_items_price, $this->request->ewallet_search)
                )
            )
            ->when($this->request->ewallet_type != null, fn ($query) => $query->where('type', $this->request->ewallet_type))
            ->when($this->type != null, fn ($query) => $query->where('type', $this->type));
    }

    protected function statusLabelText($status)
    {
        switch ($status) {
            case 'waiting': return 'Menunggu';
            case 'valid': return 'Berhasil';
            case 'invalid': return 'Gagal';
            case 'process': return 'Diproses';
            default: return '';
        }
    }
}
