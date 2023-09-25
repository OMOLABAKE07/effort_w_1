<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubjectGroupResultsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subject_group_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_group_id')->references('id')->on('subject_groups');
            $table->foreignId('student_reg_id')->references('id')->on('student_registrations');
            $table->float('ca_total');
            $table->float('exam_score');
            $table->float('overall_total');
            $table->bigInteger('arm_pos');
            $table->bigInteger('class_pos');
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
        Schema::dropIfExists('subject_group_results');
    }
}
