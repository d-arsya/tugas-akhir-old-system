<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    use HasFactory;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * Relasi one to many dengan majors
     *
     * @return mixed
     */
    public function majors()
    {
        return $this->hasMany(Major::class, 'level_id', 'id');
    }

    /**
     * Relasi one to many dengan majors
     *
     * @return mixed
     */
    public function grades()
    {
        return $this->hasMany(Grade::class, 'level_id', 'id');
    }

    /**
     * Relasi one to many dengan registrant
     *
     * @return mixed
     */
    public function registrants()
    {
        return $this->hasMany(Registrant::class, 'level_id', 'id');
    }

    /**
     * Relasi one to many dengan student_grade
     *
     * @return mixed
     */
    public function studentGrades()
    {
        return $this->hasMany(StudentGrade::class, 'level_id', 'id');
    }

    /**
     * Relasi many to many dengan academic year
     *
     * @return mixed
     */
    public function academicYears()
    {
        return $this->belongsToMany(AcademicYear::class, 'level_academic_years', 'level_id', 'academic_year_id')->withPivot('quota');
    }
}
