<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEwalletsTable extends Migration
{
    public function up()
    {
        Schema::create('ewallets', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('unique_id')->nullable();
            $table->string('ewalletable_type')->nullable();
            $table->string('ewalletable_id')->nullable();
            $table->string('student_name')->nullable();
            $table->string('student_grade_level')->nullable();
            $table->string('student_grade_number')->nullable();
            $table->string('student_father_fullname')->nullable();
            $table->integer('pin')->nullable();
            $table->boolean('is_active')->nullable();
            $table->string('reset_pin_token')->nullable();
            $table->timestamp('reset_pin_expired')->nullable();
            $table->string('ewalletable_name')->nullable();
            $table->bigInteger('total_balance')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ewallets');
    }
}