<?php

namespace App\Models;

use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Accountancy extends Model
{
    use HasFactory;

    /**
     * The attributes that aren't mass assignable.
     */
    protected $guarded = [];

    /**
     * Relasi one to many dengan student cost capability
     */
    public function studentCostCapabilities()
    {
        return $this->hasMany(StudentCostCapability::class, 'accountancy_id', 'id');
    }

    /** Relasi one to many dengan student cost term */
    public function studentCostTerms()
    {
        return $this->hasMany(StudentCostTerm::class, 'accountancy_id');
    }

    /** Relasi many to many dengan student tahun ajaran */
    public function academicYears()
    {
        return $this->belongsToMany(AcademicYear::class, 'student_cost_terms', 'accountancy_id', 'academic_year_id')
            ->withPivot(['id', 'type', 'period', 'grade', 'month_of', 'day_of', 'time_span', 'reminder', 'applied']);
    }

    /**
     * Relasi many to many dengan student capability
     */
    public function accountancies()
    {
        return $this->belongsToMany(StudentCapability::class, 'student_cost_capabilities', 'accountancy_id', 'student_cap_id')->withPivot('amount');
    }

    /**
     * one to many for child
     */
    public function childs()
    {
        return $this->hasMany(Self::class, 'parent_id', 'id');
    }

    /**
     * one to one for parent
     */
    public function parent()
    {
        return $this->hasOne(Self::class, 'id', 'parent_id');
    }

    public function getStuCoTermByAcademicYear($academic_year_id)
    {
        try {
            return $this->academicYears()->where('academic_year_id', $academic_year_id)->first();
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return new StudentCostTerm();
        }
    }

    public function getStuCoTermType($academic_year_id)
    {
        try {
            return $this->getStuCoTermByAcademicYear($academic_year_id)->pivot->type;
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return "";
        }
    }

    /**
     * Mengambil jumlah biaya tipe 'maksimum'
     */
    public function getStudentCostMaxAmount($academic_year_id)
    {
        try {
            $stuco_term = $this->getStuCoTermByAcademicYear($academic_year_id);
            if ($this->getStuCoTermType($academic_year_id) != 'maximum') {
                throw new Exception();
            }

            return StudentCost::where('stuco_term_id', $stuco_term->pivot->id)->first()->amount;
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return '0';
        }
    }

    /** Mengambil student cost term */
    public function getStudentCostTerm($academic_year_id, $column)
    {
        try {
            $stundet_cost_term = $this->studentCostTerms()->firstWhere(['academic_year_id' => $academic_year_id])->{$column};

            return $stundet_cost_term;
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return '0';
        }
    }
}
