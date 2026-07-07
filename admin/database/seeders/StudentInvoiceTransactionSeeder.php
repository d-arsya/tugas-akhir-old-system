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
        $invoices = StudentInvoice::all();

        foreach ($invoices as $key => $invoice) {
            StudentInvoiceTransaction::create([
                'student_transaction_id' => $invoice->id,
                'student_invoice_id' => $invoice->id,
            ]);
        }
    }
}
