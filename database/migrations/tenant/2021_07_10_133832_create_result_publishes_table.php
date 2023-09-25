<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultPublishesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('result_publishes', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
            $table->foreignId('programme_id')->references('id')->on('programmes');
            $table->foreignId('class_id')->references('id')->on('classes');
            $table->foreignId('class_description_id')->references('id')->on('class_descriptions');
            $table->integer('cummulative');
            $table->longText('subjects');
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users');
            // $table->unique(['user_id', 'session_term_id', 'programme_id', 'class_id', 'class_description_id']);
            // $table->index(['user_id', 'session_term_id', 'programme_id', 'class_id', 'class_description_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('result_publishes');
    }
}
