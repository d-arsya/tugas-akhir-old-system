<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateAcademicYearsTable5 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('academic_years', function(Blueprint $table) {
            $table->date('cost_date_start')->nullable();
            $table->date('cost_date_end')->nullable();
            $table->boolean('is_current')->nullable()->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('academic_years', function(Blueprint $table) {
            $table->dropColumn('cost_date_start');
            $table->dropColumn('cost_date_end');
            $table->dropColumn('is_current');
        });
    }
}
