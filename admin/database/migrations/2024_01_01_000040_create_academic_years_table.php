<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAcademicYearsTable extends Migration
{
    public function up()
    {
        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->string('year')->nullable();
            $table->date('active_kbm')->nullable();
            $table->text('note')->nullable();
            $table->string('serial_number')->nullable();
            $table->enum('type', ['reguler','indent'])->nullable();
            $table->boolean('status')->nullable();
            $table->date('cost_date_start')->nullable();
            $table->date('cost_date_end')->nullable();
            $table->boolean('is_current')->default(0)->nullable();
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('academic_years');
    }
}