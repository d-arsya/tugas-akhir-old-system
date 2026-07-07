<?php

namespace App\Models;

use App\Notifications\ResetPinNotification;
use App\Traits\Models\SocietyGetterTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Student extends Authenticatable
{
    use HasFactory, Notifiable, SocietyGetterTrait, SoftDeletes;

    /**
     * The attributes that aren't mass assignable.
     */
    protected $guarded = [];

    /**
     * One to many relation with students
     */
    public function studentGrades()
    {
        return $this->hasMany(StudentGrade::class, 'student_id');
    }

    /**
     * One to many relation with students trashed
     */
    public function studentGradesTrashed()
    {
        return $this->hasMany(StudentGrade::class, 'student_id')->withTrashed();
    }

    /**
     * One to one relation with academic year
     */
    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id')->withDefault();
    }

    /**
     * one to many relation with student capability
     */
    public function studentCapabilities()
    {
        return $this->hasMany(StudentCapability::class, 'student_id');
    }

    /**
     * one to many relation with student invoices
     */
    public function invoices()
    {
        return $this->hasMany(StudentInvoice::class, 'student_id');
    }

    /** Relasi polymorphic One to one dengan ewallet */
    public function ewallet()
    {
        return $this->morphOne(Ewallet::class, 'ewalletable');
    }

    /** Mengirim email reset pin */
    public function sendEmailResetPinNotification($token)
    {
        $settingSchoolData = SettingSchool::first();
        $this->notify(new ResetPinNotification($token, $settingSchoolData));
    }
}
