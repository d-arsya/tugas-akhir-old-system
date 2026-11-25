<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentsTable extends Migration
{
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('email')->nullable();
            $table->bigInteger('academic_year_id')->nullable();
            $table->boolean('is_blocked')->default(0)->nullable();
            $table->timestamp('blocked_at')->nullable();
            $table->boolean('enabled_2fa')->default(1);
            $table->string('nis')->nullable();
            $table->string('password')->nullable();
            $table->string('email_verified_at')->nullable();
            $table->enum('source', ['pendaftaran', 'santri lama', 'mutasi'])->nullable();
            $table->enum('student_status', ['active', 'inactive'])->nullable();
            $table->string('remember_token', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('students');
    }
}