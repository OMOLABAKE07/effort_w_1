<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdditionalFieldsToRegistrationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            $table->float('all_term_total_score')->nullable();
            $table->float('first_term_average')->nullable();
            $table->float('second_term_average')->nullable();
            $table->float('third_term_average')->nullable();
            $table->float('all_term_average')->nullable();
            $table->float('all_term_obtained_point')->nullable();
            $table->bigInteger('all_term_overall_arm_position')->nullable();
            $table->bigInteger('all_term_overall_class_position')->nullable();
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
            $table->dropColumn('all_term_total_score');
            $table->dropColumn('first_term_average');
            $table->dropColumn('second_term_average');
            $table->dropColumn('third_term_average');
            $table->dropColumn('all_term_average');
            $table->dropColumn('all_term_obtained_point');
            $table->dropColumn('all_term_overall_arm_position');
            $table->dropColumn('all_term_overall_class_position');
        });
    }
}
