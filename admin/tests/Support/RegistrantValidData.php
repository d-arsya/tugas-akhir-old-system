<?php

namespace Tests\Support;

use Illuminate\Support\Collection;

trait RegistrantValidData
{
    /**
     * Data pembanding pendaftar untuk mengetes
     * apakah data di excel dan database sama.
     *
     * @return \Illuminate\Support\Collection
     */
    public function registrantValidData(): Collection
    {
        return collect([
            'fullname' => 'Difa Agung Pratomo',
            'shortname' => 'Difa',
            'religion' => 'islam',
            'gender' => 'male',
            'place_of_birth' => 'Bandar Lampung',
            'date_of_birth' => '1999-12-24',
            'nationality' => 'wni',
            'live_with' => 'parent',
            'sibling_order' => '1',
            'number_of_sibling' => '2',
            'parent_status' => 'father&mother',
            'child_status' => 'biological_child',
            'phone' => '898127389',
            'province_id' => '33',
            'regency_id' => '3310',
            'district_id' => '3310210',
            'village' => 'Kiringan',
            'sub_village' => 'Kiringan',
            'rt' => '2',
            'rw' => '1',
            'street' => 'Jl.Kiringan',
            'nisn' => '81726387763',
            'nik' => '81726387628',
            'ksp' => '81723987938',
            'kip' => '918237989',
            'certificate_number' => 'DN-8981237',
            'school_name' => 'SDN 1 Kiringan',
            'school_phone' => '8918273987',
            'school_province_id' => '33',
            'school_regency_id' => '3310',
            'school_district_id' => '3310210',
            'school_address_detail' => 'Kiringan Tulung',
            'school_postal_code' => '57627',
            'weight' => '75',
            'height' => '165',
            'blood_type' => 'a',
            'visual_condition' => 'normal',
            'hearing_condition' => 'normal',
            'immunization_given' => 'complete',
            'learning_achievment' => 'Juara tidur paling lama',
            'reading' => 'jilid',
            'jilid_chapter' => '6',
            'quran_memorizing' => 'Juz 4',
            'gift' => 'Tidur paling lama',
            'father_fullname' => 'Nur Sya Ban',
            'father_religion' => 'islam',
            'father_nationality' => 'Indonesia',
            'father_last_education' => 'tidak sekolah',
            'father_phone' => '899823789',
            'father_whatsapp' => '8987239878',
            'father_job' => 'POLRI',
            'mother_fullname' => 'Tri Winarni Handayani',
            'mother_religion' => 'islam',
            'mother_nationality' => 'Indonesia',
            'mother_last_education' => 'tidak sekolah',
            'mother_phone' => '898127398',
            'mother_whatsapp' => '891827398',
            'mother_job' => 'Ibu Rumah Tangga',
            'family_province_id' => '33',
            'family_regency_id' => '3310',
            'family_district_id' => '3310210',
            'family_village' => 'Kiringan',
            'family_sub_village' => 'Kiringan',
            'family_rt' => '2',
            'family_rw' => '1',
            'family_street' => 'Jl. Kiringan',
            'guardian_fullname' => 'Sembarang',
            'guardian_religion' => 'islam',
            'guardian_nationality' => 'Indonesia',
            'guardian_last_education' => 'tidak sekolah',
            'guardian_phone' => '891827389',
            'guardian_whatsapp' => '81982739',
            'guardian_job' => 'Sembarang',
            'guardian_province_id' => '33',
            'guardian_regency_id' => '3310',
            'guardian_district_id' => '3310210',
            'guardian_village' => 'Sembarang',
            'guardian_sub_village' => 'Sembarang',
            'guardian_rt' => '2',
            'guardian_rw' => '3',
            'guardian_street' => 'Sembarang',
        ]);
    }

    /**
     * Data pembanding riwayat penyakit untuk mengetes
     * apakah data di excel dan database sama.
     *
     * @return \Illuminate\Support\Collection
     */
    public function diseaseHistoriesValidData(): Collection
    {
        return collect([
            'society' => 'registrant',
            'disease_name' => 'Siput Gila',
            'disease_status' => 'belum sembuh'
        ]);
    }
}
