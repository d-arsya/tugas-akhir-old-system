<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableTransaction extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('student_transactions', function($table) {
            $table->enum('status', ['valid', 'invalid'])->default('valid');
            $table->text('cancel_note')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('student_transactions', function($table) {
            $table->enum('status', ['valid', 'invalid'])->default('valid');
            $table->text('cancel_note')->nullable();
        });
    }
}
