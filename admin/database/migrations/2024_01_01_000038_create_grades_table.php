<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGradesTable extends Migration
{
    public function up()
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->integer('level_id')->nullable();
            $table->integer('label')->nullable();
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('grades');
    }
}