<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdateTypeToEwalletTransactionalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ewallet_transactions', function (Blueprint $table) {
            DB::statement("ALTER TABLE `tbr_ewallet_transactions` CHANGE `type` `type` ENUM('income','expense','purchase') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL;");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ewallet_transactions', function (Blueprint $table) {
            DB::statement("ALTER TABLE `tbr_ewallet_transactions` CHANGE `type` `type` ENUM('income','expense') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL;");
        });
    }
}
