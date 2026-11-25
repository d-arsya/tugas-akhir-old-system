<?php

namespace App\Models\Auth;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TwoFactor extends Model
{
    use HasFactory;

    /**
     * Define table name
     */
    protected $table    = 'two_factor_merchants';

    /**
     * Define fillable columns
     */
    protected $fillable = [
        'merchant_id',
        'two_factor_ip',
        'two_factor_code',
        'two_factor_expires_at',
    ];

    /**
     * Define cast columns
     */
    protected $casts = [
        'two_factor_expires_at' => 'datetime',
    ];

    /**
     * Define relationship with merchants table.
     */
    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }
}
