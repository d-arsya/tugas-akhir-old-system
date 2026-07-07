<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EwalletTransactionItem extends Model
{
    use HasFactory;

    /**
     * Define fillables.
     */
    protected $fillable = [
        'description',
        'price',
    ];

    /**
     * Define belongs to relationship to transaction.
     */
    public function ewalletTransaction(): BelongsTo
    {
        return $this->belongsTo(EwalletTransaction::class);
    }

    /**
     * Define accessor for price attribute.
     */
    public function getPriceAttribute(): int
    {
        return (int)$this->attributes['price'];
    }
}
