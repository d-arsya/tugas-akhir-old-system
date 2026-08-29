<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\StudentInvoice;
use App\Models\StudentTransaction;
use Illuminate\Database\Seeder;
use Illuminate\Foundation\Testing\WithFaker;

class StudentTransactionSeeder extends Seeder
{
    use WithFaker;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->setUpFaker();

        $paidInvoices = StudentInvoice::where('status', 'paid')->get();
        $increment = 1;

        foreach ($paidInvoices as $invoice) {
            $studentGradeId = $invoice->student_grade_id;
            if (!$studentGradeId) {
                $student = Student::find($invoice->student_id);
                $studentGradeId = $student ? $student->studentGrades()->firstWhere('grade_status', 'active')?->id : null;
            }

            if (!$studentGradeId) {
                continue;
            }

            $payDate = $invoice->created_at ? $invoice->created_at->addDays(5) : now();
            $codePrefix = $invoice->created_at ? $invoice->created_at->format('ym') : '2608';

            StudentTransaction::create([
                'id'                       => $invoice->id,
                'student_transaction_code' => (int)($codePrefix . sprintf('%04d', $increment++)),
                'student_grade_id'         => $studentGradeId,
                'paid_at'                  => $payDate,
                'amount'                   => $invoice->amount,
                'desc'                     => 'Pembayaran ' . $invoice->name,
                'note'                     => 'Pembayaran kasir bendahara pesantren',
                'status'                   => 'valid',
                'cancel_note'              => null,
                'created_at'               => $payDate,
                'updated_at'               => now(),
            ]);
        }
    }
}
