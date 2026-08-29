<?php

namespace Database\Seeders;

use App\Models\StudentInvoice;
use App\Models\StudentInvoiceTransaction;
use App\Models\StudentTransaction;
use Illuminate\Database\Seeder;

class StudentInvoiceTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $transactions = StudentTransaction::all();

        foreach ($transactions as $transaction) {
            $invoiceName = str_replace('Pembayaran ', '', $transaction->desc);
            $invoice = StudentInvoice::where('student_grade_id', $transaction->student_grade_id)
                ->where('name', $invoiceName)
                ->where('amount', $transaction->amount)
                ->first();

            if (!$invoice) {
                continue;
            }

            StudentInvoiceTransaction::create([
                'student_transaction_id' => $transaction->id,
                'student_invoice_id'     => $invoice->id,
                'pay'                    => $invoice->amount,
                'amount'                 => $invoice->amount,
                'created_at'             => $transaction->created_at ?? now(),
                'updated_at'             => now(),
            ]);
        }
    }
}
