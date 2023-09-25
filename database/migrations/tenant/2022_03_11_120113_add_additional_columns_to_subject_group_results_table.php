<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdditionalColumnsToSubjectGroupResultsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('subject_group_results', function (Blueprint $table) {
            $table->float('first_term_score')->nullable();
            $table->float('second_term_score')->nullable();
            $table->float('third_term_score')->nullable();
            $table->float('overall_third_term_total')->nullable();
            $table->bigInteger('third_term_arm_pos')->nullable();
            $table->bigInteger('third_term_class_pos')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('subject_group_results', function (Blueprint $table) {
            $table->dropColumn('first_term_score');
            $table->dropColumn('second_term_score');
            $table->dropColumn('third_term_score');
            $table->dropColumn('overall_third_term_total');
            $table->dropColumn('third_term_arm_pos');
            $table->dropColumn('third_term_class_pos');
        });
    }
}
