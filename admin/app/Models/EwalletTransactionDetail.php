<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EwalletTransactionDetail extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * Define belongs to relationship to ewallet.
     */
    public function ewallet(): BelongsTo
    {
        return $this->belongsTo(Ewallet::class);
    }
}
