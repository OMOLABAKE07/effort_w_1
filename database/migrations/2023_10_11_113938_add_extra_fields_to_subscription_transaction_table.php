<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExtraFieldsToSubscriptionTransactionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('subscription_transactions', function (Blueprint $table) {
            $table->enum('payment_method', ['card', 'cash'])->default('card');
            $table->double('bank_paid_amount')->nullable();
            $table->string('bank_ref_no')->nullable();
            $table->timestamp('bank_pay_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('subscription_transaction', function (Blueprint $table) {
            $table->dropColumn('payment_method');
            $table->dropColumn('bank_paid_amount');
            $table->dropColumn('bank_ref_no');
            $table->dropColumn('bank_pay_date');
        });
    }
}
