<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Level;
use Illuminate\Http\Request;
use App\Http\Requests\GradeRequest;
use App\Http\Services\GradeService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Lang;
use App\Http\Services\RegistrantService;

class GradeController extends Controller
{
    /**
     * @return View
     */
    public function index(): View
    {
        return view('grade.index', [
            'levels' => Level::latest()->get()
        ]);
    }

    /**
     * Display a list of majors.
     *
     * @return \Illuminate\Http\Response
     */
    public function list()
    {
        $grades = Grade::orderBy('label', 'desc')->get();

        $no = 0;
        $data = array();
        foreach ($grades as $grade) {
            $editUrl = route('grade.edit', ['grade' => $grade->id]);
            $deleteUrl = route('grade.destroy', ['grade' => $grade->id]);

            $no++;
            $row = array();
            $row[] = $no;
            $row[] = "Kelas ".$grade->label;
            $row[] = Level::find($grade->level_id)->name;
            $row[] = formatDate($grade->created_at, 'd F Y \j\a\m H.i');
            $row[] = GradeService::createActionButtons($grade, $editUrl, $deleteUrl, 'gradeDatatable');
            $data[] = $row;
        }

        $output = array("data" => $data);
        return response()->json($output);    }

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
    public function store(GradeRequest $request)
    {
        try {
            Grade::create($request->validated());

            return response()->json(['message' => Lang::get('admin.create-success')], 200);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => Lang::get('admin.create-failed')], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Grade  $grade
     * @return \Illuminate\Http\Response
     */
    public function show(Grade $grade)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Grade  $grade
     * @return \Illuminate\Http\Response
     */
    public function edit(Grade $grade)
    {
        $levels = Level::get();
        return view('grade.edit-grade', ['grade_edits' => $grade, 'level_edits_id' => $levels]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Grade  $grade
     * @return \Illuminate\Http\Response
     */
    public function update(GradeRequest $request, Grade $grade)
    {
        try {
            $grade->update($request->validated());

            return response()->json(['message' => Lang::get('admin.update-success')], 200);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => Lang::get('admin.update-failed')], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Grade  $grade
     * @return \Illuminate\Http\Response
     */
    public function destroy(Grade $grade)
    {
        try {
            $grade->delete();

            return response()->json(['message' => Lang::get('admin.delete-success')], 200);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => Lang::get('admin.delete-failed')], 500);
        }
    }
}
