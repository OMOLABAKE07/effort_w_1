<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeIntToFloatOnResultGradesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('result_grades', function (Blueprint $table) {
            $table->float('min_score')->change();
            $table->float('max_score')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('result_grades', function (Blueprint $table) {
            $table->dropColumn('min_score');
            $table->dropColumn('max_score');
        });
    }
}
