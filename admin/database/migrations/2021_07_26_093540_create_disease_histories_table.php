<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDiseaseHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('disease_histories', function (Blueprint $table) {
            $table->id();
            $table->integer('society_id')->nullable();
            $table->enum('society', ['registrant', 'student', 'alumni'])->default('registrant')->nullable();
            $table->string('disease_name')->nullable();
            $table->enum('disease_status',['sembuh', 'masa perawatan', 'belum sembuh'])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('disease_histories');
    }
}
