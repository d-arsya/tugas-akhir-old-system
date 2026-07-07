<?php

namespace App\Http\Traits\Requests;

use App\Rules\InLocation;
use Illuminate\Support\Str;

trait PersonalRequest
{
    use IsRequired;

    /**
     * Personal data import, dynamic validation rule.
     *
     * @param  mixed $setting_forms
     * @return array
     */
    public function personalDataRule($setting_forms): array
    {
        return [
            // Personal data
            Str::slug(getinputlabel($setting_forms, 1), '_') => [$this->isRequired($setting_forms, 1)],
            Str::slug(getinputlabel($setting_forms, 2), '_') => [$this->isRequired($setting_forms, 2)],
            Str::slug(getinputlabel($setting_forms, 3), '_') => [$this->isRequired($setting_forms, 3), 'in:1,2,3,4,5,6'],
            Str::slug(getinputlabel($setting_forms, 4), '_') => [$this->isRequired($setting_forms, 4), 'in:1,2'],
            Str::slug(getinputlabel($setting_forms, 5), '_') => [$this->isRequired($setting_forms, 5)],
            Str::slug(getinputlabel($setting_forms, 6), '_') => [$this->isRequired($setting_forms, 6)],
            Str::slug(getinputlabel($setting_forms, 7), '_') => [$this->isRequired($setting_forms, 7), 'in:1,2'],
            Str::slug(getinputlabel($setting_forms, 8), '_') => [$this->isRequired($setting_forms, 8), 'in:1,2'],
            'ke' => [$this->isRequired($setting_forms, 9)],
            'dari' => [$this->isRequired($setting_forms, 9)],
            Str::slug(getinputlabel($setting_forms, 10), '_') => [$this->isRequired($setting_forms, 10), 'in:1,2,3,4'],
            Str::slug(getinputlabel($setting_forms, 11), '_') => [$this->isRequired($setting_forms, 11), 'in:1,2,3'],
            Str::slug(getinputlabel($setting_forms, 12), '_') => [$this->isRequired($setting_forms, 12), 'numeric', 'min:1', 'digits_between:7,14'],
            'provinsi' => [$this->isRequired($setting_forms, 13), new InLocation('province')],
            'kabupaten' => [$this->isRequired($setting_forms, 13), new InLocation('regency')],
            'kecamatan' => [$this->isRequired($setting_forms, 13), new InLocation('district')],
            'kelurahan' => [$this->isRequired($setting_forms, 13)],
            'dusun' => [$this->isRequired($setting_forms, 13)],
            'rt' => [$this->isRequired($setting_forms, 13)],
            'rw' => [$this->isRequired($setting_forms, 13)],
            'jalan' => [$this->isRequired($setting_forms, 13)],
            Str::slug(getinputlabel($setting_forms, 14), '_') => [$this->isRequired($setting_forms, 14)],
            Str::slug(getinputlabel($setting_forms, 15), '_') => [$this->isRequired($setting_forms, 15)],
            Str::slug(getinputlabel($setting_forms, 16), '_') => [$this->isRequired($setting_forms, 16)],
            Str::slug(getinputlabel($setting_forms, 17), '_') => [$this->isRequired($setting_forms, 17)],
            Str::slug(getinputlabel($setting_forms, 18), '_') => [$this->isRequired($setting_forms, 18)],
            Str::slug(getinputlabel($setting_forms, 19), '_') => [$this->isRequired($setting_forms, 19)],
            Str::slug(getinputlabel($setting_forms, 20), '_') => [$this->isRequired($setting_forms, 20), 'numeric', 'min:1', 'digits_between:7,14'],
            'provinsi_sekolah' => [$this->isRequired($setting_forms, 21), new InLocation('province')],
            'kabupaten_sekolah' => [$this->isRequired($setting_forms, 21), new InLocation('regency')],
            'kecamatan_sekolah' => [$this->isRequired($setting_forms, 21), new InLocation('district')],
            'alamat_lengkap_sekolah' => [$this->isRequired($setting_forms, 21)],
            'kode_pos_sekolah' => [$this->isRequired($setting_forms, 21)],

            // Identity data
            'berat' => [$this->isRequired($setting_forms, 23)],
            'tinggi' => [$this->isRequired($setting_forms, 23)],
            Str::slug(getinputlabel($setting_forms, 24), '_') => [$this->isRequired($setting_forms, 24), 'in:1,2,3,4'],
            Str::slug(getinputlabel($setting_forms, 25), '_') => [$this->isRequired($setting_forms, 25), 'in:1,2'],
            Str::slug(getinputlabel($setting_forms, 26), '_') => [$this->isRequired($setting_forms, 26), 'in:1,2'],
            Str::slug(getinputlabel($setting_forms, 27), '_') => [$this->isRequired($setting_forms, 27), 'in:1,2,3'],
            Str::slug(getinputlabel($setting_forms, 28), '_') => [$this->isRequired($setting_forms, 28)],
            // 'nama_penyakit' => [$this->isRequired($setting_forms, 28)],
            // 'status_penyakit' => [$this->isRequired($setting_forms, 28)],
            Str::slug(getinputlabel($setting_forms, 29), '_') => [$this->isRequired($setting_forms, 30)],
            'jilid_atau_al_quran' => [$this->isRequired($setting_forms, 32), 'in:1,2'],
            'jilid_ke' => ['required_if:jilid_atau_al_quran,1'],
            Str::slug(getinputlabel($setting_forms, 33), '_') => [$this->isRequired($setting_forms, 33)],
            Str::slug(getinputlabel($setting_forms, 34), '_') => [$this->isRequired($setting_forms, 35)],

            // Family data
            Str::slug(getinputlabel($setting_forms, 37), '_') => [$this->isRequired($setting_forms, 37)],
            Str::slug(getinputlabel($setting_forms, 38), '_') => [$this->isRequired($setting_forms, 38), 'in:1,2,3,4,5,6'],
            Str::slug(getinputlabel($setting_forms, 39), '_') => [$this->isRequired($setting_forms, 39)],
            Str::slug(getinputlabel($setting_forms, 40), '_') => [$this->isRequired($setting_forms, 40), 'in:' . implode(',', range(1, 8))],
            Str::slug(getinputlabel($setting_forms, 41), '_') => [$this->isRequired($setting_forms, 41), 'numeric', 'min:1', 'digits_between:7,14'],
            Str::slug(getinputlabel($setting_forms, 42), '_') => [$this->isRequired($setting_forms, 42), 'numeric', 'min:1', 'digits_between:7,14'],
            Str::slug(getinputlabel($setting_forms, 43), '_') => [$this->isRequired($setting_forms, 43)],
            Str::slug(getinputlabel($setting_forms, 44), '_') => [$this->isRequired($setting_forms, 44)],
            Str::slug(getinputlabel($setting_forms, 45), '_') => [$this->isRequired($setting_forms, 45), 'in:1,2,3,4,5,6'],
            Str::slug(getinputlabel($setting_forms, 46), '_') => [$this->isRequired($setting_forms, 46)],
            Str::slug(getinputlabel($setting_forms, 47), '_') => [$this->isRequired($setting_forms, 47), 'in:' . implode(',', range(1, 8))],
            Str::slug(getinputlabel($setting_forms, 48), '_') => [$this->isRequired($setting_forms, 48), 'numeric', 'min:1', 'digits_between:7,14'],
            Str::slug(getinputlabel($setting_forms, 49), '_') => [$this->isRequired($setting_forms, 49), 'numeric', 'min:1', 'digits_between:7,14'],
            Str::slug(getinputlabel($setting_forms, 50), '_') => [$this->isRequired($setting_forms, 50)],
            'provinsi_orang_tua' => [$this->isRequired($setting_forms, 52), new InLocation('province')],
            'kabupaten_orang_tua' => [$this->isRequired($setting_forms, 52), new InLocation('regency')],
            'kecamatan_orang_tua' => [$this->isRequired($setting_forms, 52), new InLocation('district')],
            'kelurahan_orang_tua' => [$this->isRequired($setting_forms, 52)],
            'dusun_orang_tua' => [$this->isRequired($setting_forms, 52)],
            'rt_orang_tua' => [$this->isRequired($setting_forms, 52)],
            'rw_orang_tua' => [$this->isRequired($setting_forms, 52)],
            'jalan_orang_tua' => [$this->isRequired($setting_forms, 52)],

            // Guardian data
            Str::slug(getinputlabel($setting_forms, 54), '_') => [$this->isRequired($setting_forms, 54)],
            Str::slug(getinputlabel($setting_forms, 55), '_') => [$this->isRequired($setting_forms, 55), 'in:1,2,3,4,5,6'],
            Str::slug(getinputlabel($setting_forms, 56), '_') => [$this->isRequired($setting_forms, 56)],
            Str::slug(getinputlabel($setting_forms, 57), '_') => [$this->isRequired($setting_forms, 57), 'in:' . implode(',', range(1, 8))],
            Str::slug(getinputlabel($setting_forms, 58), '_') => [$this->isRequired($setting_forms, 58), 'numeric', 'min:1', 'digits_between:7,14'],
            Str::slug(getinputlabel($setting_forms, 59), '_') => [$this->isRequired($setting_forms, 59), 'numeric', 'min:1', 'digits_between:7,14'],
            Str::slug(getinputlabel($setting_forms, 60), '_') => [$this->isRequired($setting_forms, 60)],
            'provinsi_wali' => [$this->isRequired($setting_forms, 62), new InLocation('province')],
            'kabupaten_wali' => [$this->isRequired($setting_forms, 62), new InLocation('regency')],
            'kecamatan_wali' => [$this->isRequired($setting_forms, 62), new InLocation('district')],
            'kelurahan_wali' => [$this->isRequired($setting_forms, 62)],
            'dusun_wali' => [$this->isRequired($setting_forms, 62)],
            'rt_wali' => [$this->isRequired($setting_forms, 62)],
            'rw_wali' => [$this->isRequired($setting_forms, 62)],
            'jalan_wali' => [$this->isRequired($setting_forms, 62)],
        ];
    }

    /**
     * Personal data dynamic attribute
     *
     * @param  mixed $setting_forms
     * @return array
     */
    public function personalDataAttribute($setting_forms): array
    {
        return [
            Str::slug(getinputlabel($setting_forms, 1), '_') => $this->getFormLabel($setting_forms, 1),
            Str::slug(getinputlabel($setting_forms, 2), '_') => $this->getFormLabel($setting_forms, 2),
            Str::slug(getinputlabel($setting_forms, 3), '_') => $this->getFormLabel($setting_forms, 3),
            Str::slug(getinputlabel($setting_forms, 4), '_') => $this->getFormLabel($setting_forms, 4),
            Str::slug(getinputlabel($setting_forms, 5), '_') => $this->getFormLabel($setting_forms, 5),
            Str::slug(getinputlabel($setting_forms, 6), '_') => $this->getFormLabel($setting_forms, 6),
            Str::slug(getinputlabel($setting_forms, 7), '_') => $this->getFormLabel($setting_forms, 7),
            Str::slug(getinputlabel($setting_forms, 8), '_') => $this->getFormLabel($setting_forms, 8),
            'ke' => $this->getFormLabel($setting_forms, 9),
            'dari' => $this->getFormLabel($setting_forms, 9),
            Str::slug(getinputlabel($setting_forms, 10), '_') => $this->getFormLabel($setting_forms, 10),
            Str::slug(getinputlabel($setting_forms, 11), '_') => $this->getFormLabel($setting_forms, 11),
            Str::slug(getinputlabel($setting_forms, 12), '_') => $this->getFormLabel($setting_forms, 12),
            'provinsi' => 'provinsi',
            'kabupaten' => 'kabupaten',
            'kecamatan' => 'kecamatan',
            'kelurahan' => 'kelurahan',
            'dusun' => 'dusun',
            'jalan' => 'jalan',
            Str::slug(getinputlabel($setting_forms, 14), '_') => $this->getFormLabel($setting_forms, 14),
            Str::slug(getinputlabel($setting_forms, 15), '_') => $this->getFormLabel($setting_forms, 15),
            Str::slug(getinputlabel($setting_forms, 16), '_') => $this->getFormLabel($setting_forms, 16),
            Str::slug(getinputlabel($setting_forms, 17), '_') => $this->getFormLabel($setting_forms, 17),
            Str::slug(getinputlabel($setting_forms, 18), '_') => $this->getFormLabel($setting_forms, 18),
            Str::slug(getinputlabel($setting_forms, 19), '_') => $this->getFormLabel($setting_forms, 19),
            Str::slug(getinputlabel($setting_forms, 20), '_') => $this->getFormLabel($setting_forms, 20),
            'provinsi_sekolah' => 'provinsi',
            'kabupaten_sekolah' => 'kabupaten',
            'kecamatan_sekolah' => 'kecamatan',
            'alamat_lengkap_sekolah' => 'detail alamat',
            'kode_pos_sekolah' => 'kode pos',
        ];
    }
}
