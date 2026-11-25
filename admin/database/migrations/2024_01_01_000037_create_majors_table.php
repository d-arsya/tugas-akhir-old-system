<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMajorsTable extends Migration
{
    public function up()
    {
        Schema::create('majors', function (Blueprint $table) {
            $table->id();
            $table->integer('level_id')->nullable();
            $table->string('name')->nullable();
            $table->text('desc')->nullable();
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('majors');
    }
}