<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Grade;
use App\Models\Registrant;
use App\Models\Student;
use App\Models\StudentGrade;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard
     */
    public function index(Request $request)
    {
        if ($request->user()->role == 'Kasir E-Wallet') {
            return redirect()->route('ewallet');
        }

        $academic_years = AcademicYear::where('id', '!=', 1)->get();
        $grades = Grade::orderBy('label')->get();

        $academic_year_id = isset($request->summary_academic_year) ? $request->summary_academic_year : 'all';
        $grade_id = isset($request->grade) ? $request->grade : 1;

        $countPSB = $this->countPSB($academic_year_id);

        return view('dashboard.index', compact('academic_years', 'grades', 'countPSB', 'academic_year_id', 'grade_id'));
    }

    /**
     * Mendapatkan jumlah pendaftar
     */
    public function countPSB($academic_year)
    {
        $registrants = Registrant::all();

        $countAllPSB = $registrants->count();

        $countApprovePSB = $registrants->where('approval_status', 'approve')->count();

        $countRejectPSB = $registrants->where('approval_status', 'reject')->count();

        if ($academic_year != 'all') {
            $countAllPSB = $registrants->where('academic_year_id', $academic_year)->count();

            $countApprovePSB = $registrants->filter(function ($value) use ($academic_year) {
                return $value->approval_status === 'approve' && $value->academic_year_id === $academic_year;
            })->count();

            $countRejectPSB = $registrants->filter(function ($value) use ($academic_year) {
                return $value->approval_status === 'reject' && $value->academic_year_id === $academic_year;
            })->count();
        }

        $countPSB = explode(',', $countAllPSB.','.$countApprovePSB.','.$countRejectPSB);

        return $countPSB;
    }

    /**
     * Mendapatkan jumlah santri selama 5 tahun ajaran ke belakang
     */
    public function chartStudent($grade = 1)
    {
        $data = [];
        $lastestAcademicYear = StudentGrade::orderByDesc('current_academic_year')->distinct()->pluck('current_academic_year')->first();

        $pastFiveYear = [];

        if (! $lastestAcademicYear) {
            return [];
        }

        for ($i = 0; $i < 5; $i++) {
            $explodedAcademicYear = explode('/', $lastestAcademicYear);

            $pastFiveYear[] = (intval($explodedAcademicYear[0]) - $i).'/'.(intval($explodedAcademicYear[0]) - ($i - 1));
        }

        foreach (array_reverse($pastFiveYear) as $index => $year) {
            $data[] = [
                'category' => $year,
                'value' => StudentGrade::where('current_academic_year', $year)->where('grade', $grade)->count(),
            ];
        }

        return $data;
    }

    /**
     * Mengambil data untuk pie chart
     */
    public function pieChartData()
    {
        $grades = Grade::orderBy('label')->get();
        $lastestAcademicYear = AcademicYear::where('is_current', 1)->first()->year ?? (date('Y') - 1).'/'.(date('Y'));

        $data = [];

        foreach ($grades as $key => $grade) {
            $data[] = [
                'grade' => "Kelas {$grade->label}",
                'value' => Student::query()
                    ->whereHas('studentGrades', function ($query) use ($grade, $lastestAcademicYear) {
                        $query
                            ->where('current_academic_year', $lastestAcademicYear)
                            ->where([
                                'grade' => $grade->label,
                                'grade_status' => 'active',
                            ]);
                    })
                    ->where('student_status', 'active')
                    ->count(),
            ];
        }

        if ($grades->count()) {
            $data[] = [
                'grade' => 'Keluar',
                'value' => Student::query()
                    ->whereHas('studentGrades', function ($query) use ($lastestAcademicYear) {
                        $query
                            ->where('current_academic_year', $lastestAcademicYear)
                            ->where(['grade_note' => 'keluar']);
                    })
                    ->where('student_status', 'inactive')
                    ->count(),
            ];
        }

        return $data;
    }
}
