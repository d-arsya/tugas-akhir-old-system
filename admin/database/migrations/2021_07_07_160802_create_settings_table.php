<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->integer('backup_frequency')->default(1);

            $table->string('mail_from_address')->nullable();
            $table->string('from_name')->nullable();
            $table->string('smtp_host')->nullable();
            $table->enum('smtp_port', ['465', '587'])->nullable();
            $table->enum('type_of_encryption', ['ssl', 'tls'])->nullable();
            $table->string('smtp_username')->nullable();
            $table->string('smtp_password')->nullable();

            $table->boolean('enabled_2fa')->default(1);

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
        Schema::dropIfExists('settings');
    }
}
