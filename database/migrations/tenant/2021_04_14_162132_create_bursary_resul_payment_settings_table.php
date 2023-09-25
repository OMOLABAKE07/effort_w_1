<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBursaryResulPaymentSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bursary_resul_payment_settings', function (Blueprint $table) {
            $table->id();
            $table->enum('pay_condition', ['yes', 'no'])->nullable();
            $table->enum('pay_type', ['compulsory', 'optional', 'both'])->nullable();
            $table->enum('pay_method', ['full', 'part'])->nullable();
            $table->enum('compulsory_pay_method', ['full', 'part'])->nullable();
            $table->enum('optional_pay_method', ['full', 'part'])->nullable();
            $table->foreignId('sub_school_id')->constrained('sub_schools');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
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
        Schema::dropIfExists('bursary_resul_payment_settings');
    }
}
