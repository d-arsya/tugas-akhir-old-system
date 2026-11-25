<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class StudentInvoiceTransaction extends Pivot
{
    use HasFactory;

    protected $table = 'student_invoice_transactions';

    /** Relasi */
    public function studentInvoice() {
        return $this->belongsTo(StudentInvoice::class, 'student_invoice_id');
    }

    /** Relasi */
    public function studentTransaction() {
        return $this->belongsTo(StudentTransaction::class, 'student_transaction_id');
    }
}
