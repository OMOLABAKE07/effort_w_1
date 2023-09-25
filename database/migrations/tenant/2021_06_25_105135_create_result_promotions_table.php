<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultPromotionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('result_promotions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->references('id')->on('programmes');
            $table->foreignId('session_id')->references('id')->on('sessions');
            $table->bigInteger('cummulative_mark')->nullable(); 
            $table->string('subject_type')->nullable();
            $table->bigInteger('total_subj')->nullable();
            $table->bigInteger('pass_mark')->nullable();
            $table->json('subjects')->nullable();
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
        Schema::dropIfExists('result_promotions');
    }
}
