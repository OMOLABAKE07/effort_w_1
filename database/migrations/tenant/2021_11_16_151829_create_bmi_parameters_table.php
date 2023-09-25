<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBmiParametersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bmi_parameters', function (Blueprint $table) {
            $table->id();
            // $table->id('user_uuid');
            $table->uuid('user_id');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
            $table->string('startTermWeight')->nullable();
            $table->string('endTermWeight')->nullable();
            $table->string('startTermHeight')->nullable();
            $table->string('endTermHeight')->nullable();
            $table->string('cleanliness')->nullable();
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bmi_parameters');
    }
}
