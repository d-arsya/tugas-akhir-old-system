<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateStudentCostTermsTable5 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('student_cost_terms', function (Blueprint $table) {
            $table->string('grade')->nullable();
            $table->boolean('applied')->nullable();
            $table->dropColumn('date_start');
            $table->dropColumn('date_end');
            $table->dropColumn('year_of');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('student_cost_terms', function (Blueprint $table) {
            $table->dropColumn('grade')->nullable();
            $table->dropColumn('applied')->nullable();
        });
    }
}
