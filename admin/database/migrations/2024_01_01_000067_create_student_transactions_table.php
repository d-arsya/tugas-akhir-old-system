<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentTransactionsTable extends Migration
{
    public function up()
    {
        Schema::create('student_transactions', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('student_transaction_code')->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->integer('amount')->nullable();
            $table->string('desc')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
            $table->enum('status', ['valid', 'invalid'])->default('valid');
            $table->text('cancel_note')->nullable();
            $table->bigInteger('student_grade_id')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('student_transactions');
    }
}