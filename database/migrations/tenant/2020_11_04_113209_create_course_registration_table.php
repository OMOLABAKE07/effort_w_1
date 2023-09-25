<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCourseRegistrationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('course_registration', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreignId('subject_id')->references('id')->on('subjects');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
            $table->enum('cleared', ['TRUE', 'FALSE'])->default('TRUE')->nullable();
            $table->enum('status', ['inactive', 'active'])->default('active')->nullable();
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
        Schema::dropIfExists('course_registration');
    }
}
