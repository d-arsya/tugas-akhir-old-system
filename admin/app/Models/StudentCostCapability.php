<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class StudentCostCapability extends Pivot
{
    use HasFactory;

    protected $table = 'student_cost_capabilities';

    /**
     * The attributes that aren't mass assignable.
     */
    protected $guarded = [];
}
