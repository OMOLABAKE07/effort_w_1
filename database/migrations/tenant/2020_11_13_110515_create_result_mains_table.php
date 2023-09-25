<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultMainsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('results', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
            $table->foreignId('course_reg_id')->references('id')->on('course_registration');
            $table->json('ca')->nullable();
            $table->bigInteger('exam_score')->nullable();
            $table->enum('status', ['approved', 'dissaproved'])->default('dissaproved')->nullable();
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
        Schema::dropIfExists('results');
    }
}
