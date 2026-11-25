<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentTransaction extends Model
{
    use HasFactory;

    /** The attributes that aren't mass assignable. */
    protected $guarded = [];

    /** Relasi one to many dengan table pivot tbr_student_invoice_transaction */
    public function studentInvoiceTransations()
    {
        return $this->hasMany(StudentInvoiceTransaction::class, 'student_transaction_id');
    }

    /** Relasi many to many dengan student transaction */
    public function studentInvoices()
    {
        return $this->belongsToMany(StudentInvoice::class, 'student_invoice_transactions', 'student_transaction_id', 'student_invoice_id')->withPivot(['amount', 'pay']);
    }

    /** one to many relation with student grade */
    public function studentGrade()
    {
        return $this->belongsTo(StudentGrade::class, 'student_grade_id');
    }

    /** one to many relation with student grade with softdeleted data */
    public function studentGradeWithTrashed()
    {
        return $this->belongsTo(StudentGrade::class, 'student_grade_id')->withTrashed();
    }
}
