<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentCostCapabilitiesTable extends Migration
{
    public function up()
    {
        Schema::create('student_cost_capabilities', function (Blueprint $table) {
            $table->id();
            $table->integer('student_cap_id')->nullable();
            $table->integer('accountancy_id')->nullable();
            $table->integer('amount')->nullable();
            $table->timestamps();

            $table->index('student_cap_id', 'idx_student_cost_capabilities_student_cap_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('student_cost_capabilities');
    }
}