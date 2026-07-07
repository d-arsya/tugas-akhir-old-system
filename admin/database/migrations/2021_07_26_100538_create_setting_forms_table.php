<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettingFormsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('setting_forms', function (Blueprint $table) {
            $table->id();
            $table->enum('type', [
                'paragraph',
                'basic input',
                'input number',
                'radio button',
                'checkbox',
                'datepicker',
                'combo box',
                'address group',
                'location group',
                'upload',
                'texteditor',
                'accordion label'
            ])->nullable();
            $table->text('helper')->nullable();
            $table->string('group')->nullable();
            $table->string('sub_group')->nullable();
            $table->string('default')->nullable();
            $table->string('custom_name')->nullable();
            $table->boolean('status')->default(0)->nullable();
            $table->boolean('visibility')->default(0)->nullable();
            $table->boolean('registrant_required')->default(0)->nullable();
            $table->boolean('admin_required')->default(0)->nullable();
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
        Schema::dropIfExists('setting_forms');
    }
}
