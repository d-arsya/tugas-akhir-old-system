<?php

namespace App\Http\Traits;

use App\Models\Student;
use Illuminate\Support\Str;
use App\Models\AcademicYear;
use App\Models\StudentTransaction;
use Illuminate\Support\Facades\Log;

trait UUIDTraits
{
    /**
     * Generate nomor induk santri
     *
     * @return string
     */
    public function generateMasterId($academic_year_id)
    {
        $academic_year = AcademicYear::where('id', $academic_year_id)->first()->year;
        $academic_year_name = (explode("/", $academic_year));
        $year = substr($academic_year_name[0], -2);
        $two_digit_year = substr($year, 0, 2);
        $CURRENT_YEAR = $year;
        $PAD_LENGTH = 5;
        $default = '00000';

        $student = Student::where('nis', 'like', "{$two_digit_year}%")
        ->orderBy('nis', 'desc')
        ->first();
        $increment = optional($student)->nis ? substr($student->nis, 2) : $default;
        $increment = ltrim($increment, '0') != "" ? ltrim($increment, '0') : '0';

        return $CURRENT_YEAR . str_pad($increment + 1, $PAD_LENGTH, "0", STR_PAD_LEFT);
    }

    /**
     * Generate code transaksi
     *
     * @return string
     */
    public function generateTransactionId()
    {
        $year = now()->format('Y');
        $month = now()->format('m');
        $day = now()->format('d');
        $increment = 1;
        $pad_length = 3;
        $transaction_code = $year . $month . $day . str_pad($increment, $pad_length, "0", STR_PAD_LEFT);
        $student = StudentTransaction::where('student_transaction_code', $transaction_code)->first();

        while ($student) {
            $increment += 1;
            $transaction_code = $year . $month . $day . str_pad($increment, $pad_length, "0", STR_PAD_LEFT);
            $student = StudentTransaction::where('student_transaction_code', $transaction_code)->first();
        }

        return $transaction_code;
    }
}
