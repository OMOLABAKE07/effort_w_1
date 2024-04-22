<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoiceMessagingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoice_messagings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_reg_id')->references('id')->on('student_registrations');
            $table->string('parent_sms_phone_number')->nullable();
            $table->string('parent_whatsapp_phone_number')->nullable();
            $table->string('parent_email')->nullable();
            $table->enum('status', ['pending', 'sent'])->default('pending');
            $table->enum('type', ['email', 'sms', 'whatsapp'])->nullable();
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
            $table->foreignId('sub_school_id')->references('id')->on('sub_schools');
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
        Schema::dropIfExists('invoice_messagings');
    }
}
