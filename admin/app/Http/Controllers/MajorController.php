<?php

namespace App\Http\Controllers;

use App\Models\Level;
use App\Models\Major;
use Illuminate\Http\Request;
use App\Http\Requests\MajorRequest;
use Illuminate\Support\Facades\Log;
use App\Http\Services\RegistrantService;

class MajorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $levels = Level::get();
        return view('major.index', compact('levels'));
    }

    /**
     * Display a list of majors.
     *
     * @return \Illuminate\Http\Response
     */
    public function list()
    {
        $majors = Major::latest()
            ->get();

        $no = 0;
        $data = array();
        foreach ($majors as $major) {
            $editUrl = route('major.edit', ['major' => $major->id]);
            $deleteUrl = route('major.destroy', ['major' => $major->id]);
            $detailIcon = url('/assets/svg/icons/data_detail.svg');
            $destroyIcon = url('/assets/svg/icons/data_destroy.svg');

            $actions = "<div class=\"actions\">
                <a
                    href=\"edit-modal-mojor\"
                    class=\"modal-with-zoom-anim ws-normal\"
                    onClick=\"editData(event, '#edit-modal-mojor'," . "'" . $editUrl . "'" . "," . $major->id . ")\">
                    <img src=\"".$detailIcon."\" alt=\"Detail\" >
                </a>
                <a
                    href=\"modaDelete\"
                    class=\"modal-with-zoom-anim ws-normal\"
                    onClick=\"deleteData(event, " . $major->id . ", '" . $deleteUrl . "')\">
                    <img src=\"".$destroyIcon."\" alt=\"Destroy\" >
                </a>
            </div>";

            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $major->name;
            $row[] = $major->level->name;
            $row[] = $major->desc;
            $row[] = RegistrantService::datatableDate($major->created_at, 'Y-m-d H:i:s', 'd F Y \j\a\m H.i');
            $row[] = $actions;
            $data[] = $row;
        }

        $output = array("data" => $data);
        return response()->json($output);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MajorRequest $request)
    {
        try {
            Major::create([
                'level_id'  => $request->level,
                'name'      => $request->name,
                'desc'      => $request->desc,
            ]);

            return response()->json(['message' => 'Data berhasil disimpan ke dalam basis data.'], 200);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => 'Terjadi kesalahan. Data gagal disimpan ke dalam basis data.'], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Major  $major
     * @return \Illuminate\Http\Response
     */
    public function show(Major $major)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Major  $major
     * @return \Illuminate\Http\Response
     */
    public function edit(Major $major)
    {
        $levels = Level::get();
        return view('major.edit', ['majors' => $major, 'levels' => $levels]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Major  $major
     * @return \Illuminate\Http\Response
     */
    public function update(MajorRequest $request, Major $major)
    {
        try {
            $major->update([
                'level_id'  => $request->level,
                'name'      => $request->name,
                'desc'      => $request->desc,
            ]);

            return response()->json(['message' => 'Data berhasil disimpan ke dalam basis data.'], 200);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => 'Terjadi kesalahan. Data gagal disimpan ke dalam basis data.'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Major  $major
     * @return \Illuminate\Http\Response
     */
    public function destroy(Major $major)
    {
        try {
            $major->delete();

            return response()->json(['message' => 'Data berhasil dihapus dari basis data.'], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Data gagal dihapus dari basis data'], 500);
        }
    }

    /**
     * Mengambil data major berdasarkan level
     *
     * @param  mixed $level_id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getMajorByLevel($level_id)
    {
        return response()->json(Major::where('level_id', $level_id)->get());
    }
}
