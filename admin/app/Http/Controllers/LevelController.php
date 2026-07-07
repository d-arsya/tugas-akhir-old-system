<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Level;
use App\Models\Major;
use Illuminate\Http\Request;
use App\Http\Requests\LevelRequest;
use App\Http\Services\LevelService;
use App\Models\AcademicYear;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Lang;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Services\RegistrantService;

class LevelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $levels = Level::get();
        return view('level.index', compact('levels'));
    }

    /**
     * Display a list of majors.
     *
     * @return \Illuminate\Http\Response
     */
    public function list()
    {
        $levels = Level::latest()
            ->get();

        $no = 0;
        $data = array();
        foreach ($levels as $level) {
            $editUrl = route('level.edit', ['level' => $level->id]);
            $deleteUrl = route('level.destroy', ['level' => $level->id]);

            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $level->name;
            $row[] = LevelService::getLevelStatus($level->status);
            $row[] = RegistrantService::datatableDate($level->created_at, 'Y-m-d H:i:s', 'd F Y \j\a\m H.i');
            $row[] = LevelService::delegateAction($level, $editUrl, $deleteUrl);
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
    public function store(LevelRequest $request)
    {
        try {
            $level = Level::create([
                'name'      => $request->name,
                'status'    => $request->status,
            ]);

            $this->createQuota($level);

            return response()->json(['message' => 'Data berhasil disimpan ke dalam basis data.'], 200);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => 'Terjadi kesalahan. Data gagal disimpan ke dalam basis data.'], 500);
        }
    }

    /**
     * Membuat quota dengan data null
     *
     * @param  mixed $level
     * @return void
     */
    protected function createQuota($level)
    {
        $academic_years = AcademicYear::query();

        $level->academicYears()->attach($academic_years->pluck('id')->toArray());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Level  $level
     * @return \Illuminate\Http\Response
     */
    public function show(Level $level)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Level  $level
     * @return \Illuminate\Http\Response
     */
    public function edit(Level $level)
    {
        return view('level.edit-level', ['level_edits' => $level]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Level  $level
     * @return \Illuminate\Http\Response
     */
    public function update(LevelRequest $request, Level $level)
    {
        try {
            $level->update([
                'name'      => $request->name,
                'status'    => $request->status,
            ]);

            return response()->json(['message' => 'Data berhasil disimpan ke dalam basis data.'], 200);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => 'Terjadi kesalahan. Data gagal disimpan ke dalam basis data.'], 500);
        }
    }

    /**
     * Menampilkan halaman hapus jenjang
     *
     * @param  \App\Models\Level  $level
     * @return \Illuminate\Contracts\View\View
     */
    public function showDestroy(Level $level)
    {
        return view('level.delete.delete', [
            'level' => $level
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Level  $level
     * @return \Illuminate\Http\Response
     */
    public function destroy(Level $level)
    {
        try {
            $level->academicYears()->detach();

            $level->delete();

            session()->flash('delete', 'success');

            return response()->json([
                'message' => Lang::get('admin.delete-success'),
                'redirect' => route('level.index')
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => 'Data gagal dihapus dari basis data'], 500);
        }
    }

    /**
     * Menampilkan halaman delgasi jurusan
     *
     * @param  \App\Models\Level $level
     * @return \Illuminate\Contracts\View\View
     */
    public function showDelegateMajor(Level $level)
    {
        return view('level.delete.delegate-major', [
            'level' => $level,
            'levels' => Level::whereNotIn('id', [$level->id])->get()
        ]);
    }

    /**
     * Mendelegasikan jurusan ke jenjang baru
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\Level $level
     * @return \Illuminate\Http\Response
     */
    public function delegateMajor(Request $request, Level $level)
    {
        $this->validate(
            $request,
            ['level_id' => 'required'],
            ['level_id.required' => 'Kolom jenjang wajib untuk dipilih.'],
        );

        try {
            foreach ($level->majors as $key => $major) {
                $major->update(['level_id' => $request->level_id]);
            }

            if ($level->grades->count()) {
                return response()->json([
                    'message' => Lang::get('admin.delegate-success', ['society' => 'jurusan']),
                    'redirect' => route('level.showDelegateGrade', $level->id)
                ]);
            }

            if ($level->registrants->count()) {
                return response()->json([
                    'message' => Lang::get('admin.delegate-success', ['society' => 'jurusan']),
                    'redirect' => route('level.showDelegateRegistrant', $level->id)
                ]);
            }

            if ($level->studentGrades->count()) {
                return response()->json([
                    'message' => Lang::get('admin.delegate-success', ['society' => 'jurusan']),
                    'redirect' => route('level.showDelegateStudent', $level->id)
                ]);
            }

            $this->updateQuota($request, $level);

            $level->academicYears()->detach();

            $level->delete();

            session()->flash('delete', 'success');

            return response()->json([
                'message' => Lang::get('admin.delegate-success', ['society' => 'jurusan']),
                'redirect' => route('level.index'),
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => Lang::get('admin.update-failed')], 500);
        }
    }

    /**
     * Menampilkan halaman delgasi kelas
     *
     * @param  \App\Models\Level $level
     * @return \Illuminate\Contracts\View\View
     */
    public function showDelegateGrade(Level $level)
    {
        return view('level.delete.delegate-grade', [
            'level' => $level,
            'levels' => Level::whereNotIn('id', [$level->id])->get()
        ]);
    }

    /**
     * Mendelegasikan kelas ke jenjang baru
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\Level $level
     * @return \Illuminate\Http\Response
     */
    public function delegateGrade(Request $request, Level $level)
    {
        $this->validate(
            $request,
            ['level_id' => 'required'],
            ['level_id.required' => 'Kolom jenjang wajib untuk dipilih.'],
        );

        try {
            foreach ($level->grades as $key => $grade) {
                $grade->update(['level_id' => $request->level_id]);
            }

            if ($level->registrants->count()) {
                return response()->json([
                    'message' => Lang::get('admin.delegate-success', ['society' => 'kelas']),
                    'redirect' => route('level.showDelegateRegistrant', $level->id)
                ]);
            }

            if ($level->studentGrades->count()) {
                return response()->json([
                    'message' => Lang::get('admin.delegate-success', ['society' => 'kelas']),
                    'redirect' => route('level.showDelegateStudent', $level->id)
                ]);
            }

            $this->updateQuota($request, $level);

            $level->academicYears()->detach();

            $level->delete();

            session()->flash('delete', 'success');

            return response()->json([
                'message' => Lang::get('admin.delegate-success', ['society' => 'kelas']),
                'redirect' => route('level.index'),
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => Lang::get('admin.update-failed')], 500);
        }
    }

    /**
     * Menampilkan halaman delgasi pendaftar
     *
     * @param  \App\Models\Level $level
     * @return \Illuminate\Contracts\View\View
     */
    public function showDelegateRegistrant(Level $level)
    {
        return view('level.delete.delegate-registrant', [
            'level' => $level,
            'levels' => Level::whereNotIn('id', [$level->id])->get()
        ]);
    }

    /**
     * Mendelegasikan pendaftar ke jenjang baru
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\Level $level
     * @return \Illuminate\Http\Response
     */
    public function delegateRegistrant(Request $request, Level $level)
    {
        $this->validate(
            $request,
            ['level_id' => 'required'],
            ['level_id.required' => 'Kolom jenjang wajib untuk dipilih.'],
        );

        try {
            foreach ($level->registrants as $key => $registrant) {
                $registrant->update(['level_id' => $request->level_id]);
            }

            if ($level->studentGrades->count()) {
                return response()->json([
                    'message' => Lang::get('admin.delegate-success', ['society' => 'PSB']),
                    'redirect' => route('level.showDelegateStudent', $level->id)
                ]);
            }

            $this->updateQuota($request, $level);

            $level->academicYears()->detach();

            $level->delete();

            session()->flash('delete', 'success');

            return response()->json([
                'message' => Lang::get('admin.delegate-success', ['society' => 'PSB']),
                'redirect' => route('level.index'),
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => Lang::get('admin.update-failed')], 500);
        }
    }

    /**
     * Menampilkan halaman delgasi santri
     *
     * @param  \App\Models\Level $level
     * @return \Illuminate\Contracts\View\View
     */
    public function showDelegateStudent(Level $level)
    {
        return view('level.delete.delegate-student', [
            'level' => $level,
            'levels' => Level::whereNotIn('id', [$level->id])->get()
        ]);
    }

    /**
     * Mendelegasikan santri ke jenjang baru
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\Level $level
     * @return \Illuminate\Http\Response
     */
    public function delegateStudent(Request $request, Level $level)
    {
        $this->validate(
            $request,
            ['level_id' => 'required'],
            ['level_id.required' => 'Kolom jenjang wajib untuk dipilih.'],
        );

        try {
            foreach ($level->students as $key => $student) {
                $student->update(['level_id' => $request->level_id]);
            }

            $this->updateQuota($request, $level);

            $level->academicYears()->detach();

            $level->delete();

            session()->flash('delete', 'success');

            return response()->json([
                'message' => Lang::get('admin.delegate-success', ['society' => 'santri']),
                'redirect' => route('level.index'),
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => Lang::get('admin.update-failed')], 500);
        }
    }

    /**
     * Update pivot quota
     *
     * @param  mixed $request
     * @param  mixed $level
     * @return mixed
     */
    protected function updateQuota($request, $level)
    {
        $new_level = Level::find($request->level_id);

        foreach ($new_level->academicYears as $index => $academic_year) {
            $quota = $level->academicYears->where('id', $academic_year->id)->first()->pivot->quota;
            $academic_year->pivot->update(['quota' => $academic_year->pivot->quota + $quota]);
        }
    }

    /**
     * Mengambil data jenjang berdasarkan kelas
     *
     * @param  \App\Models\Grade $grade
     * @return \Illuminate\Http\Response
     */
    public function getLevelbyGrade(Grade $grade)
    {
        try {
            return response()->json(['level' => $grade->level], 200);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'failed'], 500);
        }
    }

    /**
     * Mengambil data jenjang menggunakan yajra
     *
     * @return json
     */
    public function levelList()
    {
        $level = Level::select(['name', 'id'])->orderBy('id');

        return DataTables::of($level)
            ->addColumn('copy', function ($level) {
                return
                    '<span class="copy" data-clipboard-text="' . $level->id . '" data-original-title="Copied!" title="">
                        <img class="ml-1" src="' . asset('assets/svg/icons/copy.svg') . '" alt="Copy">
                    </span>';
            })->rawColumns(['copy'])->make(true);
    }
}
