<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentTransaction extends Model
{
    use HasFactory;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * Relasi many to many dengan student transaction
     *
     * @return mixed
     */
    public function studentInvoices()
    {
        return $this->belongsToMany(StudentInvoice::class, 'student_invoice_transactions', 'student_transaction_id', 'student_invoice_id');
    }

    public function studentInvoiceTransations()
    {
        return $this->hasMany(StudentInvoiceTransaction::class, 'student_transaction_id');
    }
}
