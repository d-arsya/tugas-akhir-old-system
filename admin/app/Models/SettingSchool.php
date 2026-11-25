<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SettingSchool extends Model
{
    use HasFactory;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['empty_logo'];

    /**
     * getSchoolFullAddress
     *
     * @return string
     */
    public function getSchoolFullAddressAttribute()
    {
        return
        $this->full_address . ', ' .
        getDistrictName($this->district_id) . ', ' .
        getRegencyName($this->regency_id) . ', ' .
        getProvinceName($this->province_id);
    }

    /**
     * getSchoolFullAddress
     *
     * @return string
     */
    public function getSchoolInvoiceAddressAttribute()
    {
        return
        $this->full_address . ', ' .
        getDistrictInvoiceName($this->district_id) . ', ' .
        getRegencyName($this->regency_id) . ', ' .
        getProvinceInvoiceName($this->province_id);
    }
}
