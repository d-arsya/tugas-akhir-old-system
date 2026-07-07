<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('student_invoices', function (Blueprint $table) {
            $table->id();
            $table->integer('student_id')->nullable();
            $table->string('name')->nullable();
            $table->integer('amount')->nullable();
            $table->enum('status', ['paid', 'unpaid'])->nullable();
            $table->enum('payment_method', ['cash','installment'])->nullable();
            $table->date('due_date')->nullable();
            $table->date('reminder')->nullable();
            $table->string('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('student_invoices');
    }
}
