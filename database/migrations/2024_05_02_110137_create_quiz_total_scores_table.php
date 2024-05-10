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
        Schema::create('app_quiz_total_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->references('id')->on('app_quizzes');
            // $table->uuid('user_id');
            $table->string('user_id');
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
        Schema::dropIfExists('app_quiz_total_scores');
    }
}
