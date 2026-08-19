<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentCostsTable extends Migration
{
    public function up()
    {
        Schema::create('student_costs', function (Blueprint $table) {
            $table->id();
            $table->integer('stuco_term_id')->nullable();
            $table->integer('amount')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('student_costs');
    }
}