<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ewallet extends Model
{
    use HasFactory;

    protected $guarded = [];

    /** Relasi polymorphic dengan model (Student || Merchant) */
    public function ewalletable()
    {
        return $this->morphTo();
    }

    /** Relasi one to many dengan EwalletTransaction */
    public function ewalletTransactions()
    {
        return $this->hasMany(EwalletTransaction::class);
    }

    /** Mengambil total saldo ewallet */
    public function getTotalSaldoAttribute()
    {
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
                return $query->where('ewallet_id', auth()->user()->ewallet->id);
            })
            ->get()
            ->sum('total_items_price');

        return $totalValidIncome - $totalValidExpense - $totalValidPurchase;
    }
}
