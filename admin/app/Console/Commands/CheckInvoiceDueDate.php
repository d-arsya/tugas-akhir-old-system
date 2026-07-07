<?php

namespace App\Console\Commands;

use App\Models\StudentInvoice;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CheckInvoiceDueDate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoice:duedate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mengupdate data invoices tahun ajaran, kelas, subkelas saat menunggak';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $arrearInvoices = StudentInvoice::query()
            ->where('due_date', '<', now())
            ->where('status', 'unpaid')
            ->where('due_date_academic_year', null)
            ->with(['studentWithTrashed' => function ($query) {
                $query->with('studentGradesTrashed');
            }])
            ->get();

        foreach ($arrearInvoices as $index => $invoice) {
            $studentGrade = $invoice->studentWithTrashed->studentGradesTrashed->firstWhere('grade_status', 'active');

            if ($studentGrade == null) {
                $studentGrade = $invoice->studentWithTrashed->studentGradesTrashed->last();
            }

            $invoice->update([
                'due_date_academic_year' => $studentGrade->current_academic_year,
                'due_date_grade'         => $studentGrade->grade,
                'due_date_sub_grade'     => $studentGrade->sub_grade
            ]);
        }
    }
}
