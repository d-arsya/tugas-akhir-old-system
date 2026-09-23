<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentInvoicesTable extends Migration
{
    public function up()
    {
        Schema::create('student_invoices', function (Blueprint $table) {
            $table->id();
            $table->integer('student_id')->nullable();
            $table->string('name')->nullable();
            $table->integer('amount')->nullable();
            $table->enum('status', ['paid', 'unpaid'])->nullable();
            $table->enum('payment_method', ['cash', 'installment'])->nullable();
            $table->date('due_date')->nullable();
            $table->date('reminder')->nullable();
            $table->string('note')->nullable();
            $table->bigInteger('accountancy_id')->nullable();
            $table->string('due_date_academic_year')->nullable();
            $table->string('due_date_grade')->nullable();
            $table->string('due_date_sub_grade')->nullable();
            $table->string('unique_id')->nullable();
            $table->boolean('validity_status')->nullable();
            $table->bigInteger('student_grade_id')->nullable();
            $table->timestamps();

            $table->index('unique_id', 'idx_student_invoices_unique_id');
            $table->index('student_grade_id', 'idx_student_invoices_student_grade_id');
            $table->index('accountancy_id', 'idx_student_invoices_accountancy_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('student_invoices');
    }
}