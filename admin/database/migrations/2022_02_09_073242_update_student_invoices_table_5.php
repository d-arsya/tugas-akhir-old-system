<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateStudentInvoicesTable5 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('student_invoices', function (Blueprint $table) {
            $table->string('unique_id')->nullable(); // Terdiri dari [student_grade_id, academic_year_id, accountancy_id, invoice bulan ke, kesanggupan ke]
            $table->boolean('validity_status')->nullable();
            $table->bigInteger('student_grade_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('student_invoices', function (Blueprint $table) {
            $table->dropColumn('unique_id');
            $table->dropColumn('validity_status');
            $table->dropColumn('student_grade_id');
        });
    }
}
