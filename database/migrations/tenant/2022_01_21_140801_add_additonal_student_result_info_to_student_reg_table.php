<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdditonalStudentResultInfoToStudentRegTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            $table->float('total_score')->nullable();
            $table->float('student_average')->nullable();
            $table->bigInteger('overall_class_position')->nullable();
            $table->bigInteger('overall_arm_position')->nullable();
            $table->bigInteger('subjects_taken')->nullable();
            $table->text('class_teachers_comment')->nullable();
            $table->text('hos_comment')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            $table->dropColumn('total_score');
            $table->dropColumn('student_average');
            $table->dropColumn('overall_class_position');
            $table->dropColumn('overall_arm_position');
            $table->dropColumn('subjects_taken');
            $table->dropColumn('class_teachers_comment');
            $table->dropColumn('hos_comment');
        });
    }
}
