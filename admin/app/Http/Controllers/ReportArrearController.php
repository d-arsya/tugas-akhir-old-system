<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Grade;
use App\Models\SubGrade;
use App\Models\Accountancy;
use App\Models\AcademicYear;
use App\Models\StudentGrade;
use Illuminate\Http\Request;
use App\Models\StudentInvoice;
use App\Exports\RecapReportExport;
use App\Models\StudentTransaction;
use Illuminate\Support\Facades\DB;
use App\Exports\ArrearReportExport;
use App\Exports\DetailReportExport;
use App\Models\StudentInvoiceTransaction;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Collection;

class ReportArrearController extends Controller
{
    /** Menampilkan halaman laporan tunggakan */
    public function arrear()
    {
        return view('report.arrear', [
            'academic_years' => StudentGrade::select('current_academic_year')
                ->distinct()
                ->orderBy('current_academic_year', 'desc')
                ->get(),
            'accountancies' => Accountancy::where('is_student_cost', 1)->get(),
            'grades' => Grade::all(),
            'sub_grades' => SubGrade::all(),
        ]);
    }

    /** Mengambil data list laporan tunggakan */
    public function arrearList(Request $request)
    {
        $studentInvoices = $this->baseArrearQuery();

        return DataTables::of($studentInvoices)
            ->editColumn('amount', function (StudentInvoice $studentInvoice) {
                return rupiah(
                    $studentInvoice->final_amount
                );
            })
            ->editColumn('due_date', function (StudentInvoice $studentInvoice) {
                return formatDate($studentInvoice->due_date, 'd F Y');
            })
            ->filter(function ($query) use ($request) {
                $this->filterArrearDt($query, $request);
            })
            ->addIndexColumn()
            ->with([
                'total_arrear' => $this->filterArrearDt($this->baseArrearQuery(), $request)->get()->sum('final_amount'),
                'input' => $request->all()
            ])->toJson();
    }

    /** Query dasar laporan tunggakan */
    protected function baseArrearQuery()
    {
        $prefix = DB::getTablePrefix();

        $paySubquery = DB::table('student_invoice_transactions')
            ->select('student_invoice_id', DB::raw('SUM(pay) as payed'))
            ->groupBy('student_invoice_id');

        return StudentInvoice::query()
            ->valid()
            ->select([
                'students.nis',
                'student_grades.fullname',
                'student_invoices.id as id',
                'student_invoices.name',
                'student_invoices.amount as student_invoice_amount',
                'student_invoices.due_date',
                'student_invoices.due_date_academic_year',
                'student_invoices.due_date_grade',
                'student_invoices.due_date_sub_grade',
                'student_invoices.status as status',
                'student_invoices.payment_method as payment_method',
                'accountancies.name as acc_name',
                DB::raw("CASE
                    WHEN {$prefix}student_invoices.payment_method = 'installment' AND {$prefix}student_invoices.status = 'unpaid'
                        THEN {$prefix}student_invoices.amount - COALESCE(payed, 0)
                    ELSE {$prefix}student_invoices.amount
                END AS final_amount")
            ])
            ->leftJoin('students', 'student_invoices.student_id', '=', 'students.id')
            ->leftJoin('student_grades', 'student_invoices.student_grade_id', '=', 'student_grades.id')
            ->leftJoin('accountancies', 'student_invoices.accountancy_id', '=', 'accountancies.id')
            ->leftJoinSub($paySubquery, 'student_invoice_transactions', function ($join) {
                $join->on('student_invoices.id', '=', 'student_invoice_transactions.student_invoice_id');
            })
            ->where('student_invoices.due_date', '<', now())
            ->where('student_invoices.status', 'unpaid');
    }

    /** Filter data list laporan tunggakan */
    public function filterArrearDt($query, Request $request)
    {
        $startDate = formatFromTo($request->input('from'), 'd/m/Y', 'Y-m-d 00:00:00');
        $endDate = formatFromTo($request->input('to'), 'd/m/Y', 'Y-m-d 00:00:00');

        return $query
            ->when($request->input('search.value'), function ($query) use ($request) {
                $search = $request->input('search.value');
                $query->where(function ($query) use ($search) {
                    $query
                        ->where('students.nis', 'LIKE', '%' . $search . '%')
                        ->orWhere('student_grades.fullname', 'LIKE', '%' . $search . '%')
                        ->orWhere('student_invoices.name', 'LIKE', '%' . $search . '%')
                        ->orWhereRaw("CAST(student_invoices.amount AS TEXT) LIKE ?", ['%' . $search . '%'])
                        ->orWhereRaw("CAST(student_invoices.due_date AS TEXT) LIKE ?", ['%' . $search . '%'])
                        ->orWhere('student_invoices.due_date_grade', 'LIKE', '%' . $search . '%')
                        ->orWhere('student_invoices.due_date_sub_grade', 'LIKE', '%' . $search . '%');
                });
            })->when($request->input('academic_year'), function ($query) use ($request) {
                $query->where('student_invoices.due_date_academic_year', $request->academic_year);
            })->when($request->input('accountancy'), function ($query) use ($request) {
                $query->where('accountancies.name', $request->accountancy);
            })->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $query
                    ->whereDate('student_invoices.due_date', '>=', $startDate)
                    ->whereDate('student_invoices.due_date', '<=', $endDate);
            })->when($request->input('grade'), function ($query) use ($request) {
                $query->where('student_invoices.due_date_grade', $request->grade);
            })->when($request->input('sub_grade'), function ($query) use ($request) {
                $query->where('student_invoices.due_date_sub_grade', $request->sub_grade);
            });
    }

    /** Export data list laporan tunggakan */
    public function exportArrear(Request $request)
    {
        $report_arrears = $this->filterArrearDt($this->baseArrearQuery(), $request)->get();

        return Excel::download(new ArrearReportExport($report_arrears, $request->all()), 'Laporan Tunggakan Pembayaran Santri.xlsx');
    }

    /** Logic untuk kalkulasi jumlah tagihan */
    protected function calculateAmount(StudentInvoice $studentInvoice)
    {
        if (
            $studentInvoice->status === "unpaid"
            && $studentInvoice->payment_method === "installment"
        ) {
            $pay = StudentInvoiceTransaction::where('student_invoice_id', $studentInvoice->id)->sum('pay');

            return $studentInvoice->amount - $pay;
        }

        return $studentInvoice->amount;
    }
}
