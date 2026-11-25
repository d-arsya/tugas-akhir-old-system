<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    use HasFactory;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * Relasi many to many dengan major
     *
     * @return mixed
     */
    public function levels()
    {
        return $this->belongsToMany(Level::class, 'level_academic_years', 'academic_year_id', 'level_id')->withPivot('quota');
    }

    /**
     * Relasi one to many dengan grades
     *
     * @return mixed
     */
    public function grades()
    {
        return $this->hasManyThrough(Grade::class, LevelAcademicYear::class, 'academic_year_id', 'level_id', 'id', 'id');
    }

    /**
     * Relasi one to many dengan santri
     *
     * @return mixed
     */
    public function students()
    {
        return $this->hasMany(Student::class, 'academic_year_id', 'id');
    }
}
