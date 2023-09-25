<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDivisionIdToResultGradesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('result_grades', function (Blueprint $table) {
            //
            if (Schema::hasColumn('result_grades', 'division_id')) {

                Schema::table('result_grades', function (Blueprint $table) {
    
                    $table->dropColumn('division_id');
                });
            }
    
            Schema::table('result_grades', function (Blueprint $table) {
                $table->foreignId('division_id')->references('id')->on('divisions')->default(1);
            });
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
            //
            $table->dropColumn('division_id');
        });
    }
}
