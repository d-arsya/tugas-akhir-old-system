<?php

namespace App\Traits\Models;

/**
 * Getter society [Registrant|Student|Alumni]
 */
trait SocietyGetterTrait
{
    /**
     * Alamat sekolah lengkap
     *
     * @return string
     */
    public function getSchoolFullAddressAttribute()
    {
        if (!$this->school_province_id) {
            return '-';
        }

        return
        $this->school_address_detail . ', ' .
        getDistrictName($this->school_district_id) . ', ' .
        getRegencyName($this->school_regency_id) . ', ' .
        getProvinceName($this->school_province_id) . ', ' .
        $this->school_postal_code;
    }

    /**
     * format nomor handphone
     *
     * @return string
     */
    public function getPhoneNumber($phonenumber)
    {
        if ($phonenumber == null) {
            return '-';
        }

        return "+62 ".$phonenumber;
    }

    /**
     * Alamat lengkap
     *
     * @return string
     */
    public function getFullAddress($data = null)
    {
        if (!$data) {
            if (!$this->province_id) {
                return '-';
            }

            return
            $this->street . ', RT ' . $this->rw . ', RW ' . $this->rt . ', Dusun ' .
            $this->sub_village . ', Kelurahan ' . $this->village . ', ' .
            getDistrictName($this->district_id) . ', ' .
            getRegencyName($this->regency_id) . ', ' .
            getProvinceName($this->province_id);
        }

        if (!$this->{$data . '_province_id'}) {
            return '-';
        }

        return
        $this->{$data . '_street'} . ', ' .
        $this->{$data . '_rt'} . ', ' . $this->{$data . '_rw'} . ', ' .
        $this->{$data . '_sub_village'} . ', ' . $this->{$data . '_village'} . ', ' .
        getDistrictName($this->{$data . '_district_id'}) . ', ' .
        getRegencyName($this->{$data . '_regency_id'}) . ', ' .
        getProvinceName($this->{$data . '_province_id'});
    }

    /**
     * Memformat attribut "live_with"
     *
     * @return string
     */
    public function getFormatedLiveWithAttribute()
    {
        switch ($this->live_with) {
            case 'parent':
                return 'Orang Tua';
                break;

            case 'guardian':
                return 'Wali';
                break;

            default:
                return '';
                break;
        }
    }

    /**
     * Memformat attribut "parent_status"
     *
     * @return string
     */
    public function getFormatedParentStatusAttribute()
    {
        switch ($this->parent_status) {
            case 'father&mother':
                return 'Ayah & Ibu';
                break;

            case 'fatherless':
                return 'Yatim';
                break;

            case 'motherless':
                return 'Piatu';
                break;

            case 'orphan':
                return 'Yatim Piatu';
                break;

            default:
                return '';
                break;
        }
    }

    /**
     * Memformat attribut "child_status"
     *
     * @return string
     */
    public function getFormatedChildStatusAttribute()
    {
        switch ($this->child_status) {
            case 'biological_child':
                return 'Anak Kandung';
                break;

            case 'step_child':
                return 'Anak Angkat';
                break;

            case 'adopted_child':
                return 'Anak Angkat';
                break;

            default:
                return '';
                break;
        }
    }

    /**
     * Memformat attribut "visual_condition"
     *
     * @return string
     */
    public function getFormatedVisualConditionAttribute()
    {
        switch ($this->visual_condition) {
            case 'normal':
                return 'Normal / Tidak Berkacamata';
                break;

            case 'abnormal':
                return 'Tidak Normal / Berkacamata';
                break;

            default:
                return '';
                break;
        }
    }

    /**
     * Memformat attribut "hearing_condition"
     *
     * @return string
     */
    public function getFormatedHearingConditionAttribute()
    {
        switch ($this->hearing_condition) {
            case 'normal':
                return 'Normal';
                break;

            case 'abnormal':
                return 'Tidak Normal';
                break;

            default:
                return '';
                break;
        }
    }

    /**
     * Memformat attribut "immunization_given"
     *
     * @return string
     */
    public function getFormatedImmunizationGivenAttribute()
    {
        switch ($this->immunization_given) {
            case 'complete':
                return 'Lengkap';
                break;

            case 'incomplete':
                return 'Tidak Lengkap';
                break;

            case 'not_at_all':
                return 'Tidak Sama Sekali';
                break;

            default:
                return '';
                break;
        }
    }
}
