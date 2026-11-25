<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentCost extends Model
{
    use HasFactory;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
    
    /**
     * one to one relation with student cost term
     *
     * @return void
     */
    public function studentCostTerm()
    {
        return $this->hasOne(StudentCostTerm::class, 'id', 'stuco_term_id');
    }
}
