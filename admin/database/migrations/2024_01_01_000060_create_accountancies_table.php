<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccountanciesTable extends Migration
{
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

    public function down()
    {
        Schema::dropIfExists('accountancies');
    }
}