<?php

namespace App\Http\Controllers;

use App\Http\Services\StudentInvoiceService;
use App\Http\Services\StudentTransactionService;
use App\Models\SettingSchool;
use App\Models\Student;
use App\Models\StudentTransaction;
use Carbon\Carbon;
use PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StudentTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('student-transaction.index');
    }

    public function listTransaction()
    {
        $transactions = StudentTransaction::whereDate('paid_at', '=', Carbon::now())->get();

        $no = 0;
        $data = array();
        foreach ($transactions->load('studentInvoices') as $key => $transaction) {
            $transactionUrl = route('studentTransaction.edit', $transaction->id);

            $student = Student::find($transaction->studentInvoices[0]->student_id);

            $no++;
            $row = array();
            $row[] = $no;
            $row[] =  StudentTransactionService::getcodeDate($transaction);
            $row[] = 'Rp ' . number_format($transaction->amount, 0, ",", ".");
            $row[] = count($transaction->studentInvoices);
            $row[] = $transaction->desc;
            $row[] = $student->nis;
            $row[] = $student->studentGrades->firstWhere('grade_status', 'active')->fullname;
            $row[] = StudentTransactionService::getGradeSubGrade($transaction->studentGrades()->first());
            $row[] = StudentTransactionService::getActionTransaction($transactionUrl);
            $data[] = $row;
        }

        $output = array("data" => $data);
        return response()->json($output);
    }

    public function listTransactionServer(Request $request)
    {
        $orderColumn = $this->orderCol($request);
        $orderDirection = $request->order[0]['dir'];

        if($request->ajax()) {
            $prefix = DB::getTablePrefix();

            return datatables()->of(
                StudentTransaction::query()
                ->leftjoin('student_grades', 'student_transactions.student_grade_id', '=', 'student_grades.id')
                ->leftjoin('student_invoice_transactions', 'student_transactions.id', '=', 'student_invoice_transactions.student_transaction_id')
                ->leftjoin('student_invoices', 'student_invoice_transactions.student_invoice_id', '=', 'student_invoices.id')
                ->leftjoin('students', 'student_invoices.student_id', '=', 'students.id')
                ->select([
                    'student_transactions.id as id',
                    'student_transactions.paid_at as paid_at',
                    'student_transactions.student_transaction_code as student_transaction_code',
                    'student_transactions.amount as nominal',
                    DB::raw("count({$prefix}student_invoices.id) as item"),
                    'student_transactions.desc as keterangan',
                    'students.nis as nomor_induk',
                    'student_grades.fullname as atas_nama',
                    'student_grades.grade as grade',
                    'student_grades.sub_grade as sub_grade',
                ])
                ->where('student_transactions.status', 'valid')
                ->orderBy($orderColumn, $orderDirection)
                ->groupBy([
                    'student_transactions.id',
                    'student_transactions.paid_at',
                    'student_transactions.student_transaction_code',
                    'student_transactions.amount',
                    'student_transactions.desc',
                    'students.nis',
                    'student_grades.fullname',
                    'student_grades.grade',
                    'student_grades.sub_grade',
                ])
            )
            ->addIndexColumn()
            ->addColumn('id_pembayaran', function(StudentTransaction $transaction){
                $paid_at = Carbon::create($transaction->paid_at)->timestamp;
                $format_paid_at = formatDate($transaction->paid_at, 'd F Y\,\ H:i');
                return "<span class='d-none'>{$paid_at}</span> <div style='color: #E4007E'>{$transaction->student_transaction_code}</div> <div class='tbr_text-grey'>{$format_paid_at}</div>";
            })
            ->addColumn('nominal', function(StudentTransaction $transaction){
                return 'Rp ' . number_format($transaction->nominal, 0, ",", ".");
            })
            ->addColumn('kelas', function(StudentTransaction $transaction){

                return $transaction->grade .' '. $transaction->sub_grade;;
            })
            ->addColumn('action', function(StudentTransaction $transaction){
                $detailIcon = url('/assets/svg/icons/data_detail.svg');
                $url = route('studentTransaction.edit', $transaction->id);
                $actions = "<div class=\"action\">
                <a
                   href=\"{$url}\"
                    class=\"modal-with-zoom-anim ws-normal\">
                    <img src=\"" . $detailIcon . "\" alt=\"Detail\" >
                </a>
                </div>";

                return $actions;
            })
            ->filter(function ($query) use ($request, $prefix) {
                if (!empty($request->input('search.value'))) {
                    Log::info("jalan atas");
                    $search = $request->input('search.value');
                    $query
                        ->where('student_transactions.student_transaction_code', 'LIKE', '%' . $search . '%')
                        ->orWhereRaw("CAST({$prefix}student_transactions.amount AS TEXT) LIKE ?", ['%' . $search . '%'])
                        ->orWhere('student_transactions.desc', 'LIKE', '%' . $search . '%')
                        ->orWhere('student_grades.fullname', 'LIKE', '%' . $search . '%')
                        ->orWhere('student_grades.grade', 'LIKE', '%' . $search . '%')
                        ->orWhere('student_grades.sub_grade', 'LIKE', '%' . $search . '%')
                        ->orWhere('students.nis', 'LIKE', '%' . $search . '%');
                }
                else if(!empty($request->input('from'))) {
                    $startDate = formatFromTo($request->input('from'),'d/m/Y', 'Y-m-d 00:00:00');
                    $endDate = formatFromTo($request->input('to'),'d/m/Y', 'Y-m-d 00:00:00');
                    Log::info($startDate);
                    if($startDate && $endDate) {
                        $query
                            ->whereDate('student_transactions.paid_at', '>=', $startDate)
                            ->whereDate('student_transactions.paid_at', '<=', $endDate);
                    }
                }
            })
            ->rawColumns(['id_pembayaran', 'action'])
            ->make(true);
        }
    }

    protected function orderCol(Request $request)
    {
        $column = [
            'paid_at',
            'nominal',
            'item',
            'keterangan',
            'nomor_induk',
            'atas_nama',
            'grade',
        ];

        return $column[$request->order[0]['column'] - 1];
    }

    public function listTransactionAll()
    {
        $transactions = StudentTransaction::all();

        $no = 0;
        $data = array();
        foreach ($transactions->load('studentInvoices') as $key => $transaction) {
            $transactionUrl = route('studentTransaction.edit', $transaction->id);

            //dd($transaction->studentInvoices);
            $student = Student::find($transaction->studentInvoices[0]->student_id);

            $no++;
            $row = array();
            $row[] = $no;
            $row[] =  StudentTransactionService::getcodeDate($transaction);
            $row[] = 'Rp ' . number_format($transaction->amount, 0, ",", ".");
            $row[] = count($transaction->studentInvoices);
            $row[] = $transaction->desc;
            $row[] = $student->nis;
            $row[] = $student->studentGrades->firstWhere('grade_status', 'active')->fullname;
            $row[] = StudentTransactionService::getGradeSubGrade($student->studentGrades->firstWhere('grade_status', 'active'));
            $row[] = StudentTransactionService::getActionTransaction($transactionUrl);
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\StudentTransaction  $studentTransaction
     * @return \Illuminate\Http\Response
     */
    public function show(StudentTransaction $studentTransaction)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\StudentTransaction  $studentTransaction
     * @return \Illuminate\Http\Response
     */
    public function edit(StudentTransaction $transaction)
    {
        $student_id = $transaction->studentInvoices()->first()->student_id;
        $student = Student::withTrashed()->find($student_id);
        $invoices = $transaction->studentInvoices;
        $amount = [];
        foreach ($invoices as $key => $item) {
            if ($item->payment_method === 'installment') {
                foreach ($item->studentTransactions as $index => $value) {
                    $this_time = strtotime($transaction->paid_at);
                    $another_time = strtotime($value->paid_at);
                    if($this_time > $another_time) {
                        $amount[] = $value->amount;
                    }
                }
                $total_transaction = array_sum($amount);
                $total[] = $item->amount - $total_transaction;
            } else {
                $amount[] = $item->amount;
                $total[] = $item->amount;
            }
        }
        // dd($total);
        $total_amount = array_sum($total);
        $total_balance =  $total_amount - $transaction->amount;
        return view('student-transaction.detail', compact('student', 'transaction','invoices', 'total','total_amount', 'total_balance'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\StudentTransaction  $studentTransaction
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, StudentTransaction $transaction)
    {

    }

    public function printTransaction(StudentTransaction $transaction)
    {

    }

    public function viewDownloadTransaction(StudentTransaction $transaction)
    {

    }

    public function downloadTransaction(StudentTransaction $transaction)
    {

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\StudentTransaction  $studentTransaction
     * @return \Illuminate\Http\Response
     */
    public function destroy(StudentTransaction $studentTransaction)
    {
        //
    }
}
