<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCatotalPositionsAndOveralltotalToResultsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('results', function (Blueprint $table) {
            $table->float('ca_total')->nullable();
            $table->float('overall_total')->nullable();
            $table->bigInteger('arm_pos')->nullable();
            $table->bigInteger('class_pos')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('results', function (Blueprint $table) {
            $table->dropColumn('ca_total');
            $table->dropColumn('overall_total');
            $table->dropColumn('arm_pos');
            $table->dropColumn('class_pos');
        });
    }
}
