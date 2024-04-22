<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuizTotalScoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quiz_total_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id');
            $table->uuid('user_id');
            $table->foreignId('week_id')->nullable()->references('id')->on('weeks');
            $table->foreign('user_id')->references('id')->on('users');
            $table->string('total_correct_answer')->nullable();
            $table->string('score');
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
        Schema::dropIfExists('quiz_total_scores');
    }
}
