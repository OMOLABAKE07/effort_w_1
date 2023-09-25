<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSchoolAnalyticReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('school_analytic_reports', function (Blueprint $table) {
            $table->id();
            $table->string('sub_school_name');
            $table->string('tenant_id');
            $table->string('sub_sch_type');
            $table->bigInteger('student_total')->default(0);
            $table->bigInteger('male_students_total')->default(0);
            $table->bigInteger('female_students_total')->default(0);
            $table->bigInteger('teacher_total')->default(0);
            $table->bigInteger('male_teachers_total')->default(0);
            $table->bigInteger('female_teachers_total')->default(0);
            $table->bigInteger('parent_total')->default(0);
            $table->bigInteger('admin_total')->default(0);
            $table->string('created_session')->nullable();
            $table->string('session_id')->nullable();
            $table->string('term_id')->nullable();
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
        Schema::dropIfExists('school_analytic_reports');
    }
}
