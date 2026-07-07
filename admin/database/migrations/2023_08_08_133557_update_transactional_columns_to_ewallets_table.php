<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTransactionalColumnsToEwalletsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ewallets', function (Blueprint $table) {
            $table->string('student_name')->nullable()->after('ewalletable_id');
            $table->string('student_grade_level')->nullable()->after('student_name');
            $table->string('student_grade_number')->nullable()->after('student_grade_level');
            $table->string('student_father_fullname')->nullable()->after('student_grade_number');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ewallets', function (Blueprint $table) {
            $table->dropColumn('student_name');
            $table->dropColumn('student_grade_level');
            $table->dropColumn('student_grade_number');
            $table->dropColumn('student_father_fullname');
        });
    }
}
