<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EwalletTransactionDetail extends Model
{
    use HasFactory;

    /**
     * Define belongs to relationship with ewallet transaction.
     */
    public function ewalletTransaction(): BelongsTo
    {
        return $this->belongsTo(EwalletTransaction::class);
    }

    /**
     * Define belongs to relationship with ewallet.
     */
    public function ewallet(): BelongsTo
    {
        return $this->belongsTo(Ewallet::class);
    }
}
