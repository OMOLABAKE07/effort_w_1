<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommentBanksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('comment_banks', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreignId('comment_grade_id')->constrained('comment_grades');
            $table->foreignId('sub_school_id')->references('id')->on('sub_schools');
            $table->string('0-2')->nullable();
            $table->string('3-4')->nullable();
            $table->string('=5')->nullable();
            $table->string('gender')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('comment_banks');
    }
}
