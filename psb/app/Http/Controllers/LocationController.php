<?php

namespace App\Http\Controllers;

use App\Models\Regency;
use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LocationController extends Controller
{
    /**
     * Mengambil data kabupaten berdasarkan id provinsi
     *
     * @param mixed $province_id
     *
     * @return \Illuminate\Support\Collection
     */
    public function getRegencies($province_id)
    {
        return Regency::where('province_id', $province_id)->get();
    }

    /**
     * Mengambil data kecamatan berdasarkan id kabupaten
     *
     * @param mixed $regency_id
     *
     * @return \Illuminate\Support\Collection
     */
    public function getDistricts($regency_id)
    {
        return District::where('regency_id', $regency_id)->get();
    }
}
