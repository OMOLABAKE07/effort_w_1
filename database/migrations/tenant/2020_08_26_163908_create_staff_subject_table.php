<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateStaffSubjectTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('staff_subject', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreignId('subject_id')->references('id')->on('subjects');
            $table->foreignId('programme_id')->references('id')->on('programmes');
            $table->foreignId('class_description_id')->references('id')->on('class_descriptions');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
            $table->enum('status',['active', 'inactive'])->default('active');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('staff_subject');
    }
}
