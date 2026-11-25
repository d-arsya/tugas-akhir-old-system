<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTwoFactorStudentsTable extends Migration
{
    public function up()
    {
        Schema::create('two_factor_students', function (Blueprint $table) {
            $table->id();
            $table->string('student_id')->nullable();
            $table->string('two_factor_ip')->nullable();
            $table->string('two_factor_code')->nullable();
            $table->dateTime('two_factor_expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('two_factor_students');
    }
}