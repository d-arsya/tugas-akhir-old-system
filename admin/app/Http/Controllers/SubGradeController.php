<?php

namespace App\Http\Controllers;

use App\Models\SubGrade;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Services\GradeService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Lang;

class SubGradeController extends Controller
{
    /**
     * @param  Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate(['label' => 'required|string|max:50']);

        try {
            SubGrade::create($request->only('label'));

            return response()->json(['message' => Lang::get('admin.create-success')]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => Lang::get('admin.create-failed')], 500);
        }
    }

    /**
     * @return JsonResponse
     */
    public function list(): JsonResponse
    {
        $sub_grades = SubGrade::latest()->get();

        $no = 0;
        $data = array();
        foreach ($sub_grades as $sub_grade) {
            $editUrl = route('sub-grade.edit', ['sub_grade' => $sub_grade->id]);
            $deleteUrl = route('sub-grade.destroy', ['sub_grade' => $sub_grade->id]);

            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $sub_grade->label;
            $row[] = formatDate($sub_grade->created_at, 'd F Y \j\a\m H.i');
            $row[] = GradeService::createActionButtons($sub_grade, $editUrl, $deleteUrl, 'subGradeDatatable');
            $data[] = $row;
        }

        return response()->json([
            'data' => $data
        ]);
    }

    /**
     * @param  SubGrade $sub_grade
     * @return View
     */
    public function edit(SubGrade $sub_grade): View
    {
        return view('grade.sub-grade-edit', compact('sub_grade'));
    }

    /**
     * @param  Request $request
     * @param  SubGrade $sub_grade
     * @return JsonResponse
     */
    public function update(Request $request, SubGrade $sub_grade): JsonResponse
    {
        $request->validate(['label' => 'required|string|max:50']);

        try {
            $sub_grade->update($request->only('label'));

            return response()->json(['message' => Lang::get('admin.update-success')]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => Lang::get('admin.update-failed')], 500);
        }
    }

    /**
     * @param  SubGrade $sub_grade
     * @return JsonResponse
     */
    public function destroy(SubGrade $sub_grade): JsonResponse
    {
        try {
            $sub_grade->delete();

            return response()->json(['message' => Lang::get('admin.delete-success')]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => Lang::get('admin.delete-failed')], 500);
        }
    }
}
