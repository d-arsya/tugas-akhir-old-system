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
            'academic_years' => StudentGrade::groupBy('current_academic_year')->orderBy('current_academic_year', 'desc')->get(),
            'accountancies' => Accountancy::where('is_student_cost', 1)->get(),
            'grades' => Grade::all(),
            'sub_grades' => SubGrade::all(),
        ]);
    }

    /** Mengambil data list laporan tunggakan */
    public function arrearList(Request $request)
    {
        $studentInvoices = StudentInvoice::query()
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
                DB::raw('CASE
                    WHEN tbr_student_invoices.payment_method = "installment" AND tbr_student_invoices.status = "unpaid"
                        THEN tbr_student_invoices.amount - payed
                    ELSE tbr_student_invoices.amount
                END AS final_amount')
            ])
            ->leftJoin('students', 'student_invoices.student_id', 'students.id')
            ->leftJoin('student_grades', 'students.id', 'student_grades.student_id')
            ->leftJoin('accountancies', 'student_invoices.accountancy_id', 'accountancies.id')
            ->leftJoin(
                DB::raw(
                    '(
                SELECT *, SUM(tbr_student_invoice_transactions.pay) as payed
                FROM tbr_student_invoice_transactions
                GROUP by student_invoice_id)
                AS student_invoice_transactions'
                ),
                function ($query) {
                    $query->on('student_invoices.id', '=', 'student_invoice_id');
                }
            )
            ->where('student_invoices.due_date', '<', now())
            ->where('student_invoices.status', 'unpaid')
            ->groupBy('student_invoices.id');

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
                'total_arrear' => $this->filterArrearDt($studentInvoices, $request)->get()->sum('final_amount'),
                'input' => $request->all()
            ])->toJson();
    }

    /** Filter data list laporan tunggakan */
    public function filterArrearDt($query, Request $request)
    {
        $startDate = formatFromTo($request->input('from'), 'd/m/Y', 'Y-m-d 00:00:00');
        $endDate = formatFromTo($request->input('to'), 'd/m/Y', 'Y-m-d 00:00:00');

        return $query
            ->when($request->input('search.value'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query
                        ->where('nis', 'LIKE', '%' . $request->input('search.value') . '%')
                        ->orWhere('fullname', 'LIKE', '%' . $request->input('search.value') . '%')
                        ->orWhere('student_invoices.name', 'LIKE', '%' . $request->input('search.value') . '%')
                        ->orWhere('student_invoices.amount', 'LIKE', '%' . $request->input('search.value') . '%')
                        ->orWhere('due_date', 'LIKE', '%' . $request->input('search.value') . '%')
                        ->orWhere('due_date_grade', 'LIKE', '%' . $request->input('search.value') . '%')
                        ->orWhere('due_date_sub_grade', 'LIKE', '%' . $request->input('search.value') . '%');
                });
            })->when($request->input('academic_year'), function ($query) use ($request) {
                $query->where('due_date_academic_year', $request->academic_year);
            })->when($request->input('accountancy'), function ($query) use ($request) {
                $query->where('accountancies.name', $request->accountancy);
            })->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $query
                    ->whereDate('due_date', '>=', $startDate)
                    ->whereDate('due_date', '<=', $endDate);
            })->when($request->input('grade'), function ($query) use ($request) {
                $query->where('due_date_grade', $request->grade);
            })->when($request->input('sub_grade'), function ($query) use ($request) {
                $query->where('due_date_sub_grade', $request->sub_grade);
            });
    }

    /** Export data list laporan tunggakan */
    public function exportArrear(Request $request)
    {
        $studentInvoices = StudentInvoice::query()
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
                DB::raw('CASE
                    WHEN tbr_student_invoices.payment_method = "installment" AND tbr_student_invoices.status = "unpaid"
                        THEN tbr_student_invoices.amount - payed
                    ELSE tbr_student_invoices.amount
                END AS final_amount')
            ])
            ->leftJoin('students', 'student_invoices.student_id', 'students.id')
            ->leftJoin('student_grades', 'students.id', 'student_grades.student_id')
            ->leftJoin('accountancies', 'student_invoices.accountancy_id', 'accountancies.id')
            ->leftJoin(
                DB::raw(
                    '(
                SELECT *, SUM(tbr_student_invoice_transactions.pay) as payed
                FROM tbr_student_invoice_transactions
                GROUP by student_invoice_id)
                AS student_invoice_transactions'
                ),
                function ($query) {
                    $query->on('student_invoices.id', '=', 'student_invoice_id');
                }
            )
            ->where('student_invoices.due_date', '<', now())
            ->where('student_invoices.status', 'unpaid')
            ->groupBy('student_invoices.id');

        $report_arrears = $this->filterArrearDt($studentInvoices, $request)->get();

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
