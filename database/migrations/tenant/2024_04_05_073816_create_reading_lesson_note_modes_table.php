<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReadingLessonNoteModesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reading_lesson_note_modes', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreignId('scheme_of_work_id');
            $table->foreignId('lesson_note_id');
            $table->enum('reading_mode', ['Yes', 'No'])->default('No');

            $table->foreign('user_id')->references('id')->on('users');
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
        Schema::dropIfExists('reading_lesson_note_modes');
    }
}
