<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBursarySchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bursary_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sub_school_id')->references('id')->on('sub_schools');
            $table->foreignId('class_id')->references('id')->on('classes');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
            $table->foreignId('bursary_payment_category_id')->references('id')->on('bursary_payment_categories');           
            $table->foreignId('bursary_instalment_id')->references('id')->on('bursary_instalments');
            $table->foreignId('bursary_payment_name_id')->references('id')->on('bursary_payment_names');
            $table->double('amount');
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
        Schema::dropIfExists('bursary_schedules');
    }
}
