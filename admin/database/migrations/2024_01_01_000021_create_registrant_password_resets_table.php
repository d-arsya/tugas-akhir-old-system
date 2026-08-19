<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRegistrantPasswordResetsTable extends Migration
{
    public function up()
    {
        Schema::create('registrant_password_resets', function (Blueprint $table) {
            $table->string('email')->index('tbr_registrant_password_resets_email_index');
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('registrant_password_resets');
    }
}