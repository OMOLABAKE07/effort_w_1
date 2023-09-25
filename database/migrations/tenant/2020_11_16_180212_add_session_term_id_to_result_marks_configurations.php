<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSessionTermIdToResultMarksConfigurations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('result_marks_configurations', function (Blueprint $table) {
            $table->foreignId('session_term_id')->references('id')->on('session_terms');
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
            $table->dropColumn('session_term_id');
        });
    }
}
