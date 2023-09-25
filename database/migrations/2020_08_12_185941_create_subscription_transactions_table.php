<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubscriptionTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subscription_transactions', function (Blueprint $table) {
            $table->string('trans_id')->primary();
            $table->foreignId('subscription_id')->constrained('subscriptions');
            $table->double('amount');
            $table->enum('trans_status', ['approved', 'pending', 'declined', 'reversed', 'refund'])->default('pending');
            $table->timestamp('trans_date');
            $table->json('trans_response')->nullable();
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
        Schema::dropIfExists('subscription_transactions');
    }
}
