<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateStudentInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('student_invoices', function($table) {
            $table->bigInteger('accountancy_id')->nullable();
            $table->string('due_date_academic_year')->nullable();
            $table->string('due_date_grade')->nullable();
            $table->string('due_date_sub_grade')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('student_invoices', function($table) {
            $table->dropColumn('accountancy_id')->nullable();
            $table->string('due_date_academic_year')->nullable();
            $table->string('due_date_grade')->nullable();
            $table->string('due_date_sub_grade')->nullable();
        });
    }
}
