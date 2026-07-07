<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentInvoice extends Model
{
    use HasFactory;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * one to one relation with student
     *
     * @return void
     */
    public function student()
    {
        return $this->hasOne(Student::class, 'id', 'student_id');
    }

    /**
     * Relasi many to many dengan student transaction
     *
     * @return mixed
     */
    public function studentTransactions()
    {
        return $this->belongsToMany(StudentTransaction::class, 'student_invoice_transactions', 'student_invoice_id', 'student_transaction_id');
    }

    public function studentInvoiceTransations()
    {
        return $this->hasMany(StudentInvoiceTransaction::class, 'student_invoice_id');
    }
}
