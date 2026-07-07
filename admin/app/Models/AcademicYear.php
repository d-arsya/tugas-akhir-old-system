<?php

namespace App\Models;

use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AcademicYear extends Model
{
    use HasFactory;

    /**
     * The attributes that aren't mass assignable.
     */
    protected $guarded = [];

    /**
     * Relasi many to many dengan major
     */
    public function levels()
    {
        return $this->belongsToMany(Level::class, 'level_academic_years', 'academic_year_id', 'level_id')->withPivot('quota');
    }

    /**
     * Relasi one to many dengan grades
     */
    public function grades()
    {
        return $this->hasManyThrough(Grade::class, LevelAcademicYear::class, 'academic_year_id', 'level_id', 'id', 'id');
    }

    /**
     * Relasi one to many dengan registrant
     */
    public function registrants()
    {
        return $this->hasMany(Registrant::class, 'academic_year_id', 'id');
    }

    /**
     * Relasi one to many dengan santri
     */
    public function students()
    {
        return $this->hasMany(Student::class, 'academic_year_id', 'id');
    }

    /**
     * Relasi one to many dengan santri
     */
    public function alumnis()
    {
        return $this->hasMany(Alumni::class, 'academic_year_id', 'id');
    }

    /**
     * Relasi one to many dengan tahun ajaran
     */
    public function academicYears()
    {
        return $this->belongsToMany(Accountancy::class, 'student_cost_terms', 'academic_year_id', 'accountancy_id')->withPivot(['type', 'period', 'date_start', 'date_end', 'year_of', 'month_of', 'day_of', 'time_span', 'reminder']);
    }

    /** Relasi one to many dengan student cost term */
    public function studentCostTerms()
    {
        return $this->hasMany(StudentCostTerm::class, 'academic_year_id');
    }

    /** Relasi many to many dengan accountancy */
    public function accountancies()
    {
        return $this->belongsToMany(Accountancy::class, 'student_cost_terms', 'accountancy_id', 'academic_year_id')
            ->withPivot(['id', 'type', 'period', 'grade', 'month_of', 'day_of', 'time_span', 'reminder', 'applied']);
    }

    /**
     * Menghapus data dan relasinya
     */
    public function delete()
    {
        $this->levels()->detach();
        $this->registrants()->delete();

        return parent::delete();
    }

    /**
     * Mengambil data kelas
     */
    public function getGrades()
    {
        $grades = [];
        $levels = $this->levels()->wherePivot('quota', '<>', 0)->get();

        foreach ($levels as $i => $level) {
            foreach ($level->grades as $j => $grade) {
                $grades[] = $grade;
            }
        }

        return collect($grades);
    }

    /**
     * Set format date active kbm
     */
    public function setActiveKbmAttribute($value)
    {
        $this->attributes['active_kbm'] = formatFromTo($value, 'd-m-Y', 'Y-m-d');
    }

    /**
     * Get format date active kbm
     */
    public function getActiveKbmAttribute($value)
    {
        return formatFromTo($value, 'Y-m-d', 'd-m-Y');
    }

    /** Filter tahun ajaran selain 'Archive' */
    public function scopeExceptArchive($query)
    {
        return $query->where('year', '!=', 'Archive');
    }

    /** Mengambil data periode pembayaran */
    public function getCostPeriodAttribute()
    {
        return formatFromTo($this->cost_date_start, 'd/m/Y', 'd M Y') . ' - ' . formatFromTo($this->cost_date_end, 'd/m/Y', 'd M Y');
    }

    /** Memformat tanggal periode pembayaran mulai ke format 'd/m/Y' */
    public function getCostDateStartAttribute($value)
    {
        return formatFromTo($value, 'Y-m-d', 'd/m/Y');
    }

    /** Memformat tanggal periode pembayaran selesai ke format 'd/m/Y' */
    public function getCostDateEndAttribute($value)
    {
        return formatFromTo($value, 'Y-m-d', 'd/m/Y');
    }
}
