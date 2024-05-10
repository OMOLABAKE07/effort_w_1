<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLessonNoteSchemeOfWorksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_lesson_note_scheme_of_works', function (Blueprint $table) {
            $table->id();
            $table->string('subject_id');
            $table->foreignId('class_programme_id')->references('id')->on('app_class_programmes');
            $table->foreignId('term_id')->references('id')->on('app_terms');
            $table->foreignId('week_id')->references('id')->on('app_weeks');
            $table->text('topic')->nullable();
            $table->text('subtopic')->nullable();
            $table->text('starter')->nullable();
            $table->text('learning_objective')->nullable();
            $table->text('teacher_activity')->nullable();
            $table->text('learner_activity')->nullable();
            $table->string('practical_approach')->nullable();
            $table->text('evaluation')->nullable();
            $table->text('instructional_resources')->nullable();
            $table->text('teaching_note')->nullable();
            $table->string('topic_reference_id')->nullable();
            $table->string('period')->nullable();
            $table->text('resource_links')->nullable();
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
        Schema::dropIfExists('app_lesson_note_scheme_of_works');
    }
}
