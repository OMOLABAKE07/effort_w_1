<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAgentLevelComissionToSubsccriptionTransactionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('subscription_transactions', function (Blueprint $table) {
            //
            $table->double('level1_commission')->default(0);
            $table->double('level2_commission')->default(0);
            $table->double('level3_commission')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('subscription_transactions', function (Blueprint $table) {
            //
            $table->dropColumn('level1_commission');
            $table->dropColumn('level2_commission');
            $table->dropColumn('level3_commission');
        });
    }
}
