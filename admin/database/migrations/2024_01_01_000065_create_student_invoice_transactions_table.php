<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentInvoiceTransactionsTable extends Migration
{
    public function up()
    {
        Schema::create('student_invoice_transactions', function (Blueprint $table) {
            $table->id();
            $table->integer('student_transaction_id')->nullable();
            $table->integer('student_invoice_id')->nullable();
            $table->integer('pay')->nullable();
            $table->integer('amount')->nullable();
            $table->timestamps();

            $table->index('student_invoice_id', 'idx_student_invoice_transactions_invoice_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('student_invoice_transactions');
    }
}