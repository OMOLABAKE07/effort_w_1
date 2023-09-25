<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVoucherTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('voucher_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voucher_id')->constrained('payment_vouchers');
            $table->enum('payment_method', ['cash', 'card', 'transfer', 'cheque'])->default('cash');
            $table->string('amount_paid');
            $table->string('amount_words')->nullable();
            $table->uuid('paid_by')->nullable();
            $table->uuid('approved_by')->nullable();
            $table->dateTime('date_approved')->nullable();
            $table->string('signature')->nullable();
            $table->enum('status', ['pending', 'approved', 'declined'])->default('pending');
            $table->timestamps();

            $table->foreign('approved_by')->references('id')->on('users');
            $table->foreign('paid_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('voucher_transactions');
    }
}
