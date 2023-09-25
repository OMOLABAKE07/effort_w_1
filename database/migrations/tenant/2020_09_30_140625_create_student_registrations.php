<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentRegistrations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('student_registrations', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreignId('study_mod_id')->references('id')->on('studymodes');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
            $table->foreignId('curriculum_id')->references('id')->on('curriculums');
            $table->foreignId('programme_id')->references('id')->on('programmes');
            $table->foreignId('bursary_payment_category_id')->references('id')->on('bursary_payment_categories');
            $table->foreignId('class_description_id')->references('id')->on('class_descriptions');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users');

            $table->unique([
                'user_id', 'study_mod_id',
                'session_term_id', 'curriculum_id',
                'programme_id', 'class_description_id'
            ], 'unique_usr_stu_cu_prcl');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('student_registration');
    }
}
