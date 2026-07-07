<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Student;
use App\Models\Accountancy;
use Illuminate\Http\Request;
use App\Models\StudentInvoice;
use Illuminate\Support\Facades\Auth;
use App\Http\Services\StudentInvoiceService;

class HistoryPaymentController extends Controller
{
    /** Menampilkan halaman riwayat pembayaran */
    public function index()
    {
        $bills = Accountancy::whereNotNull('parent_id')->where('is_student_cost', 1)->get();
        $invoice = StudentInvoice::query()
            ->where('student_id', auth()->user()->id)
            ->where('validity_status', 1)
            ->where(function ($query) {
                $query
                    ->where('student_invoices.status', 'paid')
                    ->orwhere('student_invoices.payment_method', 'installment')
                    ->orWhereDate('reminder', '<', Carbon::now());
            })->with('studentTransactions')->get();

        $amount_transactions = [];
        $amount_invoices     = [];
        foreach ($invoice as $key => $item) {
            $amount_invoices[] = $item->amount;

            foreach ($item->studentTransactions->where('status', 'valid') as $key => $value) {
                $amount_transactions[$value->id] = $value->amount != null ? $value->amount : 0;
            }
        }

        $paid   = array_sum($amount_transactions);
        $unpaid = array_sum($amount_invoices);
        $total  = ($unpaid - $paid);
        return view('payment-history.index', compact('invoice', 'total'));
    }

    /** data riwayat pembayaran */
    public function listPaymentStudent(Student $student)
    {
        $bills = StudentInvoice::query()
            ->where('student_id', $student->id)
            ->where('validity_status', 1)
            ->where(function ($query) {
                $query
                ->where('student_invoices.status', 'paid')
                ->orwhere('student_invoices.payment_method', 'installment')
                ->orWhereDate('reminder', '<', Carbon::now());
            })->orderBy('due_date', 'ASC')->get();

        $no = 0;
        $data = array();
        foreach ($bills->load('studentTransactions') as $key => $bill) {
            $billUrl = route('detailPayment', $bill->id);
            $amount = [];

            foreach ($bill->studentTransactions->where('status', 'valid') as $key => $item) {
                $amount[] = $item->amount;
            }

            if($bill->status === 'paid') {
                $paid = $bill->amount;
            } else {
                $paid = array_sum($amount);
            }

            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $bill->name;
            $row[] = StudentInvoiceService::getDateDatatable($bill);
            $row[] = StudentInvoiceService::getCost($bill->amount);
            $row[] = StudentInvoiceService::getCost($paid);
            $row[] = StudentInvoiceService::getStatus($bill->status, $bill->payment_method);
            $row[] = StudentInvoiceService::getActionBill($billUrl);;
            $data[] = $row;
        }

        $output = array("data" => $data);
        return response()->json($output);
    }

    /** Menampilkan detail riwayat pembayaran */
    public function detailPayment(StudentInvoice $studentInvoice)
    {
        $invoice      = $studentInvoice;
        $transactions = $studentInvoice->load('studentTransactions');
        $amount       = [];
        foreach ($transactions->studentTransactions->where('status', 'valid') as $key => $item) {
            if(count($item->studentInvoices) > 1 && $item->studentInvoices[$key]->status === 'paid' && $item->studentInvoices[$key]->payment_method === 'cash') {
                $amount[] = ($item->amount - $item->studentInvoices[$key]->amount);
            } else {
                $amount[] = $item->amount;
            }
        }

        $total       = array_sum($amount);
        $cost_remain = ($studentInvoice->amount - $total);
        return view('payment-history.detail-payment', compact('invoice', 'transactions', 'cost_remain'));
    }
}
