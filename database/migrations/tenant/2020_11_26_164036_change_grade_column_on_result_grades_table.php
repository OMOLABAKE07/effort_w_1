<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeGradeColumnOnResultGradesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        if (Schema::hasColumn('result_grades', 'grade')) {

            Schema::table('result_grades', function (Blueprint $table) {

                $table->dropColumn('grade');
            });
        }
        Schema::table('result_grades', function (Blueprint $table) {
            $table->string('grade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
        Schema::table('result_grades', function (Blueprint $table) {
            $table->dropColumn('grade');
        });
    }
}
