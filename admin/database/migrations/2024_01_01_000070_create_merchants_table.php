<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMerchantsTable extends Migration
{
    public function up()
    {
        Schema::create('merchants', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('photo')->nullable();
            $table->string('unique_number')->unique();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('merchant_name')->nullable();
            $table->string('gender')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->boolean('is_blocked')->default(0)->nullable();
            $table->timestamp('blocked_at')->nullable();
            $table->string('password');
            $table->boolean('enabled_2fa')->default(1);
            $table->string('remember_token', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('merchants');
    }
}