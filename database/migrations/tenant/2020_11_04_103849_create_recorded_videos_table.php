<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecordedVideosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('recorded_videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_subject_id')->references('id')->on('staff_subject');
            $table->foreignId('scheme_of_work_id')->references('id')->on('scheme_of_works');
            $table->json('content')->nullable();
            $table->enum('status', ['active','inactive'])->default('inactive');
            $table->uuid('approved_by')->nullable();
            $table->foreign('approved_by')->references('id')->on('users');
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
        Schema::dropIfExists('recorded_videos');
    }
}
