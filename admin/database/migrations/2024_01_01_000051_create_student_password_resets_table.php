<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentPasswordResetsTable extends Migration
{
    public function up()
    {
        Schema::create('student_password_resets', function (Blueprint $table) {
            $table->string('email')->index('tbr_student_password_resets_email_index');
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('student_password_resets');
    }
}