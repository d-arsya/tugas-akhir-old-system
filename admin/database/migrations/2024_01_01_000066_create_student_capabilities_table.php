<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentCapabilitiesTable extends Migration
{
    public function up()
    {
        Schema::create('student_capabilities', function (Blueprint $table) {
            $table->id();
            $table->integer('student_id')->nullable();
            $table->dateTime('approve_date')->nullable();
            $table->enum('status', ['approve', 'disapprove', 'changed'])->nullable();
            $table->string('note')->nullable();
            $table->timestamps();
            $table->bigInteger('student_grade_id')->nullable();

            $table->index('student_grade_id', 'idx_student_capabilities_student_grade_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('student_capabilities');
    }
}