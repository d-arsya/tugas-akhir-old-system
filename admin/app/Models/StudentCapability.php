<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentCapability extends Model
{
    use HasFactory;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * one to one relation with Student
     *
     * @return void
     */
    public function student()
    {
        return $this->hasOne(Student::class, 'id', 'student_id');
    }

    /** Relasi one to one dengan student grade */
    public function studentGrade()
    {
        return $this->belongsTo(StudentGrade::class, 'student_grade_id');
    }

    /**
     * many to many relation with accountancy
     *
     * @return mixed
     */
    public function accountancies()
    {
        return $this->belongsToMany(Accountancy::class, 'student_cost_capabilities', 'student_cap_id', 'accountancy_id')->withPivot('amount')->withTimestamps();
    }

    /** Relasi one to many dengan studentCostCapabilities */
    public function studentCostCapabilities()
    {
        return $this->hasMany(StudentCostCapability::class, 'student_cap_id');
    }

    public function deleteamounts()
    {
        foreach ($this->amounts() as $key => $amount) {
            $amount->delete();
        }
    }

    public function amounts()
    {
        return StudentCostCapability::where([
            'student_cap_id' => $this->id,
        ])->get();
    }

    /**
     * Mengambil biaya akun
     *
     * Jika option maka kosong,
     * Jika maximum maka isi
     */
    public function getAccountCost($accountancy_id)
    {
        try {
            return $this->studentCostCapabilities()->firstWhere('accountancy_id', $accountancy_id)->amount;
        } catch (\Throwable $th) {
            return null;
        }
    }
}
