<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->nullable()->unique();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->boolean('is_blocked')->default(0)->nullable();
            $table->timestamp('blocked_at')->nullable();
            $table->enum('role', ['Superadmin', 'Admin', 'Bendahara', 'Kasir E-Wallet'])->default('Admin')->nullable();
            $table->string('password')->nullable();
            $table->boolean('weak_password')->default(0)->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
}