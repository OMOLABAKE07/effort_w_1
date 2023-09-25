<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_id')->references('id')->on('tenants');
            $table->string('user_id');
            $table->string('trans_id')->nullable();
            $table->string('bulk_transaction_id')->nullable();
            $table->string('amount')->nullable();
            $table->string('trans_status')->nullable();
            $table->string('trans_date')->nullable();
            $table->string('trans_desc')->nullable();
            $table->string('trans_response')->nullable();
            $table->foreignId('payment_revenue_head_id')->references('id')->on('payment_revenue_heads');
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
        Schema::dropIfExists('payment_transactions');
    }
}
