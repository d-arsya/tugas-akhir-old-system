<?php

namespace App\Http\Controllers;

use App\Models\Regency;
use App\Models\District;
use App\Models\Province;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class LocationController extends Controller
{
    /**
     * Mengambil data kabupaten
     *
     * @param mixed $id [id provinsi]
     *
     * @return array
     */
    public function getRegency($id)
    {
        return response()->json(Regency::where('province_id', $id)->get());
    }

    /**
     * Mengambil data kecamatan
     *
     * @param mixed $id [id kabupaten]
     *
     * @return array
     */
    public function getDistrict($id)
    {
        return response()->json(District::where('regency_id', $id)->get());
    }

    /**
     * Mengambil data kabupaten dengan provinsi yang dipilih
     *
     * @param mixed $id [id provinsi]
     *
     * @return array
     */
    public function getRegencyWithSelectedProvince($id)
    {
        return response()->json([
            'province' => Province::find($id),
            'regencies' => Regency::where('province_id', $id)->get()
        ]);
    }

    /**
     * Mengambil data provinsi menggunakan yajra
     *
     * @return json
     */
    public function serverSideProvince()
    {
        $provinces = Province::select(['name', 'id'])->orderBy('id');

        return DataTables::of($provinces)
            ->addColumn('copy', function ($province) {
                return
                    '<span class="copy" data-clipboard-text="' . $province->id . '" data-original-title="Copied!" title="">
                        <img class="ml-1" src="' . asset('assets/svg/icons/copy.svg') . '" alt="Copy">
                    </span>';
            })->rawColumns(['copy'])->make(true);
    }

    /**
     * Mengambil data regency menggunakan yajra
     *
     * @return json
     */
    public function serverSideRegency()
    {
        $regencies = Regency::select(['name', 'id'])->orderBy('id');

        return DataTables::of($regencies)
            ->addColumn('copy', function ($regency) {
                return
                    '<span class="copy" data-clipboard-text="' . $regency->id . '" data-original-title="Copied!" title="">
                        <img class="ml-1" src="' . asset('assets/svg/icons/copy.svg') . '" alt="Copy">
                    </span>';
            })->rawColumns(['copy'])->make(true);
    }

    /**
     * Mengambil data district menggunakan yajra
     *
     * @return json
     */
    public function serverSideDistrict()
    {
        $districts = District::query()
            ->leftjoin('regencies', 'regencies.id', '=', 'districts.regency_id')
            ->select(['districts.name', 'districts.id as id', 'regencies.name as regency_name'])
            ->orderBy('districts.id');

        return DataTables::of($districts)
            ->addColumn('copy', function ($district) {
                return
                    '<span class="copy" data-clipboard-text="' . $district->id . '" data-original-title="Copied!" title="">
                        <img class="ml-1" src="' . asset('assets/svg/icons/copy.svg') . '" alt="Copy">
                    </span>';
            })
            ->filter(function ($query) {
                if (!empty(request()->input('search.value'))) {
                    $search = request()->input('search.value');
                    $query
                        ->whereRaw("CAST(districts.id AS TEXT) LIKE ?", ['%' . $search . '%'])
                        ->orWhere('districts.name', 'LIKE', '%' . $search . '%')
                        ->orWhere('regencies.name', 'LIKE', '%' . $search . '%');
                }
            })
            ->rawColumns(['copy'])->make(true);
    }
}
