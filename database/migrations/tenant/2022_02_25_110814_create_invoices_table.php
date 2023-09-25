<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
            $table->foreignId('bursary_payment_name_id')->references('id')->on('bursary_payment_names');
            $table->foreignId('bursary_payment_category_id')->references('id')->on('bursary_payment_categories');
            $table->foreignId('bursary_schedule_id')->references('id')->on('bursary_schedules');
            $table->foreignId('class_id')->references('id')->on('classes');
            $table->foreignId('class_description_id')->references('id')->on('class_descriptions');
            $table->string('amount');
            $table->index(['session_term_id', 'bursary_payment_name_id', 'bursary_payment_category_id', 'bursary_schedule_id', 'class_id', 'class_description_id'], 'invoice_name_index');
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
        Schema::dropIfExists('invoices');
    }
}
