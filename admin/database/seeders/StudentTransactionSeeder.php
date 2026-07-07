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

        $invoices = StudentInvoice::all();
        static $increment = 1;

        foreach ($invoices as $index => $invoice) {
            $student = Student::find($invoice->student_id);
            $student_grade = $student->studentGrades()->firstWhere('grade_status', 'active');

            StudentTransaction::create([
                'student_transaction_code' => now()->format('Ymd'). '0' . $increment++,
                'student_grade_id' => $student_grade->id,
                'paid_at' => now()->subDay(rand(0, 5)),
                'amount' => $invoice->amount,
                'desc' => 'lorem ipsum',
                'note' => 'lorem ipsum',
                'status' => $this->faker->randomElement(['valid']),
                'cancel_note' => $this->faker->paragraph()
            ]);
        }
    }
}
