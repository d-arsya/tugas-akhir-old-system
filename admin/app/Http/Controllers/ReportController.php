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
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Collection;

class ReportController extends Controller
{
    public function index()
    {
        return view('report.index');
    }

    public function income()
    {
        return view('report.income', [
            'academic_years' => StudentGrade::select('current_academic_year')
                ->distinct()
                ->orderBy('current_academic_year', 'desc')
                ->get(),
            'grades' => Grade::all(),
            'sub_grades' => SubGrade::all(),
        ]);
    }

    public function detailList(Request $request)
    {
        $report_details = StudentTransaction::query()
            ->where('student_transactions.status', 'valid')
            ->join('student_invoice_transactions', 'student_transactions.id', 'student_invoice_transactions.student_transaction_id')
            ->join('student_invoices', 'student_invoice_transactions.student_invoice_id', 'student_invoices.id')
            ->join('student_grades', 'student_transactions.student_grade_id', 'student_grades.id')
            ->join('students', 'student_grades.student_id', 'students.id')
            ->select([
                'student_transaction_code',
                'nis',
                'fullname',
                'student_transactions.amount',
                'grade',
                'sub_grade',
                'current_academic_year',
                DB::raw(
                    "STRING_AGG(tbr_student_invoices.name, ', ') as description"
                ),
                'student_transactions.created_at',
                'paid_at'
            ])
            ->groupBy([
                'student_transactions.id',
                'student_transaction_code',
                'nis',
                'fullname',
                'student_transactions.amount',
                'grade',
                'sub_grade',
                'current_academic_year',
                'student_transactions.created_at',
                'paid_at',
            ])
            ->when(!$request->input('order'), function ($query) {
                $query->orderBy('student_transactions.created_at');
            });

        return DataTables::eloquent($report_details)
            ->addIndexColumn()
            ->editColumn('student_transaction_code', function (StudentTransaction $student_transaction) {
                $paid_at = Carbon::create($student_transaction->paid_at)->timestamp;
                $format_paid_at = formatDate($student_transaction->paid_at, 'd F Y\,\ H:i');
                return "<div class='tbr_weight-semi-bold tbr_text-primary'>{$student_transaction->student_transaction_code}</div> <div class='tbr_text-grey'>{$format_paid_at}</div>";
            })
            ->editColumn('amount', function (StudentTransaction $student_transaction) {
                return rupiah($student_transaction->amount);
            })
            ->editColumn('description', function (StudentTransaction $student_transaction) {
                $tooltip_title = "";
                $descriptions = explode(", ", $student_transaction->description);
                $descriptions = collect($descriptions)->sort()->toArray();

                if (count($descriptions) <= 2) {
                    return $student_transaction->description;
                }

                $tooltip_title .= "<ul class=pl-4>";
                foreach ($descriptions as $description) {
                    $tooltip_title .= "<li class=text-left>" . $description . "</li>";
                }
                $tooltip_title .= "</ul>";

                $description = implode(", ", array_slice($descriptions, 0, 2));

                return
                    "<span data-html='true' data-toggle='tooltip' data-placement='top' data-custom-class='tbr_income_desc' title='{$tooltip_title}'>
                        {$description} ...
                    </span>";
            })
            ->filter(function ($query) use ($request) {
                $this->filterDetailDt($query, $request);
            })
            ->rawColumns(['student_transaction_code', 'description'])
            ->with([
                'total_income' => $this->filterDetailDt($report_details, $request)->get()->sum('amount'),
                'input' => $request->all()
            ])->toJson();
    }

    protected function filterDetailDt($query, Request $request)
    {
        $startDate = formatFromTo($request->input('from'), 'd/m/Y', 'Y-m-d 00:00:00');
        $endDate = formatFromTo($request->input('to'), 'd/m/Y', 'Y-m-d 00:00:00');

        return $query->when($request->input('search.value'), function ($query) use ($request) {
            $query->where(function ($query) use ($request) {
                $query
                    ->where('student_transactions.student_transaction_code', 'LIKE', '%' . $request->input('search.value') . '%')
                    ->orWhere('student_transactions.amount', 'LIKE', '%' . $request->input('search.value') . '%')
                    ->orWhere('student_transactions.desc', 'LIKE', '%' . $request->input('search.value') . '%')
                    ->orWhere('student_grades.fullname', 'LIKE', '%' . $request->input('search.value') . '%')
                    ->orWhere('student_grades.grade', 'LIKE', '%' . $request->input('search.value') . '%')
                    ->orWhere('student_grades.sub_grade', 'LIKE', '%' . $request->input('search.value') . '%')
                    ->orWhere('students.nis', 'LIKE', '%' . $request->input('search.value') . '%');
            });
        })->when($request->input('academic_year'), function ($query) use ($request) {
            $query->where('current_academic_year', $request->academic_year);
        })->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
            $query->whereDate('student_transactions.paid_at', '>=', $startDate)
                ->whereDate('student_transactions.paid_at', '<=', $endDate);
        })->when($request->input('grade'), function ($query) use ($request) {
            $query->where('grade', $request->grade);
        })->when($request->input('sub_grade'), function ($query) use ($request) {
            $query->where('sub_grade', $request->sub_grade);
        });
    }

    public function exportDetail(Request $request)
    {
        $query_report_details = StudentTransaction::query()
            ->where('student_transactions.status', 'valid')
            ->join('student_invoice_transactions', 'student_transactions.id', 'student_invoice_transactions.student_transaction_id')
            ->join('student_invoices', 'student_invoice_transactions.student_invoice_id', 'student_invoices.id')
            ->join('student_grades', 'student_transactions.student_grade_id', 'student_grades.id')
            ->join('students', 'student_grades.student_id', 'students.id')
            ->select([
                'student_transaction_code',
                'nis',
                'fullname',
                'student_transactions.amount',
                'grade',
                'sub_grade',
                DB::raw(
                    'GROUP_CONCAT(tbr_student_invoices.name separator ", ") as description'
                ),
                'student_transactions.created_at',
                'paid_at'
            ])
            ->groupBy('student_transactions.id')
            ->orderBy('student_transactions.created_at');

        $report_details = $this->filterDetailDt($query_report_details, $request)->get();

        return Excel::download(new DetailReportExport($report_details, $request->all()), 'Laporan Pembayaran Santri (Rincian).xlsx');
    }

    protected $transactionId = [];

    public function recapList(Request $request)
    {
        $accountancies = Accountancy::whereNotNull('parent_id')->where('is_student_cost', 1)->get();

        $dt = [];

        $total_amount = 0;

        foreach ($accountancies as $accountancy) {
            $recap_data = $this->filterRecapInvoiceDt($request, $accountancy);
            $calculated_result = $this->calculateTotalAmount($recap_data, $request);

            $row = [];
            $row['acc_name'] = $accountancy->name;
            $row['total_amount'] = rupiah($calculated_result);
            $total_amount = $total_amount + $calculated_result;
            $dt[] = $row;
        }

        return DataTables::of($dt)->addIndexColumn()->with([
            'total_amount' => $total_amount,
            'total_data' => $accountancies->count(),
            'input' => $request->all()
        ])->toJson();
    }

    protected function filterRecapInvoiceDt(Request $request, Accountancy $accountancy)
    {
        $startDate = formatFromTo($request->input('from'), 'd/m/Y', 'Y-m-d 00:00:00');
        $endDate = formatFromTo($request->input('to'), 'd/m/Y', 'Y-m-d 00:00:00');

        return StudentInvoice::query()
            ->whereHas('studentTransactions', function ($query) {
                $query->where('status', 'valid');
            })
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $query->whereHas('studentTransactions', function ($query) use ($startDate, $endDate) {
                    $query
                        ->whereDate('student_transactions.paid_at', '>=', $startDate)
                        ->whereDate('student_transactions.paid_at', '<=', $endDate);
                });
            })
            ->when($request->input('academic_year'), function ($query) use ($request) {
                $query->whereHas('studentGrade', function ($query) use ($request) {
                    $query->where('current_academic_year', $request->academic_year);
                });
            })
            ->when($request->input('grade'), function ($query) use ($request) {
                $query->whereHas('studentGrade', function ($query) use ($request) {
                    $query->where('grade', $request->grade);
                });
            })
            ->when($request->input('sub_grade'), function ($query) use ($request) {
                $query->whereHas('studentGrade', function ($query) use ($request) {
                    $query->where('sub_grade', $request->sub_grade);
                });
            })
            ->where('accountancy_id', $accountancy->id)
            ->get();
    }

    protected function filterRecapTransactionDt($studentTransaction, Request $request)
    {
        $startDate = formatFromTo($request->input('from'), 'd/m/Y', 'Y-m-d 00:00:00');
        $endDate = formatFromTo($request->input('to'), 'd/m/Y', 'Y-m-d 00:00:00');

        return $studentTransaction
            ->when($request->input('academic_year'), function ($query) use ($request) {
                $query->whereHas('studentGrade', function ($query) use ($request) {
                    $query->where('current_academic_year', $request->academic_year);
                });
            })
            ->when($request->input('grade'), function ($query) use ($request) {
                $query->whereHas('studentGrade', function ($query) use ($request) {
                    $query->where('grade', $request->grade);
                });
            })
            ->when($request->input('sub_grade'), function ($query) use ($request) {
                $query->whereHas('studentGrade', function ($query) use ($request) {
                    $query->where('sub_grade', $request->sub_grade);
                });
            })
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $query
                    ->whereDate('paid_at', '>=', $startDate)
                    ->whereDate('paid_at', '<=', $endDate);
            });
    }

    protected function calculateTotalAmount(Collection $studentInvoices, $request)
    {
        $total_amount = 0;

        foreach ($studentInvoices as $studentInvoice) {
            if (
                ($studentInvoice->status === "unpaid" && $studentInvoice->payment_method === "installment")
                || $studentInvoice->studentTransactions->count() > 1
            ) {
                $total_amount =
                    $total_amount + $this->filterRecapTransactionDt(
                        $studentInvoice->studentTransactions(),
                        $request
                    )
                    ->where('student_transactions.status', 'valid')
                    ->sum('student_invoice_transactions.pay');
            } else {
                $total_amount = $total_amount + $studentInvoice->amount;
                $this->transactionId[] = $studentInvoice->studentTransactions->first()->id;
            }
        }

        return $total_amount;
    }

    protected function getCreatedAt(Collection $collection)
    {
        info($collection);
        $created_at = [];
        foreach ($collection as $index => $item) {
            $created_at[] = $item->created_at;
        }

        return collect($created_at);
    }

    public function exportRecap(Request $request)
    {
        $accountancies = Accountancy::whereNotNull('parent_id')->where('is_student_cost', 1)->get();

        $dt = [];

        foreach ($accountancies as $index => $accountancy) {
            $recap_data = $this->filterRecapInvoiceDt($request, $accountancy);
            $calculated_result = $this->calculateTotalAmount($recap_data, $request);
            $created_at = $this->getCreatedAt($recap_data);

            $row = [];
            $row['acc_name'] = $accountancy->name;
            $row['total_amount'] = $calculated_result;
            $row['first'] = $created_at->first();
            $row['last'] = $created_at->last();
            $dt[] = $row;
        }

        $created_at = [];
        foreach ($dt as $key => $created) {
            if ($created['first'] != null) {
                $created_at[] = $created['first'];
                $created_at[] = $created['last'];
            }
        }
        $created_reports = collect($created_at);
        $first_reports = $created_reports->first();
        $last_reports = $created_reports->last();

        return Excel::download(new RecapReportExport(collect($dt), $request->all(), $first_reports, $last_reports), 'Laporan Pembayaran Santri (Rekapitulasi).xlsx');
    }
}
