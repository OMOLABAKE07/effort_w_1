<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDivisionToResultTemplatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // if (Schema::hasColumn('result_templates', 'division_id')) {

        //     Schema::table('result_templates', function (Blueprint $table) {

        //         $table->dropColumn('division_id');
        //     });
        // }

        Schema::table('result_templates', function (Blueprint $table) {
            // $table->foreignId('division_id')->references('id')->on('divisions')->default(1);
            $table->unsignedBigInteger('division_id')->default(1)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('result_templates', function (Blueprint $table) {
            $table->dropColumn('division_id');
        });
    }
}
