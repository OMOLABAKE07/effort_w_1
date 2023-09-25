<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMaxPointToResultMarksConfigurations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('result_marks_configurations', function (Blueprint $table) {
            $table->bigInteger('max_point')->default('5')->nullable(); 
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
            $table->dropColumn('max_point');
        });
    }
}
