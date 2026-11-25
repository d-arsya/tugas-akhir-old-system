<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentInvoice extends Model
{
    use HasFactory;

    /** The attributes that aren't mass assignable. */
    protected $guarded = [];

    /** one to one relation with student */
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    /** one to one relation with studentgrade */
    public function studentGrade()
    {
        return $this->belongsTo(StudentGrade::class, 'student_grade_id');
    }

    /** one to one relation with student */
    public function studentWithTrashed()
    {
        return $this->hasOne(Student::class, 'id', 'student_id')->withTrashed();
    }

    /** Relasi one to many dengan table pivot tbr_student_invoice_transaction */
    public function studentInvoiceTransations()
    {
        return $this->hasMany(StudentInvoiceTransaction::class, 'student_invoice_id');
    }

    /** Relasi many to many dengan student transaction */
    public function studentTransactions()
    {
        return $this->belongsToMany(StudentTransaction::class, 'student_invoice_transactions', 'student_invoice_id', 'student_transaction_id')->withPivot(['amount', 'pay']);
    }

    /** Scope untuk memfilter invoice santri yang valid */
    public function scopeValid($query)
    {
        return $query->where('validity_status', 1);
    }
}
