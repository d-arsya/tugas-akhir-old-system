<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentCostTerm extends Model
{
    use HasFactory;

    /**
     * The attributes that aren't mass assignable.
     */
    protected $guarded = [];

    /** Relasi one to one dangan akun */
    public function accountancy()
    {
        return $this->belongsTo(Accountancy::class, 'accountancy_id');
    }

    /**
     * one to many relation with student cost
     */
    public function studentCosts()
    {
        return $this->hasMany(StudentCost::class, 'stuco_term_id');
    }

    /**
     * Parse date_start ke datetime PHP
     */
    public function setDateStartAttribute($value)
    {
        $date = str_replace('/', '-', $value);
        $this->attributes['date_start'] = Carbon::parse($date)->toDateTimeString();
    }

    /**
     * Parse date_end ke datetime PHP
     */
    public function setDateEndAttribute($value)
    {
        $date = str_replace('/', '-', $value);
        $this->attributes['date_end'] = Carbon::parse($date)->toDateTimeString();
    }

    /**
     * Format date_start ke d-m-Y
     */
    public function getDateStartAttribute($value)
    {
        return Carbon::parse($value)->format("d/m/Y");
    }

    /**
     * Format date_end ke d-m-Y
     */
    public function getDateEndAttribute($value)
    {
        return Carbon::parse($value)->format("d/m/Y");
    }

    /** Menghapus data student cost */
    public function deleteStudentCosts()
    {
        foreach ($this->studentCosts as $key => $student_cost) {
            $student_cost->delete();
        }
    }

    /**
     * Mengambil biaya akun
     *
     * Jika option maka kosong,
     * Jika maximum maka isi
     */
    public function getAccountCostAttribute()
    {
        if ($this->studentCosts()->count() > 1) {
            return null;
        }

        return $this->studentCosts()->first()->amount;
    }

    /** Menterjemahkan value period */
    public function getTranslatePeriodAttribute()
    {
        return $this->period == 'once' ? 'Sekali' : 'Bulanan';
    }
}
