<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccountanciesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('accountancies', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->boolean('is_parent')->nullable();
            $table->string('parent_id')->nullable();
            $table->enum('group', ['income', 'expense'])->nullable();
            $table->boolean('is_student_cost')->nullable();
            $table->string('note')->nullable();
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
        Schema::dropIfExists('accountancies');
    }
}
