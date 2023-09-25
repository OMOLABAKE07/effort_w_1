<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStudentPositionMethodToResultMarksConfiguration extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('result_marks_configurations', function (Blueprint $table) {
            $table->enum('student_position_method', ['arm', 'class'])->default('arm');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('result_marks_configurations', function (Blueprint $table) {
            $table->dropColumn('student_position_method');
        });
    }
}
