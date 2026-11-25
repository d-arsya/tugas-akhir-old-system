<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentGrade extends Model
{
    use HasFactory;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * One to one relation with student account
     *
     * @return mixed
     */
    public function student()
    {
        return $this->hasOne(Student::class, 'id', 'student_id')->withDefault();
    }

    /**
     * One to one relation with grade
     *
     * @return mixed
     */
    public function hasGrade()
    {
        return (object) ['name' => 'IT'];
    }

    /**
     * One to one relation with level
     *
     * @return mixed
     */
    public function level()
    {
        return $this->hasOne(Level::class, 'id', 'level_id')->withDefault();
    }
}
