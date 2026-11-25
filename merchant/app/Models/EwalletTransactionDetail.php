<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EwalletTransactionDetail extends Model
{
    use HasFactory;

    /**
     * Define fillables.
     */
    protected $fillable = [
        'ewallet_id',
        'ewallet_transaction_id',
    ];

    /**
     * Define belongs to relationship with ewallet.
     */
    public function ewallet(): BelongsTo
    {
        return $this->belongsTo(Ewallet::class);
    }
}
