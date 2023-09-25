<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBursaryPaymentTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bursary_payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('orderid');
            $table->string('bulk_orderid');
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
            $table->foreignId('bursary_schedule_id')->references('id')->on('bursary_schedules');
            $table->string('amount_paid');
            $table->text('reference');
            $table->text('description');
            $table->string('resp_code')->nullable();
            $table->string('resp_desc')->nullable();
            $table->string('pan')->nullable();
            $table->dateTime('trans_date');
            $table->string('gateway');
            $table->text('raw_response')->nullable();
            $table->string('percent');
            $table->enum('status', ['APPROVED','PENDING','DECLINED'])->default('PENDING');
            $table->enum('payment_type', ['CASH','CARD'])->default('CARD');
            $table->enum('cron', ['YES', 'NO'])->default('NO');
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
        Schema::dropIfExists('bursary_payment_transactions');
    }
}
