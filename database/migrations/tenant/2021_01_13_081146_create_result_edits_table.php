<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultEditsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('result_edits', function (Blueprint $table) {
            $table->id(); 
            $table->uuid('user_id')->nullable();
            $table->uuid('student_id')->nullable();
            $table->unsignedBigInteger('result_id')->nullable();
            $table->unsignedBigInteger('session_term_id')->nullable();
            $table->unsignedBigInteger('course_reg_id')->nullable();
            $table->json('old_ca')->nullable();
            $table->bigInteger('old_exam_score')->nullable();
            $table->json('new_ca')->nullable();
            $table->bigInteger('new_exam_score')->default('0')->nullable();
            $table->enum('status', ['approved', 'dissapproved','pending'])->default('pending')->nullable();
            $table->enum('type', ['new', 'edit'])->default('edit')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users'); 
            $table->foreign('student_id')->references('id')->on('users');
            $table->foreign('result_id')->references('id')->on('results');
            $table->foreign('session_term_id')->references('id')->on('session_terms');
            $table->foreign('course_reg_id')->references('id')->on('course_registration');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('result_edits');
    }
}
