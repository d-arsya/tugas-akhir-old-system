<?php

namespace App\Models\Auth;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BannedIp extends Model
{
    use HasFactory;

    /**
     * Define fillable columns.
     */
    protected $fillable = [
        'ip_address'
    ];
}
