<?php

namespace App\Traits\Imports;

use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Shared\Date;

trait ReusableColumnData
{
    /**
     * column
     *
     * @param  mixed $row
     * @return array
     */
    public function column($setting_forms, $row): array
    {
        return [
            // personal data
            'fullname' => $this->getHeadingRow($setting_forms, $row, 1),
            'shortname' => $this->getHeadingRow($setting_forms, $row, 2),
            'religion' => getReligionName($this->getHeadingRow($setting_forms, $row, 3)),
            'gender' => getGenderName($this->getHeadingRow($setting_forms, $row, 4)),
            'place_of_birth' => $this->getHeadingRow($setting_forms, $row, 5),
            'date_of_birth' => Date::excelToDateTimeObject(intval($this->getHeadingRow($setting_forms, $row, 6)))->format('Y-m-d'),
            'nationality' => getNatioanlityName($this->getHeadingRow($setting_forms, $row, 7)),
            'live_with' => getLiveWithStatus($this->getHeadingRow($setting_forms, $row, 8)),
            'sibling_order' => getInputStatus($setting_forms, 9) ? $row['ke'] : null,
            'number_of_sibling' => getInputStatus($setting_forms, 9) ? $row['dari'] : null,
            'parent_status' => getParentCondition($this->getHeadingRow($setting_forms, $row, 10)),
            'child_status' => getChildStatus($this->getHeadingRow($setting_forms, $row, 11)),
            'phone' => strval($this->getHeadingRow($setting_forms, $row, 12)),
            'province_id' => getInputStatus($setting_forms, 13) ? $row['provinsi'] : null,
            'regency_id' => getInputStatus($setting_forms, 13) ? $row['kabupaten'] : null,
            'district_id' => getInputStatus($setting_forms, 13) ? $row['kecamatan'] : null,
            'village' => getInputStatus($setting_forms, 13) ? $row['kelurahan'] : null,
            'sub_village' => getInputStatus($setting_forms, 13) ? $row['dusun'] : null,
            'rt' => getInputStatus($setting_forms, 13) ? $row['rt'] : null,
            'rw' => getInputStatus($setting_forms, 13) ? $row['rw'] : null,
            'street' => getInputStatus($setting_forms, 13) ? $row['jalan'] : null,
            'nisn' => $this->getHeadingRow($setting_forms, $row, 14),
            'nik' => $this->getHeadingRow($setting_forms, $row, 15),
            'ksp' => $this->getHeadingRow($setting_forms, $row, 16),
            'kip' => $this->getHeadingRow($setting_forms, $row, 17),
            'certificate_number' => $this->getHeadingRow($setting_forms, $row, 18),
            'school_name' => $this->getHeadingRow($setting_forms, $row, 19),
            'school_phone' => strval($this->getHeadingRow($setting_forms, $row, 20)),
            'school_province_id' => getInputStatus($setting_forms, 21) ? $row['provinsi_sekolah'] : null,
            'school_regency_id' => getInputStatus($setting_forms, 21) ? $row['kabupaten_sekolah'] : null,
            'school_district_id' => getInputStatus($setting_forms, 21) ? $row['kecamatan_sekolah'] : null,
            'school_address_detail' => getInputStatus($setting_forms, 21) ? $row['alamat_lengkap_sekolah'] : null,
            'school_postal_code' => getInputStatus($setting_forms, 21) ? $row['kode_pos_sekolah'] : null,

            //identity data
            'weight' => getInputStatus($setting_forms, 23) ? $row['berat'] : null,
            'height' => getInputStatus($setting_forms, 23) ? $row['tinggi'] : null,
            'blood_type' => getBloodType($this->getHeadingRow($setting_forms, $row, 24)),
            'visual_condition' => getVisualCondition($this->getHeadingRow($setting_forms, $row, 25)),
            'hearing_condition' => getVisualCondition($this->getHeadingRow($setting_forms, $row, 26)),
            'immunization_given' => getImunizationStatus($this->getHeadingRow($setting_forms, $row, 27)),
            'learning_achievment' => $this->getHeadingRowDual($setting_forms, $row, 29),
            'reading' => getInputStatus($setting_forms, 32) ? getReadingStatus($row['jilid_atau_al_quran']) : null,
            'jilid_chapter' => getInputStatus($setting_forms, 32) ? $row['jilid_ke'] : null,
            'quran_memorizing' => $this->getHeadingRow($setting_forms, $row, 33),
            'gift' => $this->getHeadingRowDual($setting_forms, $row, 34),

            // Family data
            'father_fullname' => $this->getHeadingRow($setting_forms, $row, 37),
            'father_religion' => getReligionName($this->getHeadingRow($setting_forms, $row, 38)),
            'father_nationality' => $this->getHeadingRow($setting_forms, $row, 39),
            'father_last_education' => getLastEducation($this->getHeadingRow($setting_forms, $row, 40)),
            'father_phone' => strval($this->getHeadingRow($setting_forms, $row, 41)),
            'father_whatsapp' => strval($this->getHeadingRow($setting_forms, $row, 42)),
            'father_job' => $this->getHeadingRow($setting_forms, $row, 43),
            'mother_fullname' => $this->getHeadingRow($setting_forms, $row, 44),
            'mother_religion' => getReligionName($this->getHeadingRow($setting_forms, $row, 45)),
            'mother_nationality' => $this->getHeadingRow($setting_forms, $row, 46),
            'mother_last_education' => getLastEducation($this->getHeadingRow($setting_forms, $row, 47)),
            'mother_phone' => strval($this->getHeadingRow($setting_forms, $row, 48)),
            'mother_whatsapp' => strval($this->getHeadingRow($setting_forms, $row, 49)),
            'mother_job' => $this->getHeadingRow($setting_forms, $row, 50),

            'family_province_id' => getInputStatus($setting_forms, 52) ? $row['provinsi_orang_tua'] : null,
            'family_regency_id' => getInputStatus($setting_forms, 52) ? $row['kabupaten_orang_tua'] : null,
            'family_district_id' => getInputStatus($setting_forms, 52) ? $row['kecamatan_orang_tua'] : null,
            'family_village' => getInputStatus($setting_forms, 52) ? $row['kelurahan_orang_tua'] : null,
            'family_sub_village' => getInputStatus($setting_forms, 52) ? $row['dusun_orang_tua'] : null,
            'family_rt' => getInputStatus($setting_forms, 52) ? $row['rt_orang_tua'] : null,
            'family_rw' => getInputStatus($setting_forms, 52) ? $row['rw_orang_tua'] : null,
            'family_street' => getInputStatus($setting_forms, 52) ? $row['jalan_orang_tua'] : null,

            // Guardian data
            'guardian_fullname' => $this->getHeadingRow($setting_forms, $row, 54),
            'guardian_religion' => getReligionName($this->getHeadingRow($setting_forms, $row, 55)),
            'guardian_nationality' => $this->getHeadingRow($setting_forms, $row, 56),
            'guardian_last_education' => getLastEducation($this->getHeadingRow($setting_forms, $row, 57)),
            'guardian_phone' => strval($this->getHeadingRow($setting_forms, $row, 58)),
            'guardian_whatsapp' => strval($this->getHeadingRow($setting_forms, $row, 59)),
            'guardian_job' => $this->getHeadingRow($setting_forms, $row, 60),

            'guardian_province_id' => getInputStatus($setting_forms, 62) ? $row['provinsi_wali'] : null,
            'guardian_regency_id' => getInputStatus($setting_forms, 62) ? $row['kabupaten_wali'] : null,
            'guardian_district_id' => getInputStatus($setting_forms, 62) ? $row['kecamatan_wali'] : null,
            'guardian_village' => getInputStatus($setting_forms, 62) ? $row['kelurahan_wali'] : null,
            'guardian_sub_village' => getInputStatus($setting_forms, 62) ? $row['dusun_wali'] : null,
            'guardian_rt' => getInputStatus($setting_forms, 62) ? $row['rt_wali'] : null,
            'guardian_rw' => getInputStatus($setting_forms, 62) ? $row['rw_wali'] : null,
            'guardian_street' => getInputStatus($setting_forms, 62) ? $row['jalan_wali'] : null,
        ];
    }

    /**
     * Mengambil nama heading row
     *
     * @param  mixed $setting_forms
     * @param  mixed $row
     * @param  mixed $id
     * @return mixed
     */
    protected function getHeadingRow($setting_forms, $row, $id)
    {
        return getInputStatus($setting_forms, $id) ? $row[Str::slug(getinputlabel($setting_forms, $id), '_')] : null;
    }

    /**
     * Mengambil nama heading row untuk form yang terpisah title & required nya
     *
     * @param  mixed $setting_forms
     * @param  mixed $row
     * @param  mixed $id
     * @return void
     */
    protected function getHeadingRowDual($setting_forms, $row, $id)
    {
        return getInputStatus($setting_forms, $id + 1) ? $row[Str::slug(getinputlabel($setting_forms, $id), '_')] : null;
    }
}
