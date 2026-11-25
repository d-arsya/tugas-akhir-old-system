<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    use HasFactory;

    /**
     * {@inheritdoc}
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * Relasi many to many dengan major
     *
     * @return void
     */
    public function levels()
    {
        return $this->belongsToMany(Level::class, 'level_academic_years', 'academic_year_id', 'level_id')->withPivot('quota');
    }
}
