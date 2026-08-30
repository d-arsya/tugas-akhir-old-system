<?php

namespace App\Http\Controllers;

use PDF;
use Carbon\Carbon;
use App\Models\Grade;
use App\Models\SubGrade;
use App\Models\Accountancy;
use Illuminate\Support\Arr;
use App\Models\StudentGrade;
use Illuminate\Http\Request;
use App\Models\SettingSchool;
use App\Models\StudentInvoice;
use App\Http\Traits\UUIDTraits;
use App\Models\StudentCostTerm;
use App\Models\StudentTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use App\Http\Requests\StudentInvoiceRequest;
use App\Http\Services\StudentInvoiceService;

class StudentInvoiceController extends Controller
{
    use UUIDTraits;

    /**
     * Menampilkan halaman list invoice siswa.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('student-invoice.index', [
            'grades' => Grade::all(),
            'subgrades' => SubGrade::all(),
        ]);
    }

    /**
     * Menampilkan list siswa dengan menggunakan `serverside rendering`
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function studentListServerSide(Request $request)
    {
        if (!$request->ajax()) {
            return abort(405);
        }

        $orderColumn = $this->orderCol($request);
        $orderDirection = $request->order[0]['dir'];
        $prefix = DB::getTablePrefix();

        return datatables()->of(
            StudentGrade::query()
                ->leftjoin('students', 'student_grades.student_id', '=', 'students.id')
                ->leftjoin('student_invoices', 'student_grades.id', '=', 'student_invoices.student_grade_id')
                ->select([
                    'students.id as id',
                    'students.nis as nomor_induk',
                    'student_grades.id as student_grade_id',
                    'student_grades.fullname as nama_lengkap',
                    'student_grades.father_fullname as father_name',
                    'student_grades.guardian_fullname as guardian_name',
                    'student_grades.grade as kelas',
                    'student_grades.sub_grade as sub_kelas',
                    DB::raw("count(CASE WHEN {$prefix}student_invoices.validity_status = '1' THEN {$prefix}student_invoices.validity_status END) as tagihan"),
                    DB::raw("count(CASE WHEN {$prefix}student_invoices.status = 'unpaid' AND {$prefix}student_invoices.validity_status = '1' THEN {$prefix}student_invoices.validity_status END) as blm_lunas"),
                ])
                ->where('student_grades.grade_status', '=', 'active')
                ->orderBy($orderColumn, $orderDirection)
                ->groupBy([
                    'student_grades.id',
                    'students.id',
                    'students.nis',
                    'student_grades.fullname',
                    'student_grades.father_fullname',
                    'student_grades.guardian_fullname',
                    'student_grades.grade',
                    'student_grades.sub_grade',
                ])
        )
            ->addIndexColumn()
            ->addColumn('ortu_wali', function (StudentGrade $studentGrade) {
                if ($studentGrade->father_name) {
                    return $studentGrade->father_name;
                } else {
                    return $studentGrade->guardian_name;
                }
            })
            ->addColumn('action', function (StudentGrade $studentGrade) {
                $url = route('studentInvoice.edit', $studentGrade->student_grade_id);
                $actions = '<div class="action">
                    <a
                        href="' . $url . '"
                        class="tbr_academic_year_action">
                        <svg id="Group_6786" data-name="Group 6786" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <rect id="Rectangle_2778" data-name="Rectangle 2778" width="24" height="24" fill="none"/>
                            <rect id="Rectangle_2779" data-name="Rectangle 2779" width="16" height="3" rx="1.5" transform="translate(4 5)" fill="#e4007e"/>
                            <path id="Path_954" data-name="Path 954" d="M5.5,15h13a1.5,1.5,0,0,1,0,3H5.5a1.5,1.5,0,0,1,0-3Zm0-5h13a1.5,1.5,0,0,1,0,3H5.5a1.5,1.5,0,0,1,0-3Z" fill="#e4007e" fill-rule="evenodd" opacity="0.3"/>
                        </svg>
                    </a>
                </div>';

                return $actions;
            })
            ->filter(function ($query) use ($request) {
                if (!empty($request->input('search.value'))) {
                    $query
                        ->where('students.nis', 'LIKE', '%' . $request->input('search.value') . '%')
                        ->orWhere(function($query) use($request) {
                            $query
                            ->orWhere('student_grades.fullname', 'LIKE', '%' . $request->input('search.value') . '%')
                            ->orWhere('student_grades.father_fullname', 'LIKE', '%' . $request->input('search.value') . '%')
                            ->orWhere('student_grades.grade', 'LIKE', '%' . $request->input('search.value') . '%')
                            ->orWhere('student_grades.sub_grade', 'LIKE', '%' . $request->input('search.value') . '%')
                            ->orWhere('students.nis', 'LIKE', '%' . $request->input('search.value') . '%');
                        });
                }

                if (!empty($request->input('kelas')) && !empty($request->input('sub_kelas'))) {
                    $query
                        ->where('student_grades.grade', '=', $request->input('kelas'))
                        ->where('student_grades.sub_grade', '=', $request->input('sub_kelas'));
                }

                if (!empty($request->input('kelas'))) {
                    $query->where('student_grades.grade', '=', $request->input('kelas'));
                }

                if (!empty($request->input('sub_kelas'))) {
                    $query
                        ->where('student_grades.sub_grade', '=', $request->input('sub_kelas'));
                }
                
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\StudentInvoice  $studentInvoice
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, StudentInvoice $studentInvoice)
    {
        try {
            $studentInvoice->update([
                'note' => $request->note,
            ]);
            return response()->json(['message' => 'Data berhasil diupdate.'], 200);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => 'Data gagal diupdate.'], 500);
        }
    }


    /**
     * List nama kolom yang dapat di urutkan
     *
     * @param  \Illuminate\Http\Request
     * @return String
     */
    protected function orderCol(Request $request)
    {
        $column = [
            'nomor_induk',
            'nama_lengkap',
            'father_name',
            'guardian_name',
            'kelas',
            'sub_kelas',
            'tagihan',
            'blm_lunas',
        ];

        return $column[$request->order[0]['column'] - 1];
    }

    /**
     * Menampilkan halman pembayaran santri.
     *
     * @param  \App\Models\StudentGrade $studentGrade
     * @return \Illuminate\View\View
     */
    public function edit(StudentGrade $studentGrade)
    {
        $bills = Accountancy::whereNotNull('parent_id')->where('is_student_cost', 1)->get();
        $invoice = StudentInvoice::where('student_grade_id', $studentGrade->id)->where('validity_status', 1)->with('studentTransactions')->get();
        $amount_transactions = [];
        $amount_invoices = [];

        foreach ($invoice as $key => $item) {
            $amount_invoices[] = $item->amount;
            foreach ($item->studentTransactions->where('status', 'valid') as $key => $value) {
                $amount_transactions[$value->id] = $value->amount !== null ? $value->amount : 0;
            }
        }

        $paid = array_sum($amount_transactions);
        $unpaid = array_sum($amount_invoices);
        $total = ($unpaid - $paid);

        return view('student-invoice.detail', compact('studentGrade', 'bills', 'invoice', 'total'));
    }

    /**
     * Menampilkan list tagihan menggunakan metode serverside rendering
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\StudentGrade $studentGrade
     * @return \Illuminate\Http\JsonResponse
     */
    public function listBillServerSide(Request $request, StudentGrade $studentGrade)
    {
        if (!$request->ajax()) {
            abort(405);
        }

        $orderColumn = $this->orderColBill($request);
        $orderDirection = $request->order[0]['dir'];

        $paid_button = $request->input('paid');
        $unpaid_button = $request->input('unpaid');
        $prefix = DB::getTablePrefix();

        return datatables()->of(
            StudentInvoice::query()
                ->leftjoin('student_invoice_transactions', 'student_invoices.id', '=', 'student_invoice_transactions.student_invoice_id')
                ->leftjoin('student_transactions', 'student_invoice_transactions.student_transaction_id', '=', 'student_transactions.id')
                ->leftjoin('student_grades', 'student_invoices.student_grade_id', '=', 'student_grades.id')
                ->select([
                    'student_invoices.id as rank',
                    'student_invoices.id as id',
                    'student_invoices.name as nama_biaya',
                    'student_invoices.amount as biaya_tagihan',
                    'student_invoices.status as status_biaya',
                    'student_invoices.payment_method as method_biaya',
                    'student_invoices.unique_id',
                    DB::raw("COALESCE(SUM(CASE WHEN {$prefix}student_transactions.status = 'valid' THEN {$prefix}student_invoice_transactions.pay ELSE 0 END), 0) as dibayar_tagihan"),
                    'student_invoices.due_date as due_date',
                ])
                ->where('student_grades.id', $studentGrade->id)
                ->where('student_invoices.validity_status', 1)
                ->where(function ($query) use ($paid_button, $unpaid_button) {
                    $query
                        ->when($paid_button === 'deactive' && $unpaid_button === 'deactive', function ($query) {
                            return $query
                                ->where('student_invoices.status', 'unpaid')
                                ->whereDate('student_invoices.reminder', '<', Carbon::now());
                        })
                        ->when($paid_button === 'active' && $unpaid_button === 'deactive', function ($query) {
                            return $query
                                ->where('student_invoices.status', 'paid')
                                ->orWhereDate('student_invoices.reminder', '<', Carbon::now());
                        })
                        ->when($unpaid_button === 'active' && $paid_button === 'deactive', function ($query) {
                            return $query
                                ->where('student_invoices.status', 'unpaid');
                        });
                })
                ->orderBy($orderColumn, $orderDirection)
                ->groupBy('student_invoices.id')
        )
            ->addIndexColumn()
            ->addColumn('checkBox', function (StudentInvoice $studentInvoice) {
                if (
                    $studentInvoice->status_biaya === 'unpaid'
                    || $studentInvoice->status_biaya === 'unpaid'
                    && $studentInvoice->method_biaya === 'installment'
                ) {
                    return
                        "<div class=\"custom-control custom-checkbox\">
                            <input
                                type=\"checkbox\"
                                id=\"data_{$studentInvoice->rank}\"
                                name=\"checkbox-datatable\"
                                class=\"custom-control-input tbr_data_check\"
                                data-id=\"{$studentInvoice->id}\"
                                data-row=\"{$studentInvoice->rank}\"
                                onclick=\"checkCheckbox();\"
                            >
                            <label class=\"custom-control-label\" for=\"data_{$studentInvoice->rank}\"></label>
                        </div>";
                } else {
                    return "";
                }
            })
            ->addColumn('biaya', function (StudentInvoice $studentInvoice) {
                return 'Rp ' . number_format($studentInvoice->biaya_tagihan, 0, ",", ".");
            })
            ->addColumn('dibayar', function (StudentInvoice $studentInvoice) {
                return 'Rp ' . number_format($studentInvoice->dibayar_tagihan, 0, ",", ".");
            })
            ->addColumn('balance', function (StudentInvoice $studentInvoice) {

                return 'Rp ' . number_format($studentInvoice->biaya_tagihan - $studentInvoice->dibayar_tagihan, 0, ",", ".");
            })
            ->addColumn('status', function (StudentInvoice $studentInvoice) {
                if ($studentInvoice->status_biaya === 'unpaid' && $studentInvoice->method_biaya === null) {
                    return "<span class='tbr_label tbr_label-danger'>Belum Dibayar</span>";
                } else if ($studentInvoice->status_biaya === 'paid' && $studentInvoice->method_biaya === 'installment' || $studentInvoice->method_biaya === 'cash') {
                    return "<span class='tbr_label tbr_label-success'>Dibayar</span>";
                } else if ($studentInvoice->status_biaya === 'unpaid' && $studentInvoice->method_biaya === 'installment') {
                    return "<span class='tbr_label tbr_label-warning'>Diangsur</span>";
                }
            })
            ->addColumn('jatuh_tempo', function (StudentInvoice $studentInvoice) {
                return "<span class='d-none'>" . Carbon::create($studentInvoice->due_date)->timestamp . "</span>" . formatDate($studentInvoice->due_date, 'd F Y');
            })
            ->addColumn('action', function (StudentInvoice $studentInvoice) {
                $detailIcon = url('/assets/svg/icons/data_detail.svg');
                $url = route('studentInvoice.detailBill', $studentInvoice->id);
                $actions = "<div class=\"action\">
                    <a
                    href=\"{$url}\"
                        class=\"modal-with-zoom-anim ws-normal\">
                        <img src=\"" . $detailIcon . "\" alt=\"Detail\" >
                    </a>
                </div>";

                return $actions;
            })
            ->filter(function ($query) use ($request) {
                if (!empty($request->input('search.value'))) {
                    $search = $request->input('search.value');
                    $query
                        ->where('student_invoices.name', 'LIKE', '%' . $search . '%')
                        ->orWhereRaw("CAST(student_invoices.amount AS TEXT) LIKE ?", ['%' . $search . '%'])
                        ->orWhere('student_invoices.status', 'LIKE', '%' . $search . '%')
                        ->orWhere('student_invoices.payment_method', 'LIKE', '%' . $search . '%')
                        ->orWhereRaw("CAST(student_invoices.due_date AS TEXT) LIKE ?", ['%' . $search . '%']);
                } else if (!empty($request->input('cost'))) {
                    Log::info($request->input('cost'));
                    $query
                        ->where('student_invoices.name', 'LIKE', '%' . $request->input('cost') . '%');
                }
            })
            ->rawColumns(['checkBox', 'status', 'jatuh_tempo', 'action'])
            ->make(true);
    }

    /**
     * List nama kolom yang dapat di urutkan
     *
     * @param  \Illuminate\Http\Request
     * @return String
     */
    protected function orderColBill(Request $request)
    {
        $column = [
            'nama_biaya',
            'biaya_tagihan',
            'dibayar_tagihan',
            'balance_tagihan',
            'status_biaya',
            'due_date',
        ];

        return $column[$request->order[0]['column'] - 2];
    }

    /**
     * Menampilkan list transaksi
     *
     * @param  \App\Models\StudentGrade $studentGrade
     * @return \Illuminate\Http\JsonResponse
     */
    public function listTransaction(StudentGrade $studentGrade)
    {
        $transactions = StudentTransaction::query()
            ->where('student_grade_id', $studentGrade->id)
            ->where('status', 'valid')
            ->with('studentInvoices')
            ->latest()
            ->get();

        $no = 0;
        $data = array();
        foreach ($transactions as $key => $transaction) {
            $transactionUrl = route('studentInvoice.detailTransaction', $transaction->id);

            $no++;
            $row = array();
            $row[] = $no;
            $row[] =  StudentInvoiceService::getcodeDate($transaction);
            $row[] = StudentInvoiceService::getCost($transaction->amount);
            $row[] = count($transaction->studentInvoices);
            $row[] = $transaction->desc;
            $row[] = StudentInvoiceService::getActionTransaction($transactionUrl, $transaction->id);
            $data[] = $row;
        }

        return response()->json([
            "data" => $data
        ]);
    }

    /**
     * Menampilkan list transaksi yang dibatalkan
     *
     * @param  \App\Models\StudentGrade $studentGrade
     * @return \Illuminate\Http\JsonResponse
     */
    public function listCancel(StudentGrade $studentGrade)
    {
        $transactions = StudentTransaction::query()
            ->where('student_grade_id', $studentGrade->id)
            ->where('status', 'invalid')
            ->with('studentInvoices')
            ->latest()->get();

        $no = 0;
        $data = array();
        foreach ($transactions as $key => $transaction) {
            $transactionUrl = route('studentInvoice.detailTransaction', $transaction->id);

            $no++;
            $row = array();
            $row[] = $no;
            $row[] =  StudentInvoiceService::getcodeDate($transaction);
            $row[] = StudentInvoiceService::getCost($transaction->amount);
            $row[] = count($transaction->studentInvoices);
            $row[] = $transaction->desc;
            $row[] = StudentInvoiceService::getActionCancel($transactionUrl, $transaction->cancel_note);
            $data[] = $row;
        }

        return response()->json([
            "data" => $data
        ]);
    }

    /**
     * Menampilkan halaman detail tagihan.
     *
     * @param  \App\Models\StudentInvoice $invoice
     * @return \Illuminate\Http\Response
     */
    public function detailBill(StudentInvoice $invoice)
    {
        $studentGrade = StudentGrade::find($invoice->student_grade_id);
        $transactions = $invoice->load('studentTransactions');
        $amount = [];
        $cost_remain = 0;
        foreach ($transactions->studentInvoiceTransations as $key => $transaction) {
            if($transaction->studentTransaction->status == 'valid') {
                $amount[] = $transaction->pay;
            } else {
                $amount[] = 0;
            }
            $total = array_sum($amount);
            $cost_remain = $invoice->amount - $total;
        }

        return view('student-invoice.detail-bill', compact('invoice', 'studentGrade', 'transactions', 'cost_remain', 'amount'));
    }

    /**
     * Menampilkan halaman detail tagihan.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function getDataInvoice(Request $request)
    {
        try {
            Session::forget('idInvoice');
            $check = [];

            foreach ($request->id as $key => $inv) {
                $invoices_check = StudentInvoice::find($inv);
                $check[] = $invoices_check->due_date > Carbon::now();
            }
            foreach ($request->id as $key => $invoice) {
                $invoices = StudentInvoice::find($invoice);

                if ($invoices->due_date > Carbon::now() && count(array_unique($check)) === 1) {
                    $data[] = $invoice;
                }

                else if ($invoices->due_date < Carbon::now() && count(array_unique($check)) === 1) {
                    $data[] = $invoice;
                }

                else if ($invoices->due_date < Carbon::now()  && count(array_unique($check)) === 2) {
                    return response()->json([
                        'message' => 'Tunggakan tidak bisa dibayarkan satu transaksi dengan tagihan lain (tunggakan = tagihan melewati jatuh tempo).'
                    ], 500);
                    break;
                }
            }

            Session::put('idInvoice', $data);

            return response()->json(['message' => '']);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => 'Gagal membuat transaksi'], 500);
        }
    }

    /**
     * Menampilkan halaman buat transaksi.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\StudentGrade $studentGrade
     * @return \Illuminate\Http\Response
     */
    public function createTransaction(Request $request, StudentGrade $studentGrade)
    {
        $this->deleteInvoices($request);

        $invoices = collect();

        foreach (Arr::wrap(session('idInvoice')) as $key => $invoice) {
            $invoices->push(StudentInvoice::find($invoice));
        }

        $amount = 0;
        $installment = [];
        $remain = 0;
        foreach ($invoices as $key => $invoice) {
            if ($invoice->status == 'unpaid' || ($invoice->status == 'unpaid' && $invoice->payment_method == 'installment')) {
                foreach ($invoice->studentTransactions->where('status', 'valid') as $index => $value) {
                    if ($invoice->status == 'unpaid' && $invoice->payment_method == 'installment') {
                        $remain = $remain + $value->pivot->pay;
                    } else {
                        $remain = 0;
                    }
                }
                $installment[] = $invoice->amount - $remain;
                $remain = 0;
            }
        }

        $total = array_sum($installment);

        return view('student-invoice.create-transaction', compact('studentGrade', 'invoices', 'total', 'installment'));
    }

    /**
     * Membuat transaksi.
     *
     * @param  \App\Http\Request\StudentInvoiceRequest $request
     * @return \Illuminate\Http\Response
     */
    public function storeTransaction(StudentInvoiceRequest $request)
    {
        try {
            $invoice_count = count($request->invoice_id);
            if (intval(str_replace(".", "", $request->amount)) < $request->total_amount && $invoice_count > 1) {
                return response()->json([
                    'message' => 'Nominal yang diinputkan kurang dari total biaya tagihan. <br> Angsuran hanya diperuntukkan satu tagihan saja.'
                ], 500);
            }

            else if ($request->total_amount > 0 && intval(str_replace(".", "", $request->amount === 0))) {
                return response()->json([
                    'message' => 'Nominal yang diinputkan tidak boleh bernilai 0.'
                ], 500);
            }

            else if (intval(str_replace(".", "", $request->amount)) < $request->total_amount && $invoice_count === 1) {
                $student_transaction = StudentTransaction::create([
                    'student_transaction_code' => $this->generateTransactionId(),
                    'student_grade_id' => $request->student_grade_id,
                    'paid_at' => Carbon::now(),
                    'amount' => intval(str_replace(".", "", $request->amount)),
                    'desc' => $request->desc,
                    'note' => $request->note
                ]);

                foreach ($request->invoice_id as $key => $invoice_id) {
                    StudentInvoice::find($invoice_id)->update([
                        'payment_method' => 'installment'
                    ]);

                    $student_transaction->studentInvoices()->attach($invoice_id, [
                        'amount' =>$request->amounts[$key],
                        'pay' =>intval(str_replace(".", "", $request->amount)),
                    ]);
                }
            }

            else {
                $student_transaction = StudentTransaction::create([
                    'student_transaction_code' => $this->generateTransactionId(),
                    'student_grade_id' => $request->student_grade_id,
                    'paid_at' => Carbon::now(),
                    'amount' => $request->total_amount,
                    'desc' => $request->desc,
                    'note' => $request->note
                ]);

                foreach ($request->invoice_id as $key => $invoice_id) {
                    $student_invoice = StudentInvoice::find($invoice_id);
                    if ($student_invoice->payment_method === 'installment') {
                        $student_invoice->update([
                            'status' => 'paid'
                        ]);
                    }

                    else {
                        $student_invoice->update([
                            'status' => 'paid',
                            'payment_method' => 'cash'
                        ]);
                    }

                    $student_transaction->studentInvoices()->attach($invoice_id, [
                        'amount' => $request->amounts[$key],
                        'pay' => $request->amounts[$key],
                    ]);
                }
            }

            return response()->json([
                'message' => 'Data berhasil disimpan ke dalam basis data.',
                'redirect' => route('studentInvoice.detailTransaction', ['transaction' => $student_transaction->id, 'download' => 'yes'])
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => 'Terjadi kesalahan. Data gagal disimpan ke dalam basis data'], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\StudentTransaction $transaction
     * @return \Illuminate\Http\Response
     */
    public function editTransaction(StudentTransaction $transaction)
    {
        session()->forget('idInvoice');

        $invoices = $transaction->studentInvoices;
        $studentGrade = $transaction->studentGrade;

        $amount = [];
        $total = [];
        foreach ($invoices as $key => $item) {
            $amount[] = $transaction->studentInvoiceTransations[$key]->amount;
            $total[] = $transaction->studentInvoiceTransations[$key]->pay;
        }

        $total_amount = array_sum($amount);
        $total_pay = array_sum($total);
        $total_balance =  $total_amount - $total_pay;

        return view('student-invoice.detail-history',
            compact('studentGrade', 'transaction', 'invoices', 'total', 'total_amount', 'total_balance','total_pay', 'amount')
        );
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\StudentTransaction $transaction
     * @return \Illuminate\Http\Response
     */
    public function updateTransaction(Request $request, StudentTransaction $transaction)
    {
        try {
            $transaction->update([
                'note' => $request->note
            ]);

            if ($transaction->status == 'invalid') {
                $transaction->update([
                    'cancel_note' => $request->cancel_note
                ]);
            }

            return response()->json(['message' => 'Data berhasil diupdate.'], 200);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => 'Data gagal diupdate.'], 500);
        }
    }

    /**
     * Cancel paid transaction.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\StudentTransaction $transaction
     * @return \Illuminate\Http\Response
     */
    public function cancelTransaction(Request $request, StudentTransaction $transaction)
    {
        $request->validate(
            ['cancel_note' => 'required|string'],
            [],
            ['cancel_note' => 'alasan dibatalkan']
        );

        try {
            $transaction->update([
                'status' => 'invalid',
                'cancel_note' => $request->cancel_note
            ]);

            foreach ($transaction->studentInvoices as $key => $invoice) {
                $amount = [];
                $remain = 0;
                foreach ($invoice->studentInvoiceTransations as $key => $invoiceTransaction) {
                    if($invoiceTransaction->studentTransaction->status == 'valid') {
                        $amount[] = $invoiceTransaction->pay;
                    } else {
                        $amount[] = 0;
                    }

                    $total = array_sum($amount);
                    $remain = $invoice->amount - $total;
                    if ($invoice->status == 'paid'
                        && $invoice->payment_method == 'installment'
                        && $remain < $invoice->amount) {
                        $invoice->update([
                            'status' => 'unpaid',
                        ]);
                        $remain = 0;
                    }

                    if ($invoice->status == 'paid'
                        && $invoice->payment_method == 'cash'
                        && $remain == $invoice->amount
                        || $invoice->status == 'unpaid'
                        && $invoice->payment_method == 'installment'
                        && $remain == $invoice->amount) {
                        $invoice->update([
                            'status' => 'unpaid',
                            'payment_method' => null,
                        ]);
                        $remain = 0;
                    }
                }
            }

            return response()->json(['message' => 'Pembayaran berhasil dibatalkan.'], 200);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return response()->json(['message' => 'Pembayaran gagal dibatalkan.'], 500);
        }
    }

    /**
     * Print transaction.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\StudentTransaction $transaction
     * @return \Illuminate\Http\Response
     */
    public function printTransaction(StudentTransaction $transaction)
    {
        $studentGrade = $transaction->studentGrade;
        $invoices = $transaction->studentInvoices;

        $amount = [];
        foreach ($invoices as $key => $item) {
            $amount[] = $transaction->studentInvoiceTransations[$key]->pay;
        }

        $total_amount = array_sum($amount);

        return view('print.transaction', [
            'studentGrade' =>  $studentGrade,
            'invoices' => $invoices,
            'transaction' => $transaction,
            'amount' => $amount,
            'total_amount' => $total_amount,
            'setting_school' => SettingSchool::first(),
        ]);
    }

    /**
     * View download transaction.
     *
     * @param  \App\Models\StudentTransaction $transaction
     * @return \Illuminate\Http\Response
     */
    public function viewDownloadTransaction(StudentTransaction $transaction)
    {
        $studentGrade = $transaction->studentGrade;
        $invoices = $transaction->studentInvoices;
        $amount = [];

        foreach ($invoices as $key => $item) {
            if ($item->payment_method === 'installment') {
                foreach ($item->studentTransactions as $index => $value) {
                    $this_time = strtotime($transaction->paid_at);
                    $another_time = strtotime($value->paid_at);
                    if ($this_time > $another_time) {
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

        $total_amount = array_sum($total);
        $total_balance =  $total_amount - $transaction->amount;

        return view('download.transaction-download', [
            'studentGrade' =>  $studentGrade,
            'invoices' => $invoices,
            'transaction' => $transaction,
            'total' => $total,
            'total_amount' => $total_amount,
            'total_balance' => $total_balance,
            'setting_school' => SettingSchool::first(),
        ]);
    }

    /**
     * Download transaction.
     *
     * @param  \App\Models\StudentTransaction $transaction
     * @return \Illuminate\Http\Response
     */
    public function downloadTransaction(StudentTransaction $transaction)
    {
        $studentGrade = $transaction->studentGrade;
        $invoices = $transaction->studentInvoices;
        $amount = [];

        foreach ($invoices as $key => $item) {
            $amount[] = $transaction->studentInvoiceTransations[$key]->pay;
        }

        $total_amount = array_sum($amount);
        $total_balance =  $total_amount - $transaction->amount;

        $pdf = PDF::loadview('download.transaction-download', [
            'studentGrade' =>  $studentGrade,
            'invoices' => $invoices,
            'transaction' => $transaction,
            'amount' => $amount,
            'total_amount' => $total_amount,
            'setting_school' => SettingSchool::first(),
        ]);

        return $pdf->download("Kuitansi - {$studentGrade->fullname}.pdf");
    }

    /**
     * Delete invoice.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    protected function deleteInvoices(Request $request)
    {
        if (!$request->has('invoice_id')) {
            return false;
        }

        $invoices = session()->pull('idInvoice', []);

        if (($key = array_search($request->invoice_id, $invoices)) !== false) {
            unset($invoices[$key]);
        }

        session()->put('idInvoice', $invoices);
    }
}
