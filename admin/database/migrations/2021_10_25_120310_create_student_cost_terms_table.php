<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentCostTermsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('student_cost_terms', function (Blueprint $table) {
            $table->id();
            $table->integer('accountancy_id')->nullable();
            $table->integer('academic_year_id')->nullable();
            $table->enum('type', ['maximum', 'option'])->nullable();
            $table->enum('period', ['once', 'monthly', 'yearly'])->nullable();
            $table->date('date_start')->nullable();
            $table->date('date_end')->nullable();
            $table->integer('year_of')->nullable();
            $table->integer('month_of')->nullable();
            $table->integer('day_of')->nullable();
            $table->integer('time_span')->nullable();
            $table->integer('reminder')->nullable();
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
        Schema::dropIfExists('student_cost_terms');
    }
}
