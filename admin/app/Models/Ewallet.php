<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Ewallet extends Model
{
    use HasFactory, Notifiable;

    /** The attributes that aren't mass assignable. */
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

    /** Relasi one to many dengan EwalletTransaction status process */
    public function processEwalletTransactions()
    {
        return $this->ewalletTransactions()->where('status', 'process');
    }

    /** Mengambil total saldo ewallet */
    public function getTotalSaldoAttribute()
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
            $totalValidIncome = $this->ewalletTransactions()->where([
                'type' => 'income',
                'status' => 'valid',
            ])->sum('amount');

            $totalValidExpense = $this->ewalletTransactions()->where([
                'type' => 'expense',
                'status' => 'valid',
            ])->sum('amount');

            $totalSales = $this->ewalletTransactions()->where([
                'type' => 'purchase',
                'status' => 'valid',
            ])->get()->sum('total_items_price');

            return $totalValidIncome - $totalValidExpense + $totalSales;
        } else {
            return 0;
        }
    }

    public function getEwalletUserTypeAttribute()
    {
        return $this->ewalletable instanceof (Merchant::class)
        ? 'Merchant'
        : ($this->ewalletable instanceof (Student::class)
        ? 'Santri'
        : 'Tidak ditemukan');
    }

    public function getEwalletUserNameAttribute()
    {
        return $this->ewalletable instanceof (Merchant::class)
        ? $this->ewalletable->name
        : ($this->ewalletable instanceof (Student::class)
        ? ($this->ewalletable->studentGrades()->where('grade_status', 'active')->exists()
        ? $this->ewalletable->studentGrades()->where('grade_status', 'active')->first()->fullname
        : $this->student_name)
        : 'Tidak ditemukan');
    }

    public function getEwalletTransactionsCountAttribute(): int
    {
        return $this->ewalletTransactions()->exists()
        ? $this->ewalletTransactions()->count()
        : 0;
    }

    /**
     * Define accessor for processed transaction items count attribute.
     */
    public function getProcessedTransactionsCountAttribute(): int
    {
        if ($this->ewalletable instanceof Student) {
            return $this->ewalletTransactions()->where('status', 'process')->count();
        } elseif ($this->ewalletable instanceof Merchant) {
            return $this->ewalletTransactions()->where('status', 'waiting')->count();
        }
    }
}
