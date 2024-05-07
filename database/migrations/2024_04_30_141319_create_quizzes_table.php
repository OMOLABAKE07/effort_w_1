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
        Schema::create('app_quizzes', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable(); 
            $table->foreignId('scheme_of_work_id')->references('id')->on('app_lesson_note_scheme_of_works');
            $table->string('duration');
            $table->enum('status', ['active', 'inactive'])->default('inactive');
            $table->enum('view_report', ['yes', 'no'])->default('yes');
            $table->enum('enable_random', ['yes', 'no'])->default('no');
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
        Schema::dropIfExists('app_quizzes');
    }
}
