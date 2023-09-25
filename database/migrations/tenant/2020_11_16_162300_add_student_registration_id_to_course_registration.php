<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStudentRegistrationIdToCourseRegistration extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('course_registration', 'student_reg_id')) {

            Schema::table('course_registration', function (Blueprint $table) {

                $table->dropColumn('student_reg_id');
            });
        }

        Schema::table('course_registration', function (Blueprint $table) {
            $table->foreignId('student_reg_id')->references('id')->on('student_registrations');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('course_registration', function (Blueprint $table) {
            $table->dropColumn('student_reg_id');
        });
    }
}
