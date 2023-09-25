<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlacementPaymentTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('placement_payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('trans_id')->nullable();
            $table->string('bulk_transaction_id')->nullable();
            $table->uuid('user_id');
            $table->string('amount')->nullable();
            $table->string('trans_status')->nullable();
            $table->string('trans_date')->nullable();
            $table->string('trans_desc')->nullable();
            $table->string('trans_response')->nullable();
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreignId('session_id')->references('id')->on('sessions');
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
        Schema::dropIfExists('placement_payment_transactions');
    }
}
