<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLessonNotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_lesson_notes', function (Blueprint $table) {
            $table->id();
                // $table->foreignId('subject_teacher_id')->nullable()->references('id')->on('subject_teachers');
                $table->string('staff_subject_id')->nullable();
                $table->foreignId('scheme_of_work_id')->references('id')->on('app_lesson_note_scheme_of_works');
                $table->json('content')->nullable();
                $table->string('school_id')->nullable();
                $table->enum('status', ['active', 'inactive'])->default('inactive');
                $table->enum('new_upload', ['true', 'false'])->nullable()->default('false');
                // $table->uuid('approved_by')->nullable();
                $table->string('approved_by')->references('id')->on('users');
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
        Schema::dropIfExists('app_lesson_notes');
    }
}
