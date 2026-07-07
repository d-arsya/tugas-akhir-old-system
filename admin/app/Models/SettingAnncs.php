<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SettingAnncs extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * Parse date_start ke datetime PHP
     *
     * @param  mixed $value
     * @return mixed
     */
    public function setDateStartAttribute($value)
    {
        $date = str_replace('/', '-', $value);
        $this->attributes['date_start'] = Carbon::parse($date)->toDateTimeString();
    }

    /**
     * Parse date_end ke datetime PHP
     *
     * @param  mixed $value
     * @return mixed
     */
    public function setDateEndAttribute($value)
    {
        $date = str_replace('/', '-', $value);
        $this->attributes['date_end'] = Carbon::parse($date)->toDateTimeString();
    }

    /**
     * Format date_start ke d-m-Y
     *
     * @return mixed
     */
    public function getDateStartAttribute($value)
    {
        return Carbon::parse($value)->format("d/m/Y");
    }


    /**
     * Format date_end ke d-m-Y
     *
     * @param  mixed $value
     * @return mixed
     */
    public function getDateEndAttribute($value)
    {
        return Carbon::parse($value)->format("d/m/Y");
    }
}
