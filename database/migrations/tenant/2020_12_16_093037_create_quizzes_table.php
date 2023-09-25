<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuizzesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('quiz_category_id')->references('id')->on('quiz_categories');
            $table->string('duration');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
            $table->uuid('created_by');
            $table->foreign('created_by')->references('id')->on('users');
            $table->date('closing_date');
            $table->enum('applicable_to', ['prospective', 'returning', 'staff']);
            $table->json('applicable_data');
            $table->enum('status', ['active', 'inactive'])->default('inactive');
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
        Schema::dropIfExists('quizzes');
    }
}
