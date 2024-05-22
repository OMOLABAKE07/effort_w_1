<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBursarySettlementToBursaryPaymentTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bursary_payment_transactions', function (Blueprint $table) {
            $table->string('settlement_id')->nullable();
            $table->enum('settlement_status', ['pending', 'approved', 'declined'])->default('pending');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bursary_payment_transactions', function (Blueprint $table) {
            $table->dropColumn('settlement_id');
            $table->dropColumn('settlement_status');
        });
    }
}
