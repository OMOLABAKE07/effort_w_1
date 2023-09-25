<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUseDecimalToResultMarksConfigurations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('result_marks_configurations', function (Blueprint $table) {
            $table->enum('use_decimal', ['yes', 'no'])->default('no'); 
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
            $table->dropColumn('use_decimal');
        });
    }
}
