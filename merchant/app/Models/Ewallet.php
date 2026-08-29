<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ewallet extends Model
{
    use HasFactory;

    /**
     * Define fillable columns.
     */
    protected $fillable = [
        'unique_id',
        'pin',
        'is_active',
        'total_balance',
    ];

    /**
     * Define relationship with ewallet transactions table.
     */
    public function ewalletTransactions(): HasMany
    {
        return $this->hasMany(EwalletTransaction::class);
    }

    /**
     * Define morph to relationship for ewallet instance.
     */
    public function ewalletable(): MorphTo
    {
        return $this->morphTo();
    }

    /** Mengambil total saldo ewallet */
    public function getTotalSaldoAttribute(): int
    {
        if ($this->ewalletable instanceof Student) {
            $totalValidIncome = $this->ewalletTransactions()->where([
                'type' => 'income',
                'status' => 'valid',
            ])->sum('amount');

            $totalValidExpense = $this->ewalletTransactions()->where([
                'type' => 'expense',
                'status' => 'valid',
            ])->sum('amount');

            $totalValidPurchase = EwalletTransaction::where('type', 'purchase')
                ->where('status', 'valid')
                ->whereHas('ewalletTransactionDetail', function ($query) {
                    return $query->where('ewallet_id', $this->id);
                })
                ->get()
                ->sum('total_items_price');

            return $totalValidIncome - $totalValidExpense - $totalValidPurchase;
        } elseif ($this->ewalletable instanceof Merchant) {
            $dataMerchant = DB::table('ewallet_transactions')
    ->selectRaw("
        COALESCE(
            SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) -
            SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) +
            SUM(CASE WHEN type = 'purchase' THEN COALESCE(sum_items_price, 0) ELSE 0 END),
            0
        ) AS total_amount
    ")
    ->leftJoinSub(function ($query) {
        $query->selectRaw('ewallet_transaction_id, SUM(price) AS sum_items_price')
            ->from('ewallet_transaction_items')
            ->groupBy('ewallet_transaction_id');
    }, 'G1', function ($join) {
        $join->on('ewallet_transactions.id', '=', 'G1.ewallet_transaction_id');
    })
    ->where('status', 'valid')
    ->where('ewallet_id', $this->id)
    ->groupBy('status')
    ->first();

            return $dataMerchant->total_amount ?? 0;

                // $totalValidIncome = $this->ewalletTransactions()->where([
                //     'type' => 'income',
                //     'status' => 'valid',
                //     ])->sum('amount');

                // $totalValidExpense = $this->ewalletTransactions()->where([
                //     'type' => 'expense',
                //     'status' => 'valid',
                //     ])->sum('amount');

                // $totalSales = $this->ewalletTransactions()->where([
                //     'type' => 'purchase',
                //     'status' => 'valid',
                //     ])->get()->sum('total_items_price');

                // return ($totalValidIncome - $totalValidExpense + $totalSales);
        } else {
            return 0;
        }
    }
}
