<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNullableToSettlementIdColumnOnBursaryPaymentTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bursary_payment_transactions', function (Blueprint $table) {
            $table->dropColumn('settlement_id');
        });

        Schema::table('bursary_payment_transactions', function (Blueprint $table) {
            $table->string('settlement_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('settlement_id_column_on_bursary_payment_transactions', function (Blueprint $table) {
            //
        });
    }
}
