<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEwalletTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ewallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('ewallet_id')->nullable();
            $table->string('code')->nullable();
            $table->string('name')->nullable();
            $table->enum('type', ['income', 'expense'])->nullable();
            $table->bigInteger('amount')->nullable();
            $table->string('status')->nullable();
            $table->string('payment_method')->nullable();
            $table->timestamp('payment_date')->nullable();
            $table->string('payment_attachment')->nullable();
            $table->bigInteger('payment_amount')->nullable();
            $table->string('payment_account')->nullable();
            $table->string('payment_on_behalf_of')->nullable();
            $table->text('payment_note')->nullable();
            $table->text('invalid_note')->nullable();
            $table->smallInteger('transfer_news_number')->nullable();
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
        Schema::dropIfExists('ewallet_transactions');
    }
}
