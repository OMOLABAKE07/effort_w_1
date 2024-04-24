<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBursaryInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bursary_invoices', function (Blueprint $table) {
            
            $table->id();
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreignId('bursary_schedule_id')->references('id')->on('bursary_schedules');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
            $table->string('schedule_amount');
            $table->integer('discount')->nullable();
            $table->string('discount_amount')->nullable();
            $table->string('paid_amount')->nullable();
            $table->string('balance')->nullable();
            $table->enum('status', ['pending', 'incomplete', 'complete'])->default('pending');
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
        Schema::dropIfExists('bursary_invoices');
    }
}
