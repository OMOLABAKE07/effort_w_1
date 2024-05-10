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
        Schema::create('app_reading_lesson_note_modes', function (Blueprint $table) {
            $table->id();
            // $table->uuid('user_id');
            $table->foreignId('scheme_of_work_id')->references('id')->on('app_lesson_note_scheme_of_works');
            $table->foreignId('lesson_note_id')->references('id')->on('app_lesson_notes');
            $table->enum('reading_mode', ['Yes', 'No'])->default('No');

            $table->string('user_id')->references('id')->on('users');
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
        Schema::dropIfExists('app_reading_lesson_note_modes');
    }
}
